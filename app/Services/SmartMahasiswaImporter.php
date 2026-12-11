<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;
use Symfony\Component\Process\Process;
use ZipArchive;

class SmartMahasiswaImporter
{
    public function preview(string $path, string $extension): array
    {
        $rows = $this->readRows($path, $extension);

        if (count($rows) < 2) {
            throw new RuntimeException('Data tidak ditemukan atau file hanya berisi judul kolom.');
        }

        [$headerIndex, $mapping] = $this->detectHeader($rows);

        if ($headerIndex === null || !isset($mapping['nim'], $mapping['nama'])) {
            throw new RuntimeException('Sistem belum menemukan kolom NIM/NPM dan Nama. Pastikan file memiliki judul kolom yang dapat dikenali.');
        }

        $sample = [];
        foreach (array_slice($rows, $headerIndex + 1) as $row) {
            $nim = $this->cleanCell($this->cell($row, $mapping['nim']));
            $nama = $this->cleanCell($this->cell($row, $mapping['nama']));

            if ($nim === '' && $nama === '') {
                continue;
            }

            $sample[] = [
                'nim' => $nim,
                'nama' => $nama,
                'program_studi' => isset($mapping['program_studi'])
                    ? ($this->cleanCell($this->cell($row, $mapping['program_studi'])) ?: 'Belum diisi')
                    : 'Belum diisi',
            ];

            if (count($sample) >= 8) {
                break;
            }
        }

        return [
            'jumlah_baris' => max(0, count($rows) - $headerIndex - 1),
            'header' => $headerIndex + 1,
            'kolom' => [
                'NIM' => $mapping['nim'],
                'Nama' => $mapping['nama'],
                'Program Studi' => $mapping['program_studi'] ?? null,
            ],
            'sample' => $sample,
        ];
    }

