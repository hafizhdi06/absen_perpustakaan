
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin Perpustakaan</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-slate-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 text-white p-6">

        <h1 class="text-xl font-bold mb-10">
            Perpustakaan
        </h1>

        <nav class="space-y-3">

            <a href="/dashboard"
               class="block bg-blue-600 p-3 rounded-lg">
                Dashboard
            </a>

            <a href="/mahasiswa"
               class="block hover:bg-slate-700 p-3 rounded-lg">
                Data Mahasiswa
            </a>

            <a href="/riwayat"
               class="block hover:bg-slate-700 p-3 rounded-lg">
                Riwayat Kunjungan
            </a>

            <a href="/"
               target="_blank"
               class="block hover:bg-slate-700 p-3 rounded-lg">
                Halaman Absensi
            </a>

        </nav>

        <form action="/logout" method="POST" class="mt-10">
            @csrf

            <button type="submit"
                class="w-full bg-red-600 hover:bg-red-700 p-3 rounded-lg">
                Logout
            </button>
        </form>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="flex-1 p-8">

        <!-- HEADER -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-slate-800">
                Dashboard Admin
            </h2>

            <p class="text-slate-500 mt-2">
                Sistem Informasi Absensi Pengunjung Perpustakaan
            </p>
        </div>


        <!-- KARTU STATISTIK -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-slate-500">
                    Total Mahasiswa
                </p>

                <h3 class="text-3xl font-bold text-blue-600 mt-3">
                    {{ $totalMahasiswa }}
                </h3>
            </div>


            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-slate-500">
                    Kunjungan Hari Ini
                </p>

                <h3 class="text-3xl font-bold text-green-600 mt-3">
                    {{ $kunjunganHariIni }}
                </h3>
            </div>


            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-slate-500">
                    Kunjungan Bulan Ini
                </p>

                <h3 class="text-3xl font-bold text-purple-600 mt-3">
                    {{ $kunjunganBulanIni }}
                </h3>
            </div>

        </div>


        <!-- GRAFIK KUNJUNGAN -->
        <div class="bg-white p-6 rounded-xl shadow-sm mt-8">

            <div class="flex flex-wrap justify-between items-center gap-4 mb-6">

                <div>
                    <h2 class="text-xl font-bold text-slate-800">
                        Grafik Kunjungan Perpustakaan
                    </h2>

                    <p class="text-sm text-slate-500">
                        Statistik jumlah pengunjung
                    </p>
                </div>


                <!-- FILTER PERIODE -->
                <form method="GET" action="{{ url('/dashboard') }}">

                    <select name="periode"
                        onchange="this.form.submit()"
                        class="border border-slate-300 rounded-lg px-4 py-2">

                        <option value="harian"
                            {{ $periode == 'harian' ? 'selected' : '' }}>
                            7 Hari Terakhir
                        </option>

                        <option value="mingguan"
                            {{ $periode == 'mingguan' ? 'selected' : '' }}>
                            4 Minggu Terakhir
                        </option>

                        <option value="bulanan"
                            {{ $periode == 'bulanan' ? 'selected' : '' }}>
                            6 Bulan Terakhir
                        </option>

                    </select>

                </form>

            </div>


            <!-- AREA GRAFIK -->
            <div style="height: 300px;">
                <canvas id="grafikKunjungan"></canvas>
            </div>

        </div>


        <!-- TABEL KUNJUNGAN TERBARU -->
        <div class="bg-white p-6 rounded-xl shadow-sm mt-8">

            <div class="flex justify-between items-center mb-6">

                <h2 class="text-xl font-bold text-slate-800">
                    Kunjungan Terbaru
                </h2>

                <a href="/riwayat"
                   class="text-blue-600 hover:underline">
                    Lihat Semua
                </a>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-slate-100">

                        <tr>
                            <th class="p-3">NIM</th>
                            <th class="p-3">Nama Mahasiswa</th>
                            <th class="p-3">Program Studi</th>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Jam</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($kunjunganTerbaru as $kunjungan)

                            <tr class="border-b hover:bg-slate-50">

                                <td class="p-3">
                                    {{ $kunjungan->nim_snapshot ?? optional($kunjungan->mahasiswa)->nim ?? 'Data mahasiswa lama' }}
                                </td>

                                <td class="p-3">
                                    {{ $kunjungan->nama_snapshot ?? optional($kunjungan->mahasiswa)->nama ?? 'Data mahasiswa lama' }}
                                </td>

                                <td class="p-3">
                                    {{ $kunjungan->program_studi_snapshot ?? optional($kunjungan->mahasiswa)->program_studi ?? 'Belum diisi' }}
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
                                <td colspan="5"
                                    class="p-5 text-center text-slate-500">
                                    Belum ada data kunjungan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>


<!-- SCRIPT GRAFIK -->

<!-- SCRIPT GRAFIK -->
<script>

    const labels = @json($labels);
    const dataKunjungan = @json($dataGrafik);

    const ctx = document.getElementById('grafikKunjungan');

    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: labels,

            datasets: [{

                label: 'Jumlah Kunjungan',

                data: dataKunjungan,

                backgroundColor: 'rgba(59, 130, 246, 0.7)',

                borderColor: 'rgb(37, 99, 235)',

                borderWidth: 1,

                borderRadius: 6

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {
                        precision: 0
                    }

                }

            },

            plugins: {

                legend: {
                    display: true
                }

            }

        }

    });


</script>

</body>
</html>
