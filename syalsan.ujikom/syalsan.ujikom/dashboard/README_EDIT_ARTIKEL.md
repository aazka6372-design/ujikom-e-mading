# Fitur Edit Artikel

## Perubahan yang Ditambahkan

### 1. Tombol Edit di Halaman Kelola Artikel
- Ditambahkan tombol "✏️ Edit" pada setiap baris artikel di tabel
- Tombol menggunakan style warning (kuning) untuk membedakan dari tombol lainnya
- Link mengarah ke `edit_article.php?id={id_artikel}`

### 2. Perbaikan Halaman Edit Artikel
- **Validasi Upload File**: Hanya menerima format JPG, JPEG, PNG, GIF
- **Manajemen File**: Otomatis menghapus foto lama saat upload foto baru
- **Status Artikel**: Admin dapat mengubah status artikel (Draft/Published/Rejected)
- **Keamanan**: Menggunakan `htmlspecialchars()` untuk mencegah XSS
- **User Experience**: Redirect otomatis setelah berhasil update dengan pesan sukses

### 3. Fitur Keamanan
- Validasi role user (admin dapat edit semua artikel, user lain hanya artikel sendiri)
- Sanitasi input menggunakan `mysqli_real_escape_string()`
- Validasi format file upload
- Pengecekan keberadaan artikel sebelum edit

### 4. Tampilan dan UX
- Tombol dengan hover effect dan animasi
- Pesan sukses/error yang informatif
- Preview foto artikel saat ini
- Form yang responsive dan user-friendly
- Navigasi yang konsisten berdasarkan role user

## Cara Menggunakan

### Untuk Admin:
1. Masuk ke halaman "Kelola Artikel"
2. Klik tombol "✏️ Edit" pada artikel yang ingin diedit
3. Ubah data yang diperlukan (judul, kategori, isi, foto, status)
4. Klik "💾 Update Artikel"
5. Akan diarahkan kembali ke halaman Kelola Artikel dengan pesan sukses

### Untuk Guru/Siswa:
1. Masuk ke dashboard masing-masing
2. Klik artikel yang ingin diedit (jika ada tombol edit)
3. Ubah data yang diperlukan (tidak bisa mengubah status)
4. Klik "💾 Update Artikel"
5. Akan diarahkan kembali ke dashboard dengan pesan sukses

## File yang Dimodifikasi
- `dashboard/manage_articles.php` - Menambahkan tombol edit
- `dashboard/edit_article.php` - Perbaikan form dan validasi
- `assets/css/admin-style.css` - Menambahkan style untuk tombol dan utility classes

## Catatan Teknis
- Upload foto menggunakan timestamp dan uniqid untuk mencegah konflik nama file
- Foto lama otomatis dihapus saat upload foto baru
- Validasi file dilakukan di sisi server
- Session digunakan untuk menyimpan pesan sukses/error