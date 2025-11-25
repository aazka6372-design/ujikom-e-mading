<?php
include 'config.php';

// Cek apakah kolom foto_profil sudah ada
$check_query = "SHOW COLUMNS FROM user LIKE 'foto_profil'";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) == 0) {
    // Tambahkan kolom foto_profil
    $query = "ALTER TABLE user ADD COLUMN foto_profil VARCHAR(255) NULL AFTER username";
    
    if (mysqli_query($conn, $query)) {
        echo "Kolom foto_profil berhasil ditambahkan!<br>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Kolom foto_profil sudah ada!<br>";
}

// Tampilkan struktur tabel untuk verifikasi
echo "<br>Struktur tabel user:<br>";
$columns = mysqli_query($conn, "SHOW COLUMNS FROM user");
while($col = mysqli_fetch_assoc($columns)) {
    echo "- {$col['Field']} ({$col['Type']})<br>";
}

mysqli_close($conn);
?>