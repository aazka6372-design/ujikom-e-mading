<?php
// Script untuk memperbaiki database yang hilang/rusak
include 'config.php';

echo "<h2>Perbaikan Database E-Salsan</h2>";
echo "<div style='font-family: Arial; padding: 20px;'>";

// Cek apakah database ada
$check_db = mysqli_query($conn_install, "SHOW DATABASES LIKE 'e_salsan'");
if(mysqli_num_rows($check_db) == 0) {
    echo "<p style='color: orange;'>Database e_salsan tidak ditemukan. Membuat database...</p>";
    if(mysqli_query($conn_install, "CREATE DATABASE e_salsan")) {
        echo "<p style='color: green;'>✓ Database e_salsan berhasil dibuat</p>";
    } else {
        echo "<p style='color: red;'>✗ Error membuat database: " . mysqli_error($conn_install) . "</p>";
        exit;
    }
}

// Gunakan database e_salsan
mysqli_select_db($conn_install, 'e_salsan');

// Cek tabel yang ada
$tables = [];
$result = mysqli_query($conn_install, "SHOW TABLES");
while($row = mysqli_fetch_array($result)) {
    $tables[] = $row[0];
}

echo "<h3>Tabel yang sudah ada:</h3>";
if(empty($tables)) {
    echo "<p>Tidak ada tabel yang ditemukan</p>";
} else {
    foreach($tables as $table) {
        echo "<p>✓ $table</p>";
    }
}

// Daftar tabel yang harus ada
$required_tables = ['user', 'kategori', 'artikel', 'likes', 'log_aktivitas', 'komentar', 'notifikasi'];
$missing_tables = array_diff($required_tables, $tables);

if(!empty($missing_tables)) {
    echo "<h3 style='color: red;'>Tabel yang hilang:</h3>";
    foreach($missing_tables as $table) {
        echo "<p style='color: red;'>✗ $table</p>";
    }
    
    echo "<h3>Membuat tabel yang hilang...</h3>";
    
    // Baca dan jalankan file SQL
    $sql_file = 'database/e_salsan.sql';
    if(file_exists($sql_file)) {
        $sql = file_get_contents($sql_file);
        $queries = explode(';', $sql);
        
        $success = 0;
        $error = 0;
        
        foreach($queries as $query) {
            $query = trim($query);
            if(!empty($query) && !stripos($query, 'CREATE DATABASE')) {
                if(mysqli_query($conn_install, $query)) {
                    $success++;
                } else {
                    $error_msg = mysqli_error($conn_install);
                    if(!stripos($error_msg, 'already exists')) {
                        echo "<p style='color: red;'>✗ Error: $error_msg</p>";
                        $error++;
                    }
                }
            }
        }
        
        echo "<p style='color: green;'>✓ Proses selesai. Berhasil: $success, Error: $error</p>";
    } else {
        echo "<p style='color: red;'>✗ File SQL tidak ditemukan di $sql_file</p>";
    }
} else {
    echo "<h3 style='color: green;'>✓ Semua tabel sudah ada!</h3>";
}

// Cek ulang tabel komentar
$check_komentar = mysqli_query($conn_install, "SHOW TABLES LIKE 'komentar'");
if(mysqli_num_rows($check_komentar) > 0) {
    echo "<h3 style='color: green;'>✓ Tabel komentar sudah tersedia!</h3>";
    echo "<p><a href='dashboard/admin.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Kembali ke Dashboard Admin</a></p>";
} else {
    echo "<h3 style='color: red;'>✗ Tabel komentar masih belum ada</h3>";
    echo "<p>Silakan jalankan manual file SQL di phpMyAdmin atau hubungi administrator</p>";
}

echo "</div>";
?>