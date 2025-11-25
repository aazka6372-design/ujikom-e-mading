# Menu Features - E-Salsan SMK Bakti Nusantara

## Fitur Menu Berdasarkan Role

Sistem E-Salsan sekarang memiliki menu dinamis yang menyesuaikan dengan role pengguna yang login.

### 1. Menu untuk Admin
Ketika admin login, akan muncul dropdown menu "Admin" dengan submenu:
- **Kelola User** - Mengelola data pengguna (admin, guru, siswa)
- **Kelola Kategori** - Mengelola kategori artikel
- **Kelola Artikel** - Moderasi dan pengelolaan semua artikel
- **Laporan** - Melihat laporan sistem
- **Analytics** - Melihat statistik dan analitik website

### 2. Menu untuk Guru
Ketika guru login, akan muncul dropdown menu "Guru" dengan submenu:
- **Tulis Artikel** - Membuat artikel baru
- **Statistik Saya** - Melihat statistik artikel pribadi
- **Artikel Saya** - Mengelola artikel yang telah dibuat

### 3. Menu untuk Siswa
Ketika siswa login, akan muncul dropdown menu "Siswa" dengan submenu:
- **Tulis Artikel** - Membuat artikel baru
- **Statistik Saya** - Melihat statistik artikel pribadi
- **Artikel Saya** - Mengelola artikel yang telah dibuat

## Fitur Tambahan

### 1. Notifikasi dengan Badge
- Icon bell untuk notifikasi
- Badge merah menampilkan jumlah notifikasi yang belum dibaca
- Badge hilang ketika tidak ada notifikasi baru

### 2. Styling Berdasarkan Role
- **Admin**: Border merah (#dc3545) pada dropdown
- **Guru**: Border hijau (#28a745) pada dropdown  
- **Siswa**: Border biru (#17a2b8) pada dropdown

### 3. Icon pada Menu
- Setiap menu item memiliki icon FontAwesome yang relevan
- Hover effect dengan animasi smooth
- Active state highlighting untuk halaman yang sedang dibuka

## File yang Dimodifikasi/Ditambahkan

### File Baru:
1. `assets/css/custom-menu.css` - Styling khusus untuk menu dropdown
2. `assets/js/custom-menu.js` - JavaScript untuk interaktivitas menu
3. `README_MENU_FEATURES.md` - Dokumentasi fitur menu

### File yang Dimodifikasi:
1. `partials/header.php` - Menambahkan menu dropdown berdasarkan role
2. `index.php` - Menambahkan link CSS dan JavaScript custom

## Cara Kerja

1. **Deteksi Role**: Sistem mengecek `$_SESSION['role']` untuk menentukan menu yang ditampilkan
2. **Dropdown Menu**: Menggunakan CSS dan JavaScript untuk efek hover dan click
3. **Responsive Design**: Menu menyesuaikan dengan ukuran layar (desktop/mobile)
4. **Active State**: Menu item yang sedang aktif akan di-highlight

## Browser Support

- Chrome (Latest)
- Firefox (Latest)
- Safari (Latest)
- Edge (Latest)
- Mobile browsers

## Instalasi

Fitur ini sudah terintegrasi dengan sistem yang ada. Tidak perlu instalasi tambahan.

## Troubleshooting

### Menu tidak muncul:
- Pastikan user sudah login
- Cek session role sudah ter-set dengan benar
- Pastikan file CSS dan JS ter-load dengan benar

### Styling tidak muncul:
- Clear browser cache
- Pastikan path file CSS benar
- Cek console browser untuk error

### Dropdown tidak berfungsi:
- Pastikan JavaScript ter-load
- Cek console untuk error JavaScript
- Pastikan FontAwesome ter-load untuk icon

## Update Log

**Version 1.0** (Current)
- Implementasi menu dropdown berdasarkan role
- Styling khusus untuk setiap role
- Icon dan badge notifikasi
- Responsive design
- Active state highlighting