    public function import(string $path, string $extension, string $mode = 'append'): array
    {
        if (!in_array($mode, ['append', 'replace'], true)) {
            throw new RuntimeException('Mode import tidak valid.');
        }

        $rows = $this->readRows($path, $extension);

        if (count($rows) < 2) {
            throw new RuntimeException('Data tidak ditemukan atau file hanya berisi judul kolom.');
        }

        [$headerIndex, $mapping] = $this->detectHeader($rows);

        if ($headerIndex === null || !isset($mapping['nim'], $mapping['nama'])) {
            throw new RuntimeException('Sistem belum menemukan kolom NIM/NPM dan Nama.');
        }

        // Siapkan dan validasi seluruh data sebelum menghapus data lama.
        $prepared = [];
        $failed = 0;
        $skippedInFile = 0;
        $seen = [];

        foreach (array_slice($rows, $headerIndex + 1) as $row) {
            $nim = $this->cleanCell($this->cell($row, $mapping['nim']));
            $nama = $this->cleanCell($this->cell($row, $mapping['nama']));
            $prodi = isset($mapping['program_studi'])
                ? $this->cleanCell($this->cell($row, $mapping['program_studi']))
                : '';

            if ($nim === '' && $nama === '') {
                continue;
            }

            if ($nim === '' || $nama === '') {
                $failed++;
                continue;
            }

            $key = strtolower($nim);
            if (isset($seen[$key])) {
                $skippedInFile++;
                continue;
            }

            $seen[$key] = true;
            $prepared[] = [
                'nim' => $nim,
                'nama' => $nama,
                'program_studi' => $prodi !== '' ? $prodi : 'Belum diisi',
            ];
        }

        if ($mode === 'replace' && count($prepared) === 0) {
            throw new RuntimeException('Penggantian dibatalkan karena tidak ada data mahasiswa valid. Data lama tetap aman.');
        }

        $created = 0;
        $skipped = $skippedInFile;

        DB::transaction(function () use ($prepared, $mode, &$created, &$skipped) {
            if ($mode === 'replace') {
                // Simpan identitas kunjungan lama sebelum mahasiswa aktif dihapus.
                DB::table('kunjungans')
                    ->join('mahasiswa', 'kunjungans.mahasiswa_id', '=', 'mahasiswa.id')
                    ->update([
                        'kunjungans.nim_snapshot' => DB::raw('mahasiswa.nim'),
                        'kunjungans.nama_snapshot' => DB::raw('mahasiswa.nama'),
                        'kunjungans.program_studi_snapshot' => DB::raw('mahasiswa.program_studi'),
                    ]);

                // FK harus menggunakan ON DELETE SET NULL, bukan CASCADE.
                // Riwayat tetap ada, tetapi tidak lagi terhubung ke data mahasiswa aktif.
                DB::table('mahasiswa')->delete();
            }

            foreach ($prepared as $student) {
                if ($mode === 'append' &&
                    DB::table('mahasiswa')->where('nim', $student['nim'])->exists()) {
                    $skipped++;
                    continue;
                }

                DB::table('mahasiswa')->insert([
                    'nim' => $student['nim'],
                    'nama' => $student['nama'],
                    'program_studi' => $student['program_studi'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $created++;
            }
        });

        return [
            'berhasil' => $created,
            'dilewati' => $skipped,
            'gagal' => $failed,
            'header' => $headerIndex + 1,
            'kolom' => [
                'NIM' => $mapping['nim'],
                'Nama' => $mapping['nama'],
                'Program Studi' => $mapping['program_studi'] ?? null,
            ],
            'mode' => $mode,
        ];
    }

    private function readRows(string $path, string $extension): array
    {
        return match (strtolower($extension)) {
            'xlsx', 'xls' => $this->readSpreadsheet($path),
            'csv' => $this->readCsv($path),
            'docx' => $this->readDocx($path),
            'pdf' => $this->readPdf($path),
            default => throw new RuntimeException('Format file belum didukung.'),
        };
    }

    /**
     * Baca semua worksheet. Header pada worksheet pertama dipertahankan;
     * baris header worksheet berikutnya dibuang agar tidak dianggap data mahasiswa.
     */
    private function readSpreadsheet(string $path): array
    {
        $spreadsheet = IOFactory::load($path);
        $combinedRows = [];
        $foundFirstHeader = false;

        foreach ($spreadsheet->getWorksheetIterator() as $sheet) {
            $sheetRows = array_values($sheet->toArray('', true, true, true));

            if (!$sheetRows) {
                continue;
            }

            [$headerIndex, $mapping] = $this->detectHeader($sheetRows);

            // Abaikan sheet yang tidak mempunyai header data mahasiswa.
            if ($headerIndex === null || !isset($mapping['nim'], $mapping['nama'])) {
                continue;
            }

            if (!$foundFirstHeader) {
                // Simpan baris sebelum header juga agar deteksi header utama tetap akurat.
                foreach ($sheetRows as $row) {
                    $combinedRows[] = $row;
                }
                $foundFirstHeader = true;
            } else {
                // Untuk sheet berikutnya, tambahkan data setelah baris header saja.
                foreach (array_slice($sheetRows, $headerIndex + 1) as $row) {
                    $combinedRows[] = $row;
                }
            }
        }

        $spreadsheet->disconnectWorksheets();

        if (!$foundFirstHeader) {
            throw new RuntimeException('Tidak ditemukan worksheet yang memiliki kolom NPM/NIM dan Nama.');
        }

        return $combinedRows;
    }

    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'r');

        if (!$handle) {
            throw new RuntimeException('File CSV tidak dapat dibaca.');
        }

        $firstLine = (string) fgets($handle);
        rewind($handle);

        $delimiter = ',';
        $bestCount = -1;

        foreach ([',', ';', "\t", '|'] as $candidate) {
            $count = substr_count($firstLine, $candidate);
            if ($count > $bestCount) {
                $bestCount = $count;
                $delimiter = $candidate;
            }
        }

        $rows = [];
        while (($row = fgetcsv($handle, 0, $delimiter, '"', '\\')) !== false) {
            if (isset($row[0])) {
                $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $row[0]);
            }
            $rows[] = $row;
        }

        fclose($handle);
        return $rows;
    }

