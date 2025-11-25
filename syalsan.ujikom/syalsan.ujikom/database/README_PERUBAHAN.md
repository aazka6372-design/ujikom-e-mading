# Perubahan Database E-Salsan

## Perubahan yang Dilakukan

Database telah diubah dari `e_mading` menjadi `e_salsan` pada file-file berikut:

### File yang Diperbarui:
1. **config.php** - Konfigurasi database utama
2. **database/install.php** - Script instalasi database
3. **database/e_salsan.sql** - File SQL baru (menggantikan e_mading.sql)
4. **diagnose.php** - Script diagnosa sistem
5. **fix_database.php** - Script perbaikan database

### File yang Dihapus:
- **database/e_mading.sql** - File SQL lama

## Cara Instalasi Database Baru

1. Pastikan XAMPP Apache dan MySQL sudah berjalan
2. Akses: `http://localhost/syalsan.ujikom/database/install.php`
3. Script akan otomatis membuat database `e_salsan` dan semua tabel yang diperlukan

## Login Default

Setelah instalasi berhasil:
- **Username:** admin
- **Password:** password

## Struktur Database E-Salsan

Database `e_salsan` berisi tabel-tabel berikut:
- `user` - Data pengguna (admin, guru, siswa)
- `kategori` - Kategori artikel
- `artikel` - Konten artikel utama
- `likes` - Data like artikel
- `komentar` - Sistem komentar
- `notifikasi` - Sistem notifikasi
- `log_aktivitas` - Log aktivitas pengguna

## Troubleshooting

Jika mengalami masalah:
1. Jalankan `diagnose.php` untuk cek sistem
2. Jalankan `fix_database.php` untuk perbaikan otomatis
3. Atau jalankan ulang `database/install.php`