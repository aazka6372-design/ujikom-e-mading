# Fitur Tambah Artikel dengan Modal

## Fitur yang Ditambahkan

### 1. Modal Tambah Artikel
- Modal responsif dengan Bootstrap 4
- Form lengkap untuk input artikel baru
- Upload foto opsional
- Pilihan kategori dari database
- Pilihan status (Draft/Published)

### 2. Proses Backend
- File terpisah `add_article_process.php` untuk menangani proses
- Validasi input dan sanitasi data
- Upload file dengan validasi tipe gambar
- Notifikasi sukses/error dengan session

### 3. Perbaikan UI/UX
- CSS custom untuk tampilan yang lebih baik
- Alert notifikasi yang dapat ditutup
- Tombol yang responsif
- Form yang user-friendly

## Cara Menggunakan

1. **Akses Halaman Admin:**
   - Login sebagai admin
   - Masuk ke menu "Kelola Artikel"

2. **Tambah Artikel Baru:**
   - Klik tombol "Tambah Artikel" di pojok kanan atas
   - Isi form yang muncul di modal:
     - Judul artikel (wajib)
     - Kategori (pilih dari dropdown)
     - Isi artikel (wajib)
     - Foto (opsional)
     - Status (Draft/Published)
   - Klik "Simpan Artikel"

3. **Hasil:**
   - Artikel akan tersimpan di database
   - Notifikasi sukses akan muncul
   - Halaman akan refresh menampilkan artikel baru

## File yang Dimodifikasi/Ditambahkan

### File Baru:
- `dashboard/add_article_process.php` - Proses backend
- `assets/css/admin-custom.css` - Styling khusus

### File yang Dimodifikasi:
- `dashboard/manage_articles.php` - Tambah modal dan UI

## Fitur Keamanan

- Validasi session admin
- Sanitasi input dengan `mysqli_real_escape_string()`
- Validasi tipe file upload
- Proteksi direktori upload

## Kompatibilitas

- Bootstrap 4.0.0
- jQuery 1.12.4
- PHP 7.0+
- MySQL 5.7+