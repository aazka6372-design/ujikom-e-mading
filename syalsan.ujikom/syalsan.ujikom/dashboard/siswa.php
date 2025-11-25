<?php
session_start();
include '../config.php';

// Cek login dan role
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../login.php");
    exit();
}

// Ambil artikel siswa
$user_id = $_SESSION['user_id'];
$articles_query = "SELECT a.*, k.nama_kategori FROM artikel a 
                   JOIN kategori k ON a.id_kategori = k.id_kategori 
                   WHERE a.id_user = $user_id ORDER BY a.created_at DESC";
$articles_result = mysqli_query($conn, $articles_query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa - E-Mading</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://fonts.googleapis.com/css?family=Lato:300,400,700' rel='stylesheet'>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <link rel="stylesheet" href="../assets/css/siswa-only.css">
</head>
<body class="siswa-dashboard">
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <h4>Panel Siswa</h4>
        </div>
        <nav class="admin-nav">
            <ul>
                <li><a href="siswa.php" class="active">Dashboard</a></li>
                <li><a href="create_article.php">Tulis Artikel</a></li>
                <li><a href="profil_siswa.php">Profil Saya</a></li>
                <li><a href="user_statistics.php">Statistik Saya</a></li>
                <li><a href="../index.php">Lihat Website</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
    
    <div class="admin-main">
        <div class="admin-header">
            <h2>Dashboard Siswa</h2>
            <p class="welcome-text">Selamat datang, <?= $_SESSION['nama'] ?>!</p>
        </div>
        <div class="admin-content">
            
            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-admin alert-success">
                <?= $_SESSION['success'] ?>
            </div>
            <?php unset($_SESSION['success']); endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert-admin alert-danger">
                <?= $_SESSION['error'] ?>
            </div>
            <?php unset($_SESSION['error']); endif; ?>
                
            <div class="content-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Artikel Saya</h5>
                    <a href="create_article.php" class="btn-admin btn-primary">Tulis Artikel Baru</a>
                </div>
                <div class="card-body">
                    <table class="admin-table table">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($article = mysqli_fetch_assoc($articles_result)): ?>
                            <tr>
                                <td><?= $article['judul'] ?></td>
                                <td><?= $article['nama_kategori'] ?></td>
                                <td>
                                    <span class="badge-admin badge-<?= $article['status'] == 'published' ? 'success' : ($article['status'] == 'draft' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($article['status']) ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($article['created_at'])) ?></td>
                                <td>
                                    <?php if($article['status'] == 'draft'): ?>
                                    <a href="edit_article.php?id=<?= $article['id_artikel'] ?>" class="btn-admin btn-warning btn-sm">Edit</a>
                                    <?php endif; ?>
                                    <a href="view_article.php?id=<?= $article['id_artikel'] ?>" class="btn-admin btn-info btn-sm">Lihat</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/admin-script.js"></script>
</body>
</html>