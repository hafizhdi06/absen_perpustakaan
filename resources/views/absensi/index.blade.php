
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Absensi Perpustakaan</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .main-bg {
            background: linear-gradient(135deg, #eff6ff, #f8fafc, #dbeafe);
        }

        .input-focus:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            outline: none;
        }
    </style>
</head>

<body class="main-bg min-h-screen">

    
<!-- HEADER -->
<header class="bg-white shadow-sm">

    <div class="max-w-6xl mx-auto px-6 py-5 flex items-center gap-3">

        <!-- LOGO -->
        <div class="bg-blue-600 text-white p-3 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg"
                width="28" height="28" viewBox="0 0 24 24"
                fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">

                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>

            </svg>
        </div>

        <!-- JUDUL -->
        <div>
            <h1 class="text-xl font-bold text-slate-800">
                Perpustakaan
            </h1>

            <p class="text-sm text-slate-500">
                Sistem Informasi Absensi Pengunjung
            </p>
        </div>

        <!-- TOMBOL LOGIN ADMIN -->
        <div class="ml-auto">

            <a href="{{ url('/login') }}"
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-xl font-semibold text-sm transition shadow-sm">

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="18" height="18"
                    viewBox="0 0 24 24"
                    fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                    <polyline points="10 17 15 12 10 7"/>
                    <line x1="15" y1="12" x2="3" y2="12"/>

                </svg>

                Login Admin

            </a>

        </div>

    </div>

