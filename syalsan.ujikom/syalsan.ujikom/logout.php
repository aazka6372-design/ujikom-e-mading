<?php
session_start();
include 'config.php';

// Log aktivitas logout
if (isset($_SESSION['user_id'])) {
    $log_query = "INSERT INTO log_aktivitas (id_user, aksi) VALUES ('{$_SESSION['user_id']}', 'Logout')";
    mysqli_query($conn, $log_query);
}

// Hapus semua session
session_destroy();

// Redirect ke halaman utama
header("Location: index.php");
exit();
?>