<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Services\SmartMahasiswaImporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Throwable;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::orderBy('nama')->get();
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => ['required', 'string', 'max:255', Rule::unique('mahasiswa', 'nim')],
            'nama' => ['required', 'string', 'max:255'],
            'program_studi' => ['required', 'string', 'max:255'],
        ]);

        Mahasiswa::create($request->only('nim', 'nama', 'program_studi'));
        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    public function import(Request $request, SmartMahasiswaImporter $importer)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:20480', 'mimes:xlsx,xls,csv,pdf,docx'],
            'mode' => ['nullable', 'in:append,replace'],
        ], [
            'file.required' => 'Silakan pilih file yang ingin diimport.',
            'file.mimes' => 'Format yang didukung: XLSX, XLS, CSV, PDF, dan DOCX.',
            'file.max' => 'Ukuran file maksimal 20 MB.',
        ]);

        $storedPath = null;
        try {
            $file = $request->file('file');
            $extension = strtolower($file->getClientOriginalExtension());
            $filename = Str::uuid() . '.' . $extension;
            $storedPath = $file->storeAs('smart-import', $filename, 'local');
            $absolutePath = Storage::disk('local')->path($storedPath);
            $summary = $importer->preview($absolutePath, $extension);

            session([
                'smart_import_file' => $storedPath,
                'smart_import_extension' => $extension,
                'smart_import_original_name' => $file->getClientOriginalName(),
                'smart_import_summary' => $summary,
                'smart_import_mode' => $request->input('mode', 'append'),
            ]);

            return redirect('/mahasiswa/import/preview');
        } catch (Throwable $e) {
            if ($storedPath) Storage::disk('local')->delete($storedPath);
            report($e);
            return redirect('/mahasiswa')->withErrors(['import' => 'File belum dapat diproses: ' . $e->getMessage()]);
        }
    }

    public function previewImport()
    {
        if (!session()->has('smart_import_file') || !session()->has('smart_import_summary')) {
            return redirect('/mahasiswa')->withErrors(['import' => 'Sesi preview tidak ditemukan. Silakan upload ulang file.']);
        }
        return view('mahasiswa.import-preview', [
            'summary' => session('smart_import_summary'),
            'filename' => session('smart_import_original_name', 'File import'),
            'mode' => session('smart_import_mode', 'append'),
        ]);
    }

    public function confirmImport(SmartMahasiswaImporter $importer)
    {
        $storedPath = session('smart_import_file');
        $extension = session('smart_import_extension');
        $mode = session('smart_import_mode', 'append');
        if (!$storedPath || !$extension || !Storage::disk('local')->exists($storedPath)) {
            session()->forget(['smart_import_file', 'smart_import_extension', 'smart_import_original_name', 'smart_import_summary', 'smart_import_mode']);
            return redirect('/mahasiswa')->withErrors(['import' => 'File sementara tidak ditemukan. Silakan upload ulang.']);
        }

        try {
            $absolutePath = Storage::disk('local')->path($storedPath);
            $result = $importer->import($absolutePath, $extension, $mode);
            $message = $mode === 'replace'
                ? 'Data mahasiswa berhasil diganti. Riwayat kunjungan lama tetap tersimpan.'
                : 'Smart Import selesai. Sistem berhasil mengenali kolom secara otomatis.';

            return redirect('/mahasiswa')
                ->with('success', $message)
                ->with('import_berhasil', $result['berhasil'])
                ->with('import_dilewati', $result['dilewati'])
                ->with('import_gagal', $result['gagal']);
        } catch (Throwable $e) {
            report($e);
            return redirect('/mahasiswa')->withErrors(['import' => 'Import gagal: ' . $e->getMessage()]);
        } finally {
            Storage::disk('local')->delete($storedPath);
            session()->forget(['smart_import_file', 'smart_import_extension', 'smart_import_original_name', 'smart_import_summary', 'smart_import_mode']);
        }
    }

    public function cancelImport()
    {
        $storedPath = session('smart_import_file');
        if ($storedPath) Storage::disk('local')->delete($storedPath);
        session()->forget(['smart_import_file', 'smart_import_extension', 'smart_import_original_name', 'smart_import_summary', 'smart_import_mode']);
        return redirect('/mahasiswa')->with('success', 'Proses import dibatalkan. Tidak ada data yang disimpan.');
    }

    public function template()
    {
        return response()->streamDownload(function () {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['NIM Mahasiswa', 'Nama Lengkap', 'Program Studi']);
            fclose($output);
        }, 'contoh_data_mahasiswa.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
