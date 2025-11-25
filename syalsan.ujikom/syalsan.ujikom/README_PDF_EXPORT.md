# Fitur Export PDF - Syalsan News

## Deskripsi
Sistem export PDF telah ditambahkan ke admin panel untuk menghasilkan laporan dalam format PDF yang dapat dicetak dan disimpan.

## Fitur Utama

### 1. Export Manual
- **Lokasi**: Dashboard > Laporan
- **Cara Akses**: Klik dropdown pada tombol export (Users/Artikel/Aktivitas)
- **Format**: Pilih CSV atau PDF
- **Output**: File PDF langsung diunduh ke browser

### 2. Auto-Generate PDF
- **Trigger**: Otomatis saat ada data baru ditambahkan
- **User Baru**: PDF laporan users dibuat saat admin menambah user baru
- **Artikel Baru**: PDF laporan artikel dibuat saat artikel baru ditambahkan
- **Lokasi Penyimpanan**: `/reports/` folder

### 3. Manajemen Laporan PDF
- **Halaman**: Dashboard > Laporan PDF
- **Fitur**:
  - Lihat semua PDF yang telah dibuat
  - Download PDF
  - Hapus PDF lama
  - Generate semua laporan sekaligus

## File-file Terkait

### Core Files
- `dashboard/export_pdf.php` - Export PDF manual
- `dashboard/pdf_generator.php` - Helper functions untuk generate PDF
- `dashboard/view_reports.php` - Halaman manajemen PDF
- `dashboard/generate_all_reports.php` - Generate semua laporan
- `dashboard/delete_report.php` - Hapus laporan PDF

### Modified Files
- `dashboard/reports.php` - Ditambah dropdown export PDF
- `dashboard/add_user.php` - Auto-generate PDF saat user baru
- `dashboard/add_article_process.php` - Auto-generate PDF saat artikel baru
- `assets/css/admin-style.css` - CSS untuk dropdown

### Folders
- `reports/` - Folder penyimpanan PDF
- `reports/.htaccess` - Konfigurasi akses PDF

## Cara Penggunaan

### Export Manual
1. Masuk ke Dashboard > Laporan
2. Klik dropdown pada tombol export yang diinginkan
3. Pilih "PDF"
4. File PDF akan otomatis diunduh

### Melihat Laporan Tersimpan
1. Masuk ke Dashboard > Laporan PDF
2. Lihat daftar semua PDF yang telah dibuat
3. Klik "Lihat" untuk membuka di tab baru
4. Klik "Download" untuk mengunduh
5. Klik "Hapus" untuk menghapus file

### Generate Semua Laporan
1. Masuk ke Dashboard > Laporan PDF
2. Klik "Generate Semua Laporan"
3. Sistem akan membuat PDF untuk Users, Artikel, dan Aktivitas

## Format PDF

### Header
- Judul laporan
- Tanggal dan waktu generate
- Logo/nama sistem

### Content
- Tabel data dengan styling yang rapi
- Pagination otomatis untuk data banyak
- Format tanggal yang konsisten

### Footer
- Informasi generator
- Nomor halaman (jika multi-page)

## Keamanan
- Hanya admin yang bisa akses fitur PDF
- File PDF disimpan di folder terproteksi
- Validasi nama file untuk mencegah directory traversal
- Hanya file PDF yang diizinkan di folder reports

## Testing
- File `dashboard/test_pdf.php` untuk testing generator
- Akses: `/dashboard/test_pdf.php` (hanya untuk admin)

## Troubleshooting

### PDF Tidak Terbuat
1. Cek permission folder `reports/` (harus writable)
2. Cek koneksi database
3. Cek error log PHP

### PDF Tidak Bisa Diakses
1. Cek file `.htaccess` di folder reports
2. Cek permission file PDF
3. Cek konfigurasi web server

### Auto-Generate Tidak Jalan
1. Cek apakah file `pdf_generator.php` ter-include dengan benar
2. Cek error di session message
3. Cek log aktivitas

## Pengembangan Lanjutan
- Tambah template PDF yang lebih menarik
- Integrasi dengan library PDF yang lebih advanced (TCPDF/mPDF)
- Export dengan filter tanggal
- Email otomatis PDF ke admin
- Backup otomatis PDF ke cloud storage