</header>


    <!-- KONTEN UTAMA -->
    <main class="max-w-6xl mx-auto px-5 py-12">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">

            <!-- INFORMASI -->
            <div>

                <span class="text-blue-600 font-semibold text-sm">
                    SELAMAT DATANG
                </span>

                <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mt-4 leading-tight">
                    Selamat Datang di
                    <span class="text-blue-600">
                        Perpustakaan
                    </span>
                </h2>

                <p class="text-slate-600 mt-5 leading-relaxed text-lg">
                    Silakan lakukan absensi kunjungan dengan memasukkan
                    Nomor Induk Mahasiswa (NIM) pada kolom yang tersedia.
                </p>

                <div class="mt-8 space-y-4">

                    <div class="flex items-center gap-3">
                        <div class="bg-blue-100 text-blue-600 p-2 rounded-lg">
                            ✓
                        </div>

                        <p class="text-slate-600">
                            Masukkan NIM untuk mengenali identitas mahasiswa.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="bg-blue-100 text-blue-600 p-2 rounded-lg">
                            ✓
                        </div>

                        <p class="text-slate-600">
                            Nama mahasiswa akan muncul secara otomatis.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="bg-blue-100 text-blue-600 p-2 rounded-lg">
                            ✓
                        </div>

                        <p class="text-slate-600">
                            Absensi tercatat secara otomatis di sistem.
                        </p>
                    </div>

                </div>

            </div>


            <!-- KARTU ABSENSI -->
            <div class="bg-white rounded-3xl shadow-xl p-7 md:p-9 border border-slate-100">

                <div class="text-center mb-8">

                    <div class="bg-blue-100 text-blue-600 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="32" height="32" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M19 8v6"/>
                            <path d="M22 11h-6"/>

                        </svg>

                    </div>

                    <h3 class="text-2xl font-bold text-slate-800 mt-5">
                        Absensi Pengunjung
                    </h3>

                    <p class="text-slate-500 mt-2 text-sm">
                        Isi NIM untuk melakukan absensi
                    </p>

                </div>


                <!-- NOTIFIKASI -->
                @if (session('success'))

                    <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-5">
                        {{ session('success') }}
                    </div>

                @endif

                @if (session('error'))

                    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                        {{ session('error') }}
                    </div>

                @endif

                @if ($errors->any())

                    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                        {{ $errors->first() }}
                    </div>

                @endif


                <!-- FORM ABSENSI -->
                <form action="{{ url('/absensi') }}" method="POST">

                    @csrf

                    <!-- INPUT NIM -->
                    <div class="mb-5">

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Nomor Induk Mahasiswa (NIM)
                        </label>

                        <input
                            type="text"
                            id="nim"
                            name="nim"
                            value="{{ old('nim') }}"
                            placeholder="Contoh: 20240001"
                            autocomplete="off"
                            required
                            class="input-focus w-full border border-slate-300 rounded-xl px-5 py-4 text-lg transition"
                        >

                    </div>


                    <!-- IDENTITAS MAHASISWA -->
                    <div class="mb-5">

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Nama Mahasiswa
                        </label>

                        <div class="relative">

                            <input
                                type="text"
                                id="nama"
                                placeholder="Nama akan muncul otomatis"
                                readonly
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-5 py-4 text-slate-700 font-semibold"
                            >

                            <span id="statusIcon"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-xl">
                            </span>

                        </div>

                        <p id="statusNim" class="text-sm mt-2 text-slate-500">
                            Masukkan NIM untuk mencari identitas mahasiswa.
                        </p>

                    </div>


                    <!-- TOMBOL ABSEN -->
                    <button
                        type="submit"
                        id="tombolAbsen"
                        disabled
                        class="w-full bg-slate-300 text-white font-bold py-4 rounded-xl cursor-not-allowed transition">

                        Absen Sekarang

                    </button>

                </form>


                <p class="text-center text-xs text-slate-400 mt-6">
                    Pastikan NIM dan nama yang muncul sudah benar.
                </p>

            </div>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="text-center py-6 text-sm text-slate-500">

        Sistem Informasi Absensi Pengunjung Perpustakaan

    </footer>


    <!-- SCRIPT PENCARIAN NIM -->
    <script>

        const inputNim = document.getElementById('nim');
        const inputNama = document.getElementById('nama');
        const statusNim = document.getElementById('statusNim');
        const statusIcon = document.getElementById('statusIcon');
        const tombolAbsen = document.getElementById('tombolAbsen');

        let timer;

        function resetIdentitas() {

            inputNama.value = '';

            tombolAbsen.disabled = true;

            tombolAbsen.className =
                'w-full bg-slate-300 text-white font-bold py-4 rounded-xl cursor-not-allowed transition';

            statusIcon.textContent = '';

        }


        inputNim.addEventListener('input', function () {

            clearTimeout(timer);

            const nim = this.value.trim();

            resetIdentitas();

            if (nim.length === 0) {

                statusNim.textContent =
                    'Masukkan NIM untuk mencari identitas mahasiswa.';

                statusNim.className = 'text-sm mt-2 text-slate-500';

                return;
            }

            statusNim.textContent = 'Sedang mencari data mahasiswa...';

            statusNim.className = 'text-sm mt-2 text-blue-600';

            timer = setTimeout(async function () {

                try {

                    const response = await fetch(
                        '{{ url("/cek-nim") }}',
                        {
                            method: 'POST',

                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document
                                    .querySelector('meta[name="csrf-token"]')
                                    .content
                            },

                            body: JSON.stringify({
                                nim: nim
                            })
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Gagal mengambil data.');
                    }

                    const hasil = await response.json();

                    // Pastikan NIM belum berubah
                    if (inputNim.value.trim() !== nim) {
                        return;
                    }

                    if (hasil.found) {

                        inputNama.value = hasil.nama;

                        statusNim.textContent =
                            'Data mahasiswa berhasil ditemukan.';

                        statusNim.className =
                            'text-sm mt-2 text-green-600';

                        statusIcon.textContent = '✓';

                        tombolAbsen.disabled = false;

                        tombolAbsen.className =
                            'w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition cursor-pointer';

                    } else {

                        inputNama.value = '';

                        statusNim.textContent =
                            'NIM tidak ditemukan. Silakan periksa kembali.';

                        statusNim.className =
                            'text-sm mt-2 text-red-600';

                        statusIcon.textContent = '✕';

                    }

                } catch (error) {

                    statusNim.textContent =
                        'Tidak dapat memeriksa NIM. Silakan coba lagi.';

                    statusNim.className =
                        'text-sm mt-2 text-red-600';

                }

            }, 350);

        });

    </script>

</body>
</html>
