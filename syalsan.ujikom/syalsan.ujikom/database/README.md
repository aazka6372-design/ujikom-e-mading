# Database Setup E-Mading

## Cara Install Database

### Metode 1: Manual (phpMyAdmin)
1. Buka phpMyAdmin di browser: `http://localhost/phpmyadmin`
2. Import file `e_mading.sql`
3. Database dan tabel akan terbuat otomatis

### Metode 2: Otomatis (Web Installer)
1. Pastikan XAMPP sudah running
2. Buka browser dan akses: `http://localhost/syalsan.ujikom/database/install.php`
3. Database akan terinstall otomatis

## Struktur Database

### Tabel yang dibuat:
- **user** - Data pengguna (Admin, Guru, Siswa)
- **kategori** - Kategori artikel
- **artikel** - Konten artikel/mading
- **likes** - Data suka artikel
- **log_aktivitas** - Log aktivitas pengguna

### Login Default:
- **Username:** admin
- **Password:** password
- **Role:** admin

## Setelah Install
Setelah database berhasil diinstall, Anda bisa melanjutkan ke Fase 2: Sistem Autentikasi.