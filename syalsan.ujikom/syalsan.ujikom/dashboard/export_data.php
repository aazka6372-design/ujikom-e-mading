<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$type = $_GET['type'];
$filename = '';
$data = [];

switch($type) {
    case 'users':
        $filename = 'users_' . date('Y-m-d') . '.csv';
        $query = "SELECT id_user, nama, username, role, created_at FROM user ORDER BY created_at DESC";
        $headers = ['ID', 'Nama', 'Username', 'Role', 'Tanggal Daftar'];
        break;
        
    case 'articles':
        $filename = 'articles_' . date('Y-m-d') . '.csv';
        $query = "SELECT a.id_artikel, a.judul, u.nama as penulis, k.nama_kategori, a.status, a.created_at 
                  FROM artikel a 
                  JOIN user u ON a.id_user = u.id_user 
                  JOIN kategori k ON a.id_kategori = k.id_kategori 
                  ORDER BY a.created_at DESC";
        $headers = ['ID', 'Judul', 'Penulis', 'Kategori', 'Status', 'Tanggal Dibuat'];
        break;
        
    case 'activities':
        $filename = 'activities_' . date('Y-m-d') . '.csv';
        $query = "SELECT l.id_log, u.nama, l.aksi, l.waktu 
                  FROM log_aktivitas l 
                  JOIN user u ON l.id_user = u.id_user 
                  ORDER BY l.waktu DESC";
        $headers = ['ID', 'User', 'Aktivitas', 'Waktu'];
        break;
        
    default:
        header("Location: reports.php");
        exit();
}

$result = mysqli_query($conn, $query);

// Set headers untuk download CSV
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

// Tulis header CSV
fputcsv($output, $headers);

// Tulis data
while($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, array_values($row));
}

fclose($output);
exit();
?>