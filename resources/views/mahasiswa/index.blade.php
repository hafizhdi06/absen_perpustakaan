<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Mahasiswa - Perpustakaan</title>

    <style>
        :root {
            --navy: #14213d;
            --blue: #356df3;
            --blue-dark: #2456d8;
            --muted: #718096;
            --line: #e8edf5;
            --surface: #ffffff;
            --page: #f5f7fc;
            --green: #079669;
            --shadow: 0 12px 35px rgba(28, 45, 86, .055);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background:
                radial-gradient(circle at 8% 0%, rgba(75, 125, 255, .09), transparent 28rem),
                var(--page);
            color: #24324b;
            min-height: 100vh;
        }

        button, input, select { font: inherit; }
        .page { width: min(1420px, 100%); margin: auto; padding: 34px 30px 55px; }

        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            gap: 20px; margin-bottom: 28px;
        }
        .brandline { display: flex; align-items: center; gap: 14px; }
        .brand-icon {
            width: 52px; height: 52px; display: grid; place-items: center;
            border-radius: 16px; color: white; font-size: 24px;
            background: linear-gradient(145deg, #477eff, #244fd2);
            box-shadow: 0 9px 20px rgba(53, 109, 243, .24);
        }
        .eyebrow {
            color: var(--blue); font-size: 10px; font-weight: 800;
            letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 5px;
        }
        .topbar h1 { color: var(--navy); font-size: clamp(23px, 3vw, 30px); letter-spacing: -.7px; }
        .topbar p { color: var(--muted); margin-top: 5px; font-size: 13px; }
        .btn {
            display: inline-flex; justify-content: center; align-items: center; gap: 9px;
            border: 0; border-radius: 11px; padding: 12px 17px; cursor: pointer;
            text-decoration: none; font-size: 13px; font-weight: 700;
            transition: transform .2s, box-shadow .2s, background .2s;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-light { background: white; color: #40506b; border: 1px solid var(--line); box-shadow: 0 3px 10px rgba(20,33,61,.03); }
        .btn-blue { color: white; background: linear-gradient(135deg, #477eff, #2858dc); box-shadow: 0 8px 17px rgba(53,109,243,.2); }
        .btn-green { color: white; background: linear-gradient(135deg, #0dbb86, #078a67); box-shadow: 0 8px 17px rgba(7,150,105,.18); }
        .btn:focus-visible, input:focus-visible, select:focus-visible { outline: 3px solid rgba(53,109,243,.2); outline-offset: 2px; }

        .alert {
            padding: 16px 19px; border-radius: 13px; margin-bottom: 19px;
            font-size: 13px; line-height: 1.8; border: 1px solid transparent;
        }
        .alert-success { background: #ecfbf4; color: #087653; border-color: #b8efd7; }
        .alert-error { background: #fff1f1; color: #b42332; border-color: #ffd0d0; }

        .stats {
            display: grid; grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px; margin-bottom: 22px;
        }
        .stat-card {
            position: relative; overflow: hidden; display: flex; align-items: center; gap: 15px;
            padding: 21px; border: 1px solid var(--line); border-radius: 17px;
            background: var(--surface); box-shadow: var(--shadow);
        }
        .stat-card::after {
            content: ""; position: absolute; width: 95px; height: 95px; border-radius: 50%;
            right: -35px; top: -42px; background: rgba(72, 119, 244, .055);
        }
        .stat-icon {
            width: 49px; height: 49px; flex: 0 0 49px; display: grid; place-items: center;
            border-radius: 15px; font-size: 22px;
        }
        .icon-blue { background: #edf3ff; }
        .icon-green { background: #eafaf3; }
        .icon-purple { background: #f3efff; }
        .stat-info span { color: var(--muted); font-size: 12px; font-weight: 600; }
        .stat-info h2 { color: var(--navy); font-size: 24px; margin-top: 5px; letter-spacing: -.5px; }

        .card {
            background: var(--surface); border: 1px solid var(--line); border-radius: 18px;
            padding: 25px; margin-bottom: 21px; box-shadow: var(--shadow);
        }
        .section-heading { display: flex; align-items: center; gap: 12px; margin-bottom: 7px; }
        .section-icon {
            width: 39px; height: 39px; display: grid; place-items: center;
            border-radius: 12px; background: #edf3ff; font-size: 19px;
        }
        .section-heading h2 { color: var(--navy); font-size: 18px; letter-spacing: -.25px; }
        .card-description { color: var(--muted); font-size: 12px; line-height: 1.7; margin: 0 0 20px 51px; }

        .import-note {
            display: flex; gap: 11px; align-items: flex-start;
            background: linear-gradient(110deg, #effbf6, #f6fdf9);
            color: #176b50; border: 1px solid #c8efdc; border-radius: 12px;
            padding: 13px 15px; margin-bottom: 21px; font-size: 12px; line-height: 1.7;
        }
        .note-icon { font-size: 17px; line-height: 1.3; }

        .field-label { display: block; color: #34435d; font-size: 12px; font-weight: 750; margin-bottom: 8px; }
        .mode-panel {
            padding: 17px; border: 1px solid #e5ebf5; border-radius: 14px;
            background: #fbfcff; margin-bottom: 18px;
        }
        .mode-select {
            width: 100%; max-width: 520px; padding: 12px 42px 12px 14px;
            border: 1px solid #dce5f2; border-radius: 10px; color: #263650;
            background: white; font-size: 13px; cursor: pointer;
        }
        .mode-help { display: block; margin-top: 9px; color: var(--muted); font-size: 11px; line-height: 1.65; }

        .upload-area {
            position: relative; padding: 34px 20px 28px; text-align: center;
            border: 2px dashed #c8d6ee; border-radius: 16px;
            background: linear-gradient(145deg, #f8faff, #f4f7ff);
            transition: .2s ease;
        }
        .upload-area:hover, .upload-area.dragover {
            border-color: #5484fa; background: #eff5ff;
            box-shadow: inset 0 0 0 1px rgba(53,109,243,.06);
        }
        .upload-symbol {
            width: 62px; height: 62px; margin: 0 auto 13px; display: grid; place-items: center;
            border-radius: 19px; background: white; box-shadow: 0 7px 20px rgba(53,109,243,.11);
            font-size: 28px;
        }
        .upload-area h3 { color: var(--navy); font-size: 16px; margin-bottom: 6px; }
        .upload-area p { color: var(--muted); font-size: 12px; margin-bottom: 17px; }
        .file-input {
            display: block; width: min(100%, 540px); margin: auto; padding: 10px;
            background: white; border: 1px solid #dce5f2; border-radius: 10px; color: #52617a; font-size: 12px;
        }
        .file-name {
            display: none; width: fit-content; max-width: 100%; margin: 13px auto 0;
            padding: 8px 12px; border-radius: 9px; background: #eaf2ff; color: #2456c8;
            font-size: 12px; font-weight: 700; overflow-wrap: anywhere;
        }
        .import-info { display: flex; flex-wrap: wrap; align-items: center; gap: 7px; margin: 15px 0 19px; }
        .format-tag {
            padding: 7px 10px; border-radius: 8px; background: #f0f4fb; color: #53627a;
            font-size: 10px; font-weight: 800; letter-spacing: .3px;
        }
        .import-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .small-hint { color: #8a96a9; font-size: 11px; }

        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 17px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { color: #34435d; font-size: 12px; font-weight: 750; }
        .form-group input {
            width: 100%; padding: 12px 14px; border: 1px solid #dce5f2;
            border-radius: 10px; outline: none; color: #263650; background: #fff; font-size: 13px; transition: .2s;
        }
        .form-group input:focus, .search-box:focus { border-color: #5484fa; box-shadow: 0 0 0 3px rgba(53,109,243,.1); }
        .form-actions { margin-top: 19px; }

        .table-header { display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap; margin-bottom: 17px; }
        .table-header .card-description { margin: 0 0 0 51px; }
        .search-box {
            width: 290px; max-width: 100%; padding: 11px 13px; border: 1px solid #dce5f2;
            border-radius: 10px; outline: none; background: white; font-size: 12px; transition: .2s;
        }
        .table-wrapper { overflow-x: auto; border: 1px solid #e9eef6; border-radius: 12px; }
        table { width: 100%; min-width: 650px; border-collapse: collapse; }
        th { padding: 14px 15px; background: #f7f9fd; color: #65738a; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: .65px; }
        td { padding: 14px 15px; border-top: 1px solid #edf1f7; color: #53617a; font-size: 12px; }
        tbody tr { transition: background .15s; }
        tbody tr:hover { background: #f8faff; }
        .number { width: 55px; color: #9aa5b5; }
        .student-name { color: #273650; font-weight: 700; }
        .nim-badge { display: inline-block; padding: 6px 9px; border-radius: 7px; background: #edf3ff; color: #2c5fd8; font-size: 11px; font-weight: 750; }
        .prodi-badge { display: inline-block; padding: 6px 9px; border-radius: 7px; background: #f1f4f8; color: #5b687d; font-size: 10px; font-weight: 650; }
        .empty { text-align: center; padding: 34px; color: #98a3b4; }
        .table-footer { display: flex; justify-content: space-between; gap: 10px; margin-top: 13px; color: #8995a8; font-size: 11px; }

        @media (max-width: 850px) {
            .page { padding: 25px 20px 40px; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 600px) {
            .page { padding: 19px 13px 35px; }
            .topbar { align-items: flex-start; flex-direction: column; }
            .topbar .btn { width: 100%; }
            .stats { grid-template-columns: 1fr; gap: 11px; }
            .stat-card { padding: 17px; }
            .card { padding: 18px 15px; border-radius: 15px; }
            .card-description { margin-left: 0; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: auto; }
            .search-box { width: 100%; }
            .table-header { align-items: stretch; flex-direction: column; }
            .table-header .card-description { margin-left: 0; }
            .upload-area { padding: 27px 13px 22px; }
            .import-actions .btn { width: 100%; }
            .table-footer { flex-direction: column; }
        }
    </style>
</head>

<body>
<div class="page">

    <header class="topbar">
        <div class="brandline">
            <div class="brand-icon">🎓</div>
            <div>
                <div class="eyebrow">Library Management System</div>
                <h1>Manajemen Mahasiswa</h1>
                <p>Kelola dan pantau data mahasiswa perpustakaan.</p>
            </div>
        </div>
        <a href="{{ url('/dashboard') }}" class="btn btn-light">← Kembali ke Dashboard</a>
    </header>

    @if(session('success'))
        <div class="alert alert-success">
            <strong>✓ {{ session('success') }}</strong>
            @if(session()->has('import_berhasil'))
                <hr style="margin:12px 0; border:0; border-top:1px solid #b8efd7;">
                Berhasil ditambahkan: <strong>{{ session('import_berhasil') }}</strong><br>
                Data dilewati: <strong>{{ session('import_dilewati') }}</strong><br>
                Gagal validasi: <strong>{{ session('import_gagal') }}</strong>
            @endif
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="stats">
        <div class="stat-card">
            <div class="stat-icon icon-blue">👨‍🎓</div>
            <div class="stat-info">
                <span>Total Mahasiswa</span>
                <h2>{{ $mahasiswa->count() }}</h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-green">📥</div>
            <div class="stat-info">
                <span>Metode Import</span>
                <h2 style="font-size:19px;">Smart Import</h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-purple">📚</div>
            <div class="stat-info">
                <span>Status Database</span>
                <h2 style="font-size:19px;">Aktif</h2>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="section-heading">
            <div class="section-icon">📊</div>
            <h2>Smart Import Mahasiswa</h2>
        </div>
        <p class="card-description">Masukkan data mahasiswa dalam jumlah banyak. Sistem akan mendeteksi kolom secara otomatis.</p>


        <form action="{{ url('/mahasiswa/import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mode-panel">
                <label for="importMode" class="field-label">Mode Import</label>
                <select name="mode" id="importMode" class="mode-select">
                    <option value="append">Tambahkan data (data lama tetap ada)</option>
                    <option value="replace">Ganti seluruh data mahasiswa (riwayat tetap disimpan)</option>
                </select>
                <small class="mode-help">Pilih "Ganti seluruh data" hanya jika file baru sudah benar dan lengkap. Data kunjungan lama tetap disimpan beserta NIM, nama, dan program studi saat kunjungan.</small>
            </div>

            <div class="upload-area" id="uploadArea">
                <div class="upload-symbol">📂</div>
                <h3>Pilih File Data Mahasiswa</h3>
                <p>Klik tombol pilih file atau seret file ke area ini.</p>
                <input type="file" name="file" class="file-input" id="fileImport" accept=".xlsx,.xls,.csv,.pdf,.docx" required>
                <div class="file-name" id="fileName"></div>
            </div>

            <div class="import-info">
                <span class="format-tag">XLSX</span>
                <span class="format-tag">XLS</span>
                <span class="format-tag">CSV</span>
                <span class="format-tag">PDF</span>
                <span class="format-tag">DOCX</span>
                <span class="format-tag">MAKS. 20 MB</span>
            </div>

            <div class="import-actions">
                <button type="submit" class="btn btn-green">↑ Mulai Smart Import</button>
                <span class="small-hint">Pastikan file yang dipilih berisi data mahasiswa.</span>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="section-heading">
            <div class="section-icon">➕</div>
            <h2>Tambah Mahasiswa</h2>
        </div>
        <p class="card-description">Masukkan informasi mahasiswa secara manual.</p>

        <form action="{{ url('/mahasiswa') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="nim">NIM / NPM</label>
                    <input type="text" id="nim" name="nim" placeholder="Masukkan NIM atau NPM" value="{{ old('nim') }}" required>
                </div>
                <div class="form-group">
                    <label for="nama">Nama Mahasiswa</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" value="{{ old('nama') }}" required>
                </div>
                <div class="form-group full">
                    <label for="program_studi">Program Studi</label>
                    <input type="text" id="program_studi" name="program_studi" placeholder="Masukkan program studi" value="{{ old('program_studi') }}" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-blue">＋ Simpan Mahasiswa</button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="table-header">
            <div>
                <div class="section-heading">
                    <div class="section-icon">👥</div>
                    <h2>Daftar Mahasiswa</h2>
                </div>
                <p class="card-description">Data mahasiswa yang tersimpan dalam database.</p>
            </div>
            <input type="text" id="searchStudent" class="search-box" placeholder="⌕  Cari NIM atau nama mahasiswa...">
        </div>

        <div class="table-wrapper">
            <table id="studentTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM / NPM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswa as $index => $mhs)
                        <tr class="student-row">
                            <td class="number">{{ $index + 1 }}</td>
                            <td><span class="nim-badge">{{ $mhs->nim }}</span></td>
                            <td class="student-name">{{ $mhs->nama }}</td>
                            <td><span class="prodi-badge">{{ $mhs->program_studi }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">📭 Belum ada data mahasiswa.</td>
                        </tr>
                    @endforelse
                    <tr id="noSearchResult" style="display:none;">
                        <td colspan="4" class="empty">Mahasiswa yang kamu cari tidak ditemukan.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span>Total {{ $mahasiswa->count() }} mahasiswa terdaftar.</span>
            <span>Data diperbarui mengikuti database.</span>
        </div>
    </section>
</div>

<script>
    // Menampilkan nama file yang dipilih
    const fileInput = document.getElementById('fileImport');
    const fileName = document.getElementById('fileName');
    const uploadArea = document.getElementById('uploadArea');

    fileInput.addEventListener('change', function () {
        if (this.files.length > 0) {
            const file = this.files[0];
            const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
            fileName.style.display = 'block';
            fileName.textContent = '📄 ' + file.name + ' · ' + sizeMb + ' MB';
        } else {
            fileName.style.display = 'none';
            fileName.textContent = '';
        }
    });

    // Dukungan drag and drop file
    ['dragenter', 'dragover'].forEach(function (eventName) {
        uploadArea.addEventListener(eventName, function (event) {
            event.preventDefault();
            uploadArea.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(function (eventName) {
        uploadArea.addEventListener(eventName, function (event) {
            event.preventDefault();
            uploadArea.classList.remove('dragover');
        });
    });

    uploadArea.addEventListener('drop', function (event) {
        const files = event.dataTransfer.files;
        if (files.length) {
            fileInput.files = files;
            fileInput.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });

    // Pencarian mahasiswa
    const searchInput = document.getElementById('searchStudent');
    const studentRows = document.querySelectorAll('.student-row');
    const noResult = document.getElementById('noSearchResult');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        studentRows.forEach(function (row) {
            const match = row.textContent.toLowerCase().includes(keyword);
            row.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });

        noResult.style.display = visibleCount === 0 ? '' : 'none';
    });
</script>
</body>
</html>
