# Update Fitur Ganti Seluruh Data Mahasiswa

Paket ini menambahkan pilihan mode pada Smart Import:
- **Tambahkan data**: perilaku lama, data mahasiswa lama tetap ada.
- **Ganti seluruh data mahasiswa**: mengganti daftar mahasiswa aktif dengan data valid dari file baru.

Riwayat kunjungan lama tetap dipertahankan. Sebelum mahasiswa lama dihapus, NIM, nama, dan program studi disimpan sebagai snapshot pada tabel `kunjungans`. Relasi `mahasiswa_id` kemudian menjadi NULL (ON DELETE SET NULL), sehingga catatan kunjungan tidak ikut terhapus.

## File yang diperbarui
- `app/Http/Controllers/MahasiswaController.php`
- `app/Services/SmartMahasiswaImporter.php`
- `app/Http/Controllers/RiwayatController.php`
- `app/Exports/RiwayatExport.php`
- `app/Models/Kunjungan.php`
- `database/migrations/2026_11_20_000001_preserve_kunjungan_when_replacing_mahasiswa.php`
- `resources/views/mahasiswa/index.blade.php`
- `resources/views/mahasiswa/import-preview.blade.php`
- `resources/views/dashboard/index.blade.php`
- `resources/views/riwayat/index.blade.php`

## Cara memasang
1. **Backup database terlebih dahulu** melalui phpMyAdmin (Export) atau metode backup yang biasa digunakan.
2. Ekstrak ZIP update ini.
3. Salin folder `app`, `database`, dan `resources` ke folder utama project Laravel. Izinkan Windows menggabungkan folder dan menimpa file yang diminta.
4. Buka terminal pada folder project, lalu jalankan:

   ```bash
   php artisan migrate
   php artisan view:clear
   php artisan optimize:clear
   ```

5. Jangan menjalankan `php artisan migrate:fresh`, `migrate:refresh`, atau menghapus database. Perintah tersebut dapat menghapus data.
6. Buka halaman Manajemen Mahasiswa. Di bagian Smart Import akan ada pilihan **Mode Import**.

## Cara menggunakan mode ganti
1. Pilih **Ganti seluruh data mahasiswa (riwayat tetap disimpan)**.
2. Pilih file baru dan klik Mulai Smart Import.
3. Periksa preview. Pastikan contoh NIM dan nama sudah benar.
4. Klik **Ya, Ganti Seluruh Data** hanya jika sudah yakin.
5. Proses penghapusan dan penambahan dijalankan dalam satu transaksi database. Jika penyimpanan gagal, transaksi dibatalkan agar data lama tidak setengah terhapus.

## Catatan penting
- Mode ganti hanya mengganti tabel `mahasiswa`; tabel `kunjungans` tidak dihapus.
- Riwayat lama tetap menampilkan NIM, nama, program studi, tanggal, dan jam saat kunjungan terjadi.
- Kunjungan lama yang sudah dipisahkan dari mahasiswa aktif memiliki `mahasiswa_id = NULL`. Ini disengaja agar riwayat tidak terikat ke daftar mahasiswa baru.
- File PDF harus berupa PDF teks (bukan hasil scan gambar), dan persyaratan Poppler/PHP extensions dari Smart Import sebelumnya tetap berlaku.
- Lakukan pengujian pertama dengan backup database dan satu file kecil terlebih dahulu.
