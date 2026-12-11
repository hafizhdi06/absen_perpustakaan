<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RiwayatExport implements FromCollection, WithHeadings, WithMapping
{
    protected $search;
    protected $tanggal;
    protected $prodi;

    public function __construct($search = null, $tanggal = null, $prodi = null)
    {
        $this->search = $search;
        $this->tanggal = $tanggal;
        $this->prodi = $prodi;
    }

    public function collection()
    {
        $query = Kunjungan::with('mahasiswa');

        // Filter berdasarkan program studi, dengan snapshot sebagai sumber utama.
        if ($this->prodi) {
            $prodi = $this->prodi;

            $query->where(function ($q) use ($prodi) {
                $q->where('kunjungans.program_studi_snapshot', $prodi)
                  ->orWhere(function ($fallback) use ($prodi) {
                      $fallback->where(function ($snapshot) {
                          $snapshot->whereNull('kunjungans.program_studi_snapshot')
                                   ->orWhere('kunjungans.program_studi_snapshot', '');
                      })->whereHas('mahasiswa', function ($studentQuery) use ($prodi) {
                          $studentQuery->where('program_studi', $prodi);
                      });
                  });
            });
        }

        // Pencarian berdasarkan NIM atau nama
        if ($this->search) {
            $search = $this->search;

            $query->where(function ($q) use ($search) {
                $q->where('kunjungans.nim_snapshot', 'like', "%{$search}%")
                  ->orWhere('kunjungans.nama_snapshot', 'like', "%{$search}%")
                  ->orWhereHas('mahasiswa', function ($studentQuery) use ($search) {
                      $studentQuery->where('nim', 'like', "%{$search}%")
                          ->orWhere('nama', 'like', "%{$search}%");
                  });
            });
        }

        // Filter berdasarkan tanggal
        if ($this->tanggal) {
            $query->whereDate('tanggal_kunjungan', $this->tanggal);
        }

        return $query
            ->orderBy('tanggal_kunjungan', 'desc')
            ->orderBy('jam_kunjungan', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIM',
            'Nama Mahasiswa',
            'Program Studi',
            'Tanggal Kunjungan',
            'Jam Kunjungan',
        ];
    }

    public function map($kunjungan): array
    {
        static $nomor = 0;
        $nomor++;

        return [
            $nomor,
            $kunjungan->nim_snapshot ?? optional($kunjungan->mahasiswa)->nim ?? 'Data mahasiswa lama',
            $kunjungan->nama_snapshot ?? optional($kunjungan->mahasiswa)->nama ?? 'Data mahasiswa lama',
            $kunjungan->program_studi_snapshot ?? optional($kunjungan->mahasiswa)->program_studi ?? 'Belum diisi',
            $kunjungan->tanggal_kunjungan,
            $kunjungan->jam_kunjungan,
        ];
    }
}

