<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['add_article'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $id_kategori = intval($_POST['id_kategori']);
    $status = $_POST['status'];
    $tanggal = date('Y-m-d');
    $id_user = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;
    
    // Handle file upload
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        
        if (in_array($file_extension, $allowed_extensions)) {
            $foto = time() . '_' . uniqid() . '.' . $file_extension;
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto)) {
                $foto = null;
            }
        }
    }
    
    $query = "INSERT INTO artikel (judul, isi, tanggal, id_user, id_kategori, foto, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sssiiss", $judul, $isi, $tanggal, $id_user, $id_kategori, $foto, $status);
    
    if (mysqli_stmt_execute($stmt)) {
        // Auto-generate PDF report
        include 'pdf_generator.php';
        $pdf_filename = generatePDFReport('articles', $conn);
        
        $_SESSION['success'] = "Artikel berhasil ditambahkan! Laporan PDF telah dibuat: " . $pdf_filename;
    } else {
        $_SESSION['error'] = "Gagal menambahkan artikel: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}

header("Location: manage_articles.php");
exit();
?>