<?php
// Test file untuk mengecek apakah login.php bisa diakses
echo "<h2>Test Akses Login</h2>";

// Test koneksi database
include 'config.php';
if($conn) {
    echo "<p style='color: green;'>✓ Koneksi database berhasil</p>";
    
    // Test query user
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM user");
    if($result) {
        $row = mysqli_fetch_assoc($result);
        echo "<p style='color: green;'>✓ Tabel user ada, total: " . $row['total'] . " user</p>";
    } else {
        echo "<p style='color: red;'>✗ Error query user: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Koneksi database gagal</p>";
}

// Test include header
echo "<h3>Test Include Header:</h3>";
try {
    ob_start();
    include 'partials/header.php';
    $header_content = ob_get_clean();
    echo "<p style='color: green;'>✓ Header berhasil di-include</p>";
} catch(Exception $e) {
    echo "<p style='color: red;'>✗ Error include header: " . $e->getMessage() . "</p>";
}

// Test akses login.php
echo "<h3>Link Test:</h3>";
echo "<p><a href='login.php' target='_blank'>Klik untuk test login.php</a></p>";
echo "<p><a href='index.php' target='_blank'>Klik untuk test index.php</a></p>";
?>