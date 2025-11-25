<?php
include 'config.php';

// Tambahkan kolom foto_profil ke tabel user
$query = "ALTER TABLE user ADD COLUMN foto_profil VARCHAR(255) NULL AFTER email";

if (mysqli_query($conn, $query)) {
    echo "Kolom foto_profil berhasil ditambahkan ke tabel user!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>