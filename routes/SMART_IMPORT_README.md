# Smart Import Data Mahasiswa

Fitur import membaca XLSX, XLS, CSV, PDF berbasis teks, dan DOCX. Sistem mencari baris header secara otomatis berdasarkan variasi nama kolom NIM dan Nama. Kolom Program Studi bersifat opsional; jika tidak ditemukan, nilainya disimpan sebagai `Belum diisi`.

## Kebutuhan tambahan

- PHP 8.2+ dan ekstensi yang sudah dibutuhkan Laravel/PhpSpreadsheet.
- Untuk DOCX: aktifkan ekstensi PHP `zip` dan `dom` pada `php.ini` (XAMPP: hilangkan tanda `;` pada `extension=zip` dan `extension=dom`, jika tersedia), lalu restart Apache.
- Untuk PDF: pasang Poppler for Windows dan pastikan executable `pdftotext.exe` tersedia di PATH Windows. PDF hasil scan/foto belum didukung karena memerlukan OCR; PDF harus memiliki teks yang dapat diseleksi.

## Cara penggunaan

1. Masuk sebagai admin.
2. Buka Manajemen Mahasiswa.
3. Pilih file dan tekan **Import Sekarang**.
4. Sistem menampilkan preview dan contoh hasil pembacaan. Tekan **Konfirmasi & Import Data** hanya setelah data terlihat benar.
5. NIM dan Nama wajib dikenali dari judul kolom. Nama kolom dapat berupa contoh seperti `NIM`, `NIM Mahasiswa`, `Nomor Induk Mahasiswa`, `Nama`, `Nama Lengkap`, atau `Nama Mahasiswa`.
6. NIM yang sudah ada di database atau berulang dalam file akan dilewati. Baris yang memiliki NIM atau Nama kosong akan dihitung gagal.

Format yang didukung: `.xlsx`, `.xls`, `.csv`, `.pdf`, `.docx`. Ukuran maksimal 20 MB.