    private function readDocx(string $path): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZIP belum aktif. Aktifkan extension=zip pada php.ini lalu restart Apache.');
        }

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('Dokumen Word tidak dapat dibuka.');
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if (!$xml) {
            throw new RuntimeException('Isi dokumen Word tidak ditemukan.');
        }

        $dom = new DOMDocument();
        $dom->loadXML($xml, LIBXML_NONET | LIBXML_NOBLANKS);
        $xpath = new DOMXPath($dom);
        $tableRows = [];

        foreach ($xpath->query('//*[local-name()="tr"]') as $tr) {
            $cells = [];
            foreach ($xpath->query('./*[local-name()="tc"]', $tr) as $tc) {
                $parts = [];
                foreach ($xpath->query('.//*[local-name()="t"]', $tc) as $text) {
                    $parts[] = $text->textContent;
                }
                $cells[] = trim(implode(' ', $parts));
            }
            if ($cells) {
                $tableRows[] = $cells;
            }
        }

        if (!$tableRows) {
            $paragraphs = [];
            foreach ($xpath->query('//*[local-name()="p"]') as $paragraph) {
                $paragraphs[] = trim($paragraph->textContent);
            }
            $tableRows = array_map(
                fn ($line) => preg_split('/\s{2,}/u', $line),
                array_filter($paragraphs)
            );
        }

        return $tableRows;
    }

    private function readPdf(string $path): array
    {
        $process = new Process(['pdftotext', '-layout', $path, '-']);
        $process->setTimeout(60);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new RuntimeException('PDF tidak dapat diekstrak. Pastikan Poppler (pdftotext) sudah terpasang dan PDF bukan hasil scan gambar.');
        }

        $rows = [];
        foreach (preg_split('/\R/u', $process->getOutput()) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            $cells = preg_split('/\s{2,}/u', $line);
            if (count($cells) > 1) {
                $rows[] = array_map('trim', $cells);
            }
        }

        return $rows;
    }

    private function detectHeader(array $rows): array
    {
        $aliases = [
            'nim' => [
                'nim', 'npm', 'nim npm', 'npm nim', 'nim mahasiswa', 'npm mahasiswa',
                'nomor induk mahasiswa', 'nomor induk', 'no induk', 'student id',
                'student number', 'id mahasiswa', 'nomor pokok mahasiswa',
                'no mahasiswa', 'nim npm mahasiswa',
            ],
            'nama' => [
                'nama', 'nama mahasiswa', 'nama lengkap', 'name', 'full name',
                'student name', 'nama peserta',
            ],
            'program_studi' => [
                'program studi', 'prodi', 'jurusan', 'program study',
                'study program', 'department', 'major', 'bidang studi',
            ],
        ];

        $bestIndex = null;
        $bestMap = [];
        $bestScore = 0;

        foreach (array_slice($rows, 0, 30, true) as $index => $row) {
            $map = [];

            foreach ($row as $column => $value) {
                $normalized = $this->normalize((string) $value);

                foreach ($aliases as $field => $names) {
                    if (in_array($normalized, $names, true)) {
                        $map[$field] = $column;
                    }
                }
            }

            $score = (isset($map['nim']) ? 2 : 0)
                + (isset($map['nama']) ? 2 : 0)
                + (isset($map['program_studi']) ? 1 : 0);

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestIndex = $index;
                $bestMap = $map;
            }
        }

        return [$bestScore >= 4 ? $bestIndex : null, $bestMap];
    }

    private function normalize(string $value): string
    {
        $value = strtolower(trim($value));
        $value = str_replace(['_', '-', '.', ':', '(', ')', '[', ']', '/'], ' ', $value);
        $value = preg_replace('/\s+/u', ' ', $value);
        return trim($value);
    }

    private function cleanCell(string $value): string
    {
        $value = trim($value);
        return in_array($value, ['-', '—', '–'], true) ? '' : $value;
    }

    private function cell(array $row, int|string $column): string
    {
        return trim((string) ($row[$column] ?? ''));
    }
}
