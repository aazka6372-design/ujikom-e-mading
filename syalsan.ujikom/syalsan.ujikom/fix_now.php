<?php
include 'config.php';

// Langsung buat tabel komentar jika belum ada
$create_komentar = "
CREATE TABLE IF NOT EXISTS komentar (
    id_komentar INT PRIMARY KEY AUTO_INCREMENT,
    id_artikel INT NOT NULL,
    id_user INT NOT NULL,
    isi_komentar TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_artikel) REFERENCES artikel(id_artikel) ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE
)";

if(mysqli_query($conn, $create_komentar)) {
    echo "✓ Tabel komentar berhasil dibuat/sudah ada<br>";
    echo "<a href='dashboard/admin.php'>Kembali ke Dashboard Admin</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>