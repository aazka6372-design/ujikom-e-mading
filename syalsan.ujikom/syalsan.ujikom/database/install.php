<?php
// File untuk menginstall database secara otomatis
// Nonaktifkan mysqli exception untuk error handling manual
mysqli_report(MYSQLI_REPORT_OFF);
include '../config.php';

echo "<h2>Instalasi Database E-Salsan</h2>";
echo "<div style='font-family: Arial; padding: 20px;'>";

// Cek apakah database sudah ada
$check_db = mysqli_query($conn_install, "SHOW DATABASES LIKE 'e_salsan'");
if(mysqli_num_rows($check_db) == 0) {
    echo "<p style='color: orange;'>Membuat database e_salsan...</p>";
    if(mysqli_query($conn_install, "CREATE DATABASE e_salsan")) {
        echo "<p style='color: green;'>✓ Database e_salsan berhasil dibuat</p>";
    } else {
        echo "<p style='color: red;'>✗ Error membuat database: " . mysqli_error($conn_install) . "</p>";
        exit;
    }
} else {
    echo "<p style='color: green;'>✓ Database e_salsan sudah ada</p>";
}

// Pilih database
mysqli_select_db($conn_install, 'e_salsan');

// Baca file SQL
$sql = file_get_contents('e_salsan.sql');

// Pisahkan query berdasarkan semicolon
$queries = explode(';', $sql);

$success = 0;
$error = 0;

foreach($queries as $query) {
    $query = trim($query);
    if(!empty($query) && !stripos($query, 'CREATE DATABASE')) {
        // Suppress error untuk query yang mungkin sudah ada
        $result = @mysqli_query($conn_install, $query);
        if($result) {
            echo "<p style='color: green;'>✓ Query berhasil dijalankan</p>";
            $success++;
        } else {
            $error_msg = mysqli_error($conn_install);
            if(stripos($error_msg, 'already exists') !== false || stripos($error_msg, 'Duplicate entry') !== false) {
                echo "<p style='color: orange;'>⚠ Sudah ada, dilewati: " . substr($query, 0, 50) . "...</p>";
            } else {
                echo "<p style='color: red;'>✗ Error: " . $error_msg . "</p>";
                $error++;
            }
        }
    }
}

echo "<hr>";
echo "<h3>Hasil Instalasi:</h3>";
echo "<p><strong>Berhasil:</strong> $success query</p>";
echo "<p><strong>Error:</strong> $error query</p>";

if($error == 0) {
    echo "<p style='color: green; font-weight: bold;'>🎉 Database berhasil diinstall!</p>";
    echo "<p><strong>Login Admin:</strong><br>";
    echo "Username: admin<br>";
    echo "Password: password</p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>❌ Ada error dalam instalasi database</p>";
}

echo "</div>";
?>