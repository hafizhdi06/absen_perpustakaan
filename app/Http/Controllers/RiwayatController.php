<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kunjungan;
use App\Exports\RiwayatExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Mahasiswa;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'prodi' => 'nullable|string|max:255',
        ]);

        $query = Kunjungan::with('mahasiswa');

        // Filter berdasarkan program studi. Snapshot diprioritaskan agar
        // riwayat lama tetap akurat meskipun data mahasiswa diperbarui.
        if ($request->filled('prodi')) {
            $prodi = $request->prodi;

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
        if ($request->filled('search')) {
            $search = $request->search;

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
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_kunjungan', $request->tanggal);
        }

        $riwayat = $query
            ->orderBy('tanggal_kunjungan', 'desc')
            ->orderBy('jam_kunjungan', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Ambil pilihan prodi dari data mahasiswa dan snapshot riwayat,
        // sehingga pilihan lama tetap tersedia meskipun mahasiswa dihapus.
        $daftarProdi = Mahasiswa::query()
            ->whereNotNull('program_studi')
            ->where('program_studi', '<>', '')
            ->distinct()
            ->orderBy('program_studi')
            ->pluck('program_studi')
            ->merge(
                Kunjungan::query()
                    ->whereNotNull('program_studi_snapshot')
                    ->where('program_studi_snapshot', '<>', '')
                    ->distinct()
                    ->orderBy('program_studi_snapshot')
                    ->pluck('program_studi_snapshot')
            )
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('riwayat.index', compact('riwayat', 'daftarProdi'));
    }

    // Export data ke Excel
    public function export(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'prodi' => 'nullable|string|max:255',
        ]);

        return Excel::download(
            new RiwayatExport(
                $request->search,
                $request->tanggal,
                $request->prodi
            ),
            'laporan-kunjungan-perpustakaan.xlsx'
        );
    }
}

