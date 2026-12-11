<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kunjungan;
use App\Exports\RiwayatExport;
use App\Support\ProgramStudi;
use Maatwebsite\Excel\Facades\Excel;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'prodi' => 'nullable|in:teknik-industri,teknik-informatika,dkv,bisnis-digital,manajemen-ritel',
        ]);

        $query = Kunjungan::with('mahasiswa');

        // Pencarian NIM atau nama.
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

        // Filter tanggal.
        if ($request->filled('tanggal')) {
            $query->whereDate(
                'tanggal_kunjungan',
                $request->tanggal
            );
        }

        // Filter jurusan.
        $this->applyProgramStudiFilter(
            $query,
            $request->input('prodi')
        );

        $riwayat = $query
            ->orderBy('tanggal_kunjungan', 'desc')
            ->orderBy('jam_kunjungan', 'desc')
            ->paginate(15)
            ->withQueryString();

        $daftarProdi = ProgramStudi::OPTIONS;

        return view(
            'riwayat.index',
            compact('riwayat', 'daftarProdi')
        );
    }

    /**
     * Filter berdasarkan snapshot atau data mahasiswa lama.
     */
    public static function applyProgramStudiFilter(
        $query,
        ?string $prodi
    ) {
        if (!$prodi || !isset(ProgramStudi::OPTIONS[$prodi])) {
            return $query;
        }

        $aliases = ProgramStudi::aliases($prodi);

        $snapshotColumn = ProgramStudi::sqlNormalized(
            'kunjungans.program_studi_snapshot'
        );

        $mahasiswaColumn = ProgramStudi::sqlNormalized(
            'mahasiswa.program_studi'
        );

        $placeholders = implode(
            ',',
            array_fill(0, count($aliases), '?')
        );

        return $query->where(function ($q) use (
            $aliases,
            $snapshotColumn,
            $mahasiswaColumn,
            $placeholders
        ) {
            // Snapshot kunjungan yang terisi.
            $q->where(function ($snapshotQuery) use (
                $aliases,
                $snapshotColumn,
                $placeholders
            ) {
                $snapshotQuery
                    ->whereNotNull('kunjungans.program_studi_snapshot')
                    ->where('kunjungans.program_studi_snapshot', '<>', '')
                    ->whereRaw(
                        "$snapshotColumn IN ($placeholders)",
                        $aliases
                    );
            })

            // Data kunjungan lama tanpa snapshot.
            ->orWhere(function ($legacyQuery) use (
                $aliases,
                $mahasiswaColumn,
                $placeholders
            ) {
                $legacyQuery
                    ->where(function ($emptySnapshot) {
                        $emptySnapshot
                            ->whereNull('kunjungans.program_studi_snapshot')
                            ->orWhere('kunjungans.program_studi_snapshot', '');
                    })
                    ->whereHas('mahasiswa', function ($studentQuery) use (
                        $aliases,
                        $mahasiswaColumn,
                        $placeholders
                    ) {
                        $studentQuery->whereRaw(
                            "$mahasiswaColumn IN ($placeholders)",
                            $aliases
                        );
                    });
            });
        });
    }

    // Export Excel.
    public function export(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'prodi' => 'nullable|in:teknik-industri,teknik-informatika,dkv,bisnis-digital,manajemen-ritel',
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
