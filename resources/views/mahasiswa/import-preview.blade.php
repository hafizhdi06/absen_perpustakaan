


<style>
    .import-preview-container {
        max-width: 1100px;
        margin: 30px auto;
        padding: 20px;
    }

    .preview-card {
        background: #fff;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 4px 18px rgba(0,0,0,.06);
        margin-bottom: 20px;
    }

    .preview-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #222;
    }

    .preview-description {
        color: #777;
        margin-bottom: 20px;
    }

    .mapping-item {
        background: #f8f9fa;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        gap: 15px;
    }

    .mapping-item strong {
        color: #333;
    }

    .mapping-value {
        color: #555;
        text-align: right;
    }

    .preview-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    .preview-table th,
    .preview-table td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    .preview-table th {
        background: #f5f6f8;
        font-weight: 600;
    }

    .preview-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 25px;
    }

    .btn-preview {
        border: none;
        padding: 11px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-confirm {
        background: #198754;
        color: white;
    }

    .btn-cancel {
        background: #e9ecef;
        color: #333;
    }

    .warning-box {
        background: #fff8e1;
        border: 1px solid #ffe08a;
        padding: 14px;
        border-radius: 9px;
        color: #795600;
        margin-top: 15px;
    }

    @media(max-width: 600px) {
        .preview-actions {
            flex-direction: column;
        }

        .btn-preview {
            width: 100%;
        }

        .preview-table {
            font-size: 13px;
        }
    }
</style>

@php
    $columns = $summary['kolom'] ?? [];
    $jumlahBaris = $summary['jumlah_baris'] ?? 0;

    $sampleRows = $summary['preview']
        ?? $summary['contoh_data']
        ?? $summary['sample']
        ?? [];

    $filename = $filename ?? 'File import';

    $columnNames = [
        'nim' => 'NIM / NPM',
        'nama' => 'Nama Mahasiswa',
        'program_studi' => 'Program Studi',
    ];
@endphp

<div class="import-preview-container">

    <div class="preview-card">

        <h2 class="preview-title">
            Periksa Data Sebelum Diimport
        </h2>

        <p class="preview-description">
            Periksa hasil pembacaan file sebelum menyimpan
            data mahasiswa ke database.
        </p>

        <p>
            File:
            <strong>{{ $filename }}</strong>
        </p>

        <p>
            Sistem menemukan sekitar
            <strong>{{ $jumlahBaris }}</strong>
            baris data.
        </p>

        <h4 style="margin-top:25px; margin-bottom:15px;">
            Hasil Pengenalan Kolom
        </h4>

        <div class="mapping-container">

            @forelse($columns as $label => $column)

                <div class="mapping-item">

                    <strong>
                        {{ $columnNames[$label] ?? ucfirst(str_replace('_', ' ', $label)) }}
                    </strong>

                    <span class="mapping-value">

                        @if($column === null)
                            Tidak ditemukan (akan diisi default)

                        @elseif(is_numeric($column))
                            Kolom ke-{{ (int) $column + 1 }}

                        @else
                            Kolom {{ $column }}
                        @endif

                    </span>

                </div>

            @empty

                <p>Informasi kolom belum tersedia.</p>

            @endforelse

        </div>

        @if(($mode ?? 'append') === 'replace')
            <div class="warning-box" style="background:#fff1f2;border-color:#fecdd3;color:#9f1239;">
                <strong>PERINGATAN: GANTI SELURUH DATA MAHASISWA</strong><br>
                Setelah dikonfirmasi, semua data mahasiswa aktif yang lama akan diganti dengan data valid dari file ini.
                Riwayat kunjungan lama tidak dihapus; NIM, nama, dan program studi pada saat kunjungan akan tetap tersimpan.
                Pastikan contoh data di bawah sudah benar sebelum melanjutkan.
            </div>
        @else
            <div class="warning-box">
                <strong>Mode Tambahkan Data:</strong>
                NIM/NPM yang sudah terdaftar atau muncul lebih dari
                satu kali akan dilewati. Baris tanpa NIM atau Nama
                tidak akan dimasukkan. Data mahasiswa lama tetap dipertahankan.
            </div>
        @endif

    </div>

    <div class="preview-card">

        <h4>Contoh Data yang Akan Diimport</h4>

        @if(count($sampleRows) > 0)

            <div style="overflow-x:auto;">

                <table class="preview-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIM / NPM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Program Studi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($sampleRows as $index => $row)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ is_array($row) ? ($row['nim'] ?? $row['npm'] ?? '-') : '-' }}
                                </td>

                                <td>
                                    {{ is_array($row) ? ($row['nama'] ?? '-') : '-' }}
                                </td>

                                <td>
                                    {{ is_array($row) ? ($row['program_studi'] ?? 'Belum diisi') : 'Belum diisi' }}
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <p style="color:#777;">
                Belum ada contoh data yang dapat ditampilkan.
            </p>

        @endif

        <div class="preview-actions">

            <form action="{{ url('/mahasiswa/import/cancel') }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="btn-preview btn-cancel">
                    Batalkan Import
                </button>

            </form>

            <form action="{{ url('/mahasiswa/import/confirm') }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="btn-preview btn-confirm">
                    {{ ($mode ?? 'append') === 'replace' ? 'Ya, Ganti Seluruh Data' : 'Konfirmasi dan Import' }}
                </button>

            </form>

        </div>

    </div>

</div>


