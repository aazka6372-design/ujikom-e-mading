<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['file'])) {
    $filename = $_GET['file'];
    $filepath = '../reports/' . $filename;
    
    // Security check - only allow PDF files and prevent directory traversal
    if (pathinfo($filename, PATHINFO_EXTENSION) === 'pdf' && 
        strpos($filename, '..') === false && 
        file_exists($filepath)) {
        
        if (unlink($filepath)) {
            $_SESSION['success'] = "Laporan $filename berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Gagal menghapus laporan $filename.";
        }
    } else {
        $_SESSION['error'] = "File tidak valid atau tidak ditemukan.";
    }
}

header("Location: view_reports.php");
exit();
?>