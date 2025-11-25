<?php
// Quick fix untuk masalah tabel komentar yang hilang
include 'config.php';

echo "<h2>Quick Fix - Tabel Komentar</h2>";
echo "<div style='font-family: Arial; padding: 20px;'>";

// Cek koneksi database
if(!$conn) {
    echo "<p style='color: red;'>✗ Koneksi database gagal</p>";
    exit;
}

// Cek apakah tabel komentar ada
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'komentar'");

if(mysqli_num_rows($check_table) == 0) {
    echo "<p style='color: red;'>✗ Tabel komentar tidak ditemukan</p>";
    echo "<p>Membuat tabel komentar...</p>";
    
    // Query untuk membuat tabel komentar
    $create_komentar = "
    CREATE TABLE komentar (
        id_komentar INT PRIMARY KEY AUTO_INCREMENT,
        id_artikel INT NOT NULL,
        id_user INT NOT NULL,
        isi_komentar TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_artikel) REFERENCES artikel(id_artikel) ON DELETE CASCADE,
        FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE
    )";
    
    if(mysqli_query($conn, $create_komentar)) {
        echo "<p style='color: green;'>✓ Tabel komentar berhasil dibuat!</p>";
    } else {
        echo "<p style='color: red;'>✗ Error membuat tabel komentar: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: green;'>✓ Tabel komentar sudah ada</p>";
}

// Cek tabel lain yang mungkin hilang
$required_tables = ['user', 'kategori', 'artikel', 'likes', 'log_aktivitas', 'notifikasi'];
$missing = [];

foreach($required_tables as $table) {
    $check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if(mysqli_num_rows($check) == 0) {
        $missing[] = $table;
    }
}

if(!empty($missing)) {
    echo "<h3 style='color: red;'>Tabel lain yang hilang:</h3>";
    foreach($missing as $table) {
        echo "<p style='color: red;'>✗ $table</p>";
    }
    echo "<p><strong>Solusi:</strong> Jalankan <a href='database/install.php'>database/install.php</a> untuk instalasi lengkap</p>";
} else {
    echo "<h3 style='color: green;'>✓ Semua tabel sudah lengkap!</h3>";
}

echo "<hr>";
echo "<p><a href='dashboard/admin.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Kembali ke Dashboard Admin</a></p>";
echo "<p><a href='database/install.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-left: 10px;'>Instalasi Database Lengkap</a></p>";

echo "</div>";
?>