<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT a.*, u.nama, k.nama_kategori FROM artikel a 
          JOIN user u ON a.id_user = u.id_user 
          JOIN kategori k ON a.id_kategori = k.id_kategori 
          WHERE a.id_artikel = $id";
$result = mysqli_query($conn, $query);
$article = mysqli_fetch_assoc($result);

if (!$article) {
    header("Location: " . $_SESSION['role'] . ".php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lihat Artikel - <?= ucfirst($_SESSION['role']) ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://fonts.googleapis.com/css?family=Lato:300,400,700' rel='stylesheet'>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
</head>
<body>
    <aside class="admin-sidebar" style="<?= $_SESSION['role'] == 'siswa' ? 'background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);' : ($_SESSION['role'] == 'guru' ? 'background: linear-gradient(135deg, #28a745 0%, #20c997 100%);' : 'background: linear-gradient(135deg, #343a40 0%, #495057 100%);') ?>">
        <div class="admin-logo">
            <h4>Panel <?= ucfirst($_SESSION['role']) ?></h4>
        </div>
        <nav class="admin-nav">
            <ul>
                <li><a href="<?= $_SESSION['role'] ?>.php">Dashboard</a></li>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                <li><a href="manage_users.php">Kelola User</a></li>
                <li><a href="manage_categories.php">Kelola Kategori</a></li>
                <li><a href="manage_articles.php" class="active">Kelola Artikel</a></li>
                <li><a href="reports.php">Laporan</a></li>
                <li><a href="analytics.php">Analytics</a></li>
                <?php else: ?>
                <li><a href="create_article.php">Tulis Artikel</a></li>
                <?php endif; ?>
                <li><a href="../index.php">Lihat Website</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
    
    <div class="admin-main">
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Detail Artikel</h2>
                <a href="<?= $_SESSION['role'] == 'admin' ? 'manage_articles.php' : $_SESSION['role'] . '.php' ?>" class="btn-admin btn-secondary">← Kembali</a>
            </div>
        </div>
        <div class="admin-content">
                
            <div class="content-card">
                <div class="card-body">
                    <h3 style="color: #333; margin-bottom: 20px;"><?= $article['judul'] ?></h3>
                    <div class="mb-3">
                        <span class="badge-admin badge-info"><?= $article['nama_kategori'] ?></span>
                        <span class="badge-admin badge-<?= $article['status'] == 'published' ? 'success' : ($article['status'] == 'draft' ? 'warning' : 'danger') ?>">
                            <?= ucfirst($article['status']) ?>
                        </span>
                    </div>
                    <p><strong>👤 Penulis:</strong> <?= $article['nama'] ?></p>
                    <p><strong>📅 Tanggal:</strong> <?= date('d F Y', strtotime($article['tanggal'])) ?></p>
                    
                    <?php if ($article['foto']): ?>
                        <div class="mb-3">
                            <img src="../uploads/<?= $article['foto'] ?>" class="img-fluid" style="max-width: 500px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                        </div>
                    <?php endif; ?>
                    
                    <div class="article-content" style="line-height: 1.8; color: #555; font-size: 16px;">
                        <?= nl2br($article['isi']) ?>
                    </div>
                    

                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/admin-script.js"></script>
</body>
</html>