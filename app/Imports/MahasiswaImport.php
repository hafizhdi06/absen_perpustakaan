<?php


namespace App\Imports;

use App\Models\Mahasiswa;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class MahasiswaImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public $berhasil = 0;
    public $dilewati = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {

            $nim = trim((string) ($row['nim'] ?? ''));

            // Lewati baris kosong
            if ($nim === '') {
                $this->dilewati++;
                continue;
            }

            // Lewati NIM yang sudah terdaftar
            if (Mahasiswa::where('nim', $nim)->exists()) {
                $this->dilewati++;
                continue;
            }

            Mahasiswa::create([
                'nim' => $nim,
                'nama' => trim($row['nama']),
                'program_studi' => trim($row['program_studi']),
            ]);

            $this->berhasil++;
        }
    }

    public function rules(): array
    {
        return [
            '*.nim' => ['required'],
            '*.nama' => ['required'],
            '*.program_studi' => ['required'],
        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.nim.required' => 'NIM wajib diisi.',
            '*.nama.required' => 'Nama mahasiswa wajib diisi.',
            '*.program_studi.required' => 'Program studi wajib diisi.',
        ];
    }
}
