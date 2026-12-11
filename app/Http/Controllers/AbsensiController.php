<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Kunjungan;

class AbsensiController extends Controller
{
    // Mencari mahasiswa berdasarkan NIM
    public function cekNim(Request $request)
    {
        $request->validate([
            'nim' => 'required|string|max:50',
        ]);

        $mahasiswa = Mahasiswa::where(
            'nim',
            trim($request->nim)
        )->first();

        if (!$mahasiswa) {
            return response()->json([
                'found' => false,
                'message' => 'NIM tidak ditemukan!'
            ]);
        }

        return response()->json([
            'found' => true,
            'nama' => $mahasiswa->nama,
            'nim' => $mahasiswa->nim,
        ]);
    }

    // Menyimpan absensi mahasiswa
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required',
        ]);

        $mahasiswa = Mahasiswa::where(
            'nim',
            trim($request->nim)
        )->first();

        if (!$mahasiswa) {
            return redirect('/')
                ->with('error', 'NIM tidak ditemukan!');
        }

        $tanggal = now()->toDateString();
        $jam = now()->format('H:i:s');

        $sudahAbsen = Kunjungan::where('mahasiswa_id', $mahasiswa->id)
            ->where('tanggal_kunjungan', $tanggal)
            ->exists();

        if ($sudahAbsen) {
            return redirect('/')
                ->with('error', 'Anda sudah melakukan absensi hari ini!');
        }

        Kunjungan::create([
            'mahasiswa_id' => $mahasiswa->id,
            'nim_snapshot' => $mahasiswa->nim,
            'nama_snapshot' => $mahasiswa->nama,
            'program_studi_snapshot' => $mahasiswa->program_studi,
            'tanggal_kunjungan' => $tanggal,
            'jam_kunjungan' => $jam,
        ]);

        return redirect('/')
            ->with(
                'success',
                'Absensi berhasil! Selamat datang, ' . $mahasiswa->nama
            );
    }
}
