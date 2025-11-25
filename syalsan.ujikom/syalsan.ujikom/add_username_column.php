<?php
include 'config.php';

// Cek apakah kolom username sudah ada
$check_query = "SHOW COLUMNS FROM user LIKE 'username'";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) == 0) {
    // Tambahkan kolom username jika belum ada
    $query = "ALTER TABLE user ADD COLUMN username VARCHAR(50) AFTER nama";
    
    if (mysqli_query($conn, $query)) {
        echo "Kolom username berhasil ditambahkan!<br>";
        
        // Update username berdasarkan nama yang sudah ada
        $update_query = "UPDATE user SET username = LOWER(REPLACE(REPLACE(nama, ' ', '_'), '.', '')) WHERE username IS NULL OR username = ''";
        if (mysqli_query($conn, $update_query)) {
            echo "Username berhasil diupdate berdasarkan nama!";
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Kolom username sudah ada!";
}

// Tampilkan data user untuk verifikasi
echo "<br><br>Data user saat ini:<br>";
$users = mysqli_query($conn, "SELECT id_user, nama, username, role FROM user LIMIT 5");
while($user = mysqli_fetch_assoc($users)) {
    echo "ID: {$user['id_user']}, Nama: {$user['nama']}, Username: {$user['username']}, Role: {$user['role']}<br>";
}

mysqli_close($conn);
?>