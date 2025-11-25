<?php
session_start();
include '../config.php';

// Cek login dan role
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Ambil statistik
$stats_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM user"))['total'];
$stats_articles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel"))['total'];
$stats_categories = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kategori"))['total'];
$stats_published = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel WHERE status = 'published'"))['total'];
$stats_draft = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel WHERE status = 'draft'"))['total'];

// Aktivitas terbaru
$recent_activities = mysqli_query($conn, "SELECT l.*, u.nama FROM log_aktivitas l JOIN user u ON l.id_user = u.id_user ORDER BY l.waktu DESC LIMIT 10");

// Artikel terbaru
$recent_articles = mysqli_query($conn, "SELECT a.judul, a.status, u.nama, a.created_at FROM artikel a JOIN user u ON a.id_user = u.id_user ORDER BY a.created_at DESC LIMIT 5");

// Komentar terbaru
$recent_comments = mysqli_query($conn, "SELECT k.isi_komentar, u.nama, a.judul, k.created_at FROM komentar k JOIN user u ON k.id_user = u.id_user JOIN artikel a ON k.id_artikel = a.id_artikel ORDER BY k.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - E-Mading</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://fonts.googleapis.com/css?family=Lato:300,400,700' rel='stylesheet'>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <link rel="stylesheet" href="../assets/css/animations.css">
    <link rel="stylesheet" href="../assets/css/siswa-only.css">
</head>
<body class="admin-dashboard">
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <h4>Panel Admin</h4>
        </div>
        <nav class="admin-nav">
            <ul>
                <li><a href="admin.php" class="active">Dashboard</a></li>
                <li><a href="manage_users.php">Kelola User</a></li>
                <li><a href="manage_categories.php">Kelola Kategori</a></li>
                <li><a href="manage_articles.php">Kelola Artikel</a></li>
                <li><a href="reports.php">Laporan</a></li>
                <li><a href="analytics.php">Analytics</a></li>
                <li><a href="../index.php">Lihat Website</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
    
    <div class="admin-main">
        <div class="admin-header animate-fadeIn">
            <h2>Dashboard Admin</h2>
            <p class="welcome-text animate-fadeInUp animate-delay-1">Selamat datang, <?= $_SESSION['nama'] ?>!</p>
        </div>
        <div class="admin-content">
                
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-card primary">
                        <h5>Total User</h5>
                        <h2><?= $stats_users ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card success">
                        <h5>Artikel Published</h5>
                        <h2><?= $stats_published ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card warning">
                        <h5>Artikel Draft</h5>
                        <h2><?= $stats_draft ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card info">
                        <h5>Total Kategori</h5>
                        <h2><?= $stats_categories ?></h2>
                    </div>
                </div>
            </div>
                
            <div class="row">
                <div class="col-md-6">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Artikel Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="admin-table table">
                                    <thead>
                                        <tr>
                                            <th>Judul</th>
                                            <th>Penulis</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($article = mysqli_fetch_assoc($recent_articles)): ?>
                                        <tr>
                                            <td style="max-width: 200px; word-wrap: break-word; white-space: normal;"><?= substr($article['judul'], 0, 30) ?>...</td>
                                            <td><?= $article['nama'] ?></td>
                                            <td><span class="badge-admin badge-<?= $article['status'] == 'published' ? 'success' : 'warning' ?>"><?= strtoupper($article['status']) ?></span></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Komentar Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <div class="activity-list">
                                <?php while($comment = mysqli_fetch_assoc($recent_comments)): ?>
                                <div class="activity-item">
                                    <div class="activity-content">
                                        <div class="activity-title"><?= $comment['nama'] ?> berkomentar di "<?= substr($comment['judul'], 0, 30) ?>..."</div>
                                        <div class="text-muted" style="font-size: 13px; margin: 5px 0;"><?= substr($comment['isi_komentar'], 0, 50) ?>...</div>
                                        <div class="activity-time"><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/admin-script.js"></script>
    <script src="../assets/js/animations.js"></script>
</body>
</html>