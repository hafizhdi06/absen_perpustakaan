<?php


namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Statistik dashboard
        $totalMahasiswa = Mahasiswa::count();

        $kunjunganHariIni = Kunjungan::whereDate(
            'tanggal_kunjungan',
            today()
        )->count();

        $kunjunganBulanIni = Kunjungan::whereMonth(
            'tanggal_kunjungan',
            now()->month
        )->whereYear(
            'tanggal_kunjungan',
            now()->year
        )->count();

        // 10 kunjungan terbaru
        $kunjunganTerbaru = Kunjungan::with('mahasiswa')
            ->orderBy('tanggal_kunjungan', 'desc')
            ->orderBy('jam_kunjungan', 'desc')
            ->limit(10)
            ->get();

        // Filter periode grafik
        $periode = $request->get('periode', 'harian');

        if (!in_array($periode, ['harian', 'mingguan', 'bulanan'])) {
            $periode = 'harian';
        }

        $labels = [];
        $dataGrafik = [];

        // ==================================
        // GRAFIK HARIAN: 7 HARI TERAKHIR
        // ==================================
        if ($periode == 'harian') {

            $awal = now()->subDays(6)->startOfDay();
            $akhir = today();

            $grafik = Kunjungan::select(
                    'tanggal_kunjungan',
                    DB::raw('COUNT(*) as total')
                )
                ->whereBetween('tanggal_kunjungan', [
                    $awal->toDateString(),
                    $akhir->toDateString()
                ])
                ->groupBy('tanggal_kunjungan')
                ->get()
                ->keyBy('tanggal_kunjungan');

            for ($i = 6; $i >= 0; $i--) {

                $tanggal = now()->subDays($i)->toDateString();

                $labels[] = Carbon::parse($tanggal)->format('d/m');

                $dataGrafik[] = (int) (
                    $grafik->get($tanggal)->total ?? 0
                );
            }
        }

        // ==================================
        // GRAFIK MINGGUAN: 4 MINGGU TERAKHIR
        // ==================================
        elseif ($periode == 'mingguan') {

            $awal = now()->subWeeks(3)->startOfWeek();

            $grafik = Kunjungan::select(
                    DB::raw('YEARWEEK(tanggal_kunjungan, 1) as label'),
                    DB::raw('COUNT(*) as total')
                )
                ->whereBetween('tanggal_kunjungan', [
                    $awal->toDateString(),
                    today()->toDateString()
                ])
                ->groupBy(DB::raw('YEARWEEK(tanggal_kunjungan, 1)'))
                ->get()
                ->keyBy('label');

            for ($i = 3; $i >= 0; $i--) {

                $tanggal = now()->subWeeks($i)->startOfWeek();

                $minggu = $tanggal->format('oW');

                $labels[] = 'Minggu ' . $tanggal->format('d/m');

                $dataGrafik[] = (int) (
                    $grafik->get($minggu)->total ?? 0
                );
            }
        }

        // ==================================
        // GRAFIK BULANAN: 6 BULAN TERAKHIR
        // ==================================
        else {

            $awal = now()->subMonths(5)->startOfMonth();

            $grafik = Kunjungan::select(
                    DB::raw("DATE_FORMAT(tanggal_kunjungan, '%Y-%m') as label"),
                    DB::raw('COUNT(*) as total')
                )
                ->whereBetween('tanggal_kunjungan', [
                    $awal->toDateString(),
                    today()->toDateString()
                ])
                ->groupBy(DB::raw("DATE_FORMAT(tanggal_kunjungan, '%Y-%m')"))
                ->get()
                ->keyBy('label');

            for ($i = 5; $i >= 0; $i--) {

                $tanggal = now()->subMonths($i);

                $bulan = $tanggal->format('Y-m');

                $labels[] = $tanggal->format('m/Y');

                $dataGrafik[] = (int) (
                    $grafik->get($bulan)->total ?? 0
                );
            }
        }

        return view('dashboard.index', compact(
            'totalMahasiswa',
            'kunjunganHariIni',
            'kunjunganBulanIni',
            'kunjunganTerbaru',
            'labels',
            'dataGrafik',
            'periode'
        ));
    }
}
