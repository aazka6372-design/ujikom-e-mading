-- Insert sample data untuk artikel
INSERT INTO `artikel` (`judul`, `isi`, `foto`, `id_kategori`, `id_user`, `status`, `created_at`) VALUES
('Teknologi AI Mengubah Dunia Pendidikan', 'Artificial Intelligence kini menjadi bagian penting dalam transformasi pendidikan modern...', NULL, 1, 1, 'published', NOW()),
('Tips Belajar Efektif untuk Siswa SMK', 'Belajar di SMK membutuhkan strategi khusus agar dapat memahami teori dan praktek dengan baik...', NULL, 2, 1, 'published', NOW()),
('Prestasi Siswa SMK Bakti Nusantara di Lomba Nasional', 'Siswa SMK Bakti Nusantara berhasil meraih juara 1 dalam kompetisi programming tingkat nasional...', NULL, 3, 1, 'published', NOW()),
('Cara Mempersiapkan Diri Menghadapi Ujikom', 'Ujian Kompetensi adalah momen penting bagi siswa SMK untuk menunjukkan kemampuan mereka...', NULL, 2, 1, 'published', NOW()),
('Industri 4.0 dan Peluang Kerja untuk Lulusan SMK', 'Era industri 4.0 membuka banyak peluang kerja baru bagi lulusan SMK yang kompeten...', NULL, 1, 1, 'published', NOW()),
('Kegiatan Ekstrakurikuler yang Wajib Diikuti', 'Ekstrakurikuler bukan hanya untuk bersenang-senang, tapi juga mengembangkan soft skill...', NULL, 4, 1, 'published', NOW()),
('Pentingnya Magang untuk Siswa SMK', 'Program magang memberikan pengalaman kerja nyata yang sangat berharga bagi siswa SMK...', NULL, 2, 1, 'published', NOW()),
('Inovasi Terbaru dalam Dunia Teknologi Informasi', 'Perkembangan teknologi informasi terus berkembang pesat dengan berbagai inovasi baru...', NULL, 1, 1, 'published', NOW());

-- Jika belum ada kategori, insert kategori dulu
INSERT INTO `kategori` (`nama_kategori`) VALUES
('Teknologi'),
('Pendidikan'),
('Prestasi'),
('Kegiatan Sekolah'),
('Berita Umum');
