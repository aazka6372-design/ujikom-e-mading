<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include 'pdf_generator.php';

$generated = autoGenerateReports($conn);

if (!empty($generated)) {
    $_SESSION['success'] = "Berhasil generate " . count($generated) . " laporan PDF: " . implode(', ', $generated);
} else {
    $_SESSION['error'] = "Gagal generate laporan PDF.";
}

header("Location: view_reports.php");
exit();
?>