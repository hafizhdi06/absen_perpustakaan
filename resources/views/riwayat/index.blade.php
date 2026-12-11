
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Kunjungan - Perpustakaan</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-7xl mx-auto p-6">

    <!-- HEADER -->
    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Riwayat Kunjungan
            </h1>

            <p class="text-gray-500 mt-1">
                Data seluruh pengunjung perpustakaan
            </p>
        </div>

        <a href="{{ url('/dashboard') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
            Kembali ke Dashboard
        </a>

    </div>

    <!-- PENCARIAN DAN FILTER -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">

        <form action="{{ url('/riwayat') }}"
              method="GET"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <!-- PENCARIAN -->
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Cari Mahasiswa
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Masukkan NIM atau nama"
                    class="w-full border rounded-lg p-3">
            </div>

            <!-- TANGGAL -->
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Filter Tanggal
                </label>

                <input
                    type="date"
                    name="tanggal"
                    value="{{ request('tanggal') }}"
                    class="w-full border rounded-lg p-3">
            </div>

            <!-- FILTER JURUSAN -->
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Filter Jurusan
                </label>

                <select
                    name="prodi"
                    class="w-full border rounded-lg p-3 bg-white">

                    <option value="">
                        Semua Jurusan
                    </option>

                    @foreach($daftarProdi as $key => $namaProdi)

                        <option
                            value="{{ $key }}"
                            {{ request('prodi') === $key ? 'selected' : '' }}>

                            {{ $namaProdi }}

                        </option>

                    @endforeach

                </select>
            </div>

            <!-- TOMBOL -->
            <div class="flex items-end gap-2">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">

                    Cari

                </button>

                <a
                    href="{{ url('/riwayat') }}"
                    class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-lg">

                    Reset

                </a>

            </div>

        </form>

    </div>

    <!-- TABEL RIWAYAT -->
    <div class="bg-white rounded-xl shadow-sm p-6">

        <div class="flex flex-wrap justify-between items-center gap-4 mb-5">

            <div>

                <h2 class="text-xl font-bold text-gray-800">
                    Daftar Kunjungan
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Total hasil: {{ $riwayat->total() }} data
                </p>

            </div>

            <!-- EXPORT EXCEL -->
            <a
                href="{{ url('/riwayat/export') }}?{{ http_build_query(request()->only('search', 'tanggal', 'prodi')) }}"
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-lg font-semibold">

                Download Excel

            </a>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead>

                    <tr class="border-b bg-gray-50 text-gray-600">

                        <th class="p-3">No</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Program Studi</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Jam</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($riwayat as $kunjungan)

                        @php
                            $programStudi = \App\Support\ProgramStudi::resolve(
                                $kunjungan->program_studi_snapshot,
                                optional($kunjungan->mahasiswa)->program_studi
                            );
                        @endphp

                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-3">
                                {{ $riwayat->firstItem() + $loop->index }}
                            </td>

                            <td class="p-3">
                                {{ $kunjungan->nim_snapshot ?: optional($kunjungan->mahasiswa)->nim ?: 'Data mahasiswa lama' }}
                            </td>

                            <td class="p-3 font-medium">
                                {{ $kunjungan->nama_snapshot ?: optional($kunjungan->mahasiswa)->nama ?: 'Data mahasiswa lama' }}
                            </td>

                            <td class="p-3">
                                {{ \App\Support\ProgramStudi::label($programStudi) }}
                            </td>

                            <td class="p-3">
                                {{ $kunjungan->tanggal_kunjungan }}
                            </td>

                            <td class="p-3">
                                {{ $kunjungan->jam_kunjungan }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center p-8 text-gray-500">

                                Data kunjungan tidak ditemukan.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        <div class="mt-6">

            {{ $riwayat->links() }}

        </div>

    </div>

</div>

</body>
</html>
