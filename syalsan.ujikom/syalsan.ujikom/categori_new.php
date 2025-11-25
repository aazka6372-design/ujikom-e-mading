<?php
session_start();
include 'config.php';

// Ambil kategori yang dipilih
$kategori_id = isset($_GET['kategori']) ? $_GET['kategori'] : '';

// Query artikel berdasarkan kategori
$where_clause = "WHERE a.status = 'published'";
if ($kategori_id) {
    $where_clause .= " AND a.id_kategori = $kategori_id";
}

$articles = mysqli_query($conn, "SELECT a.*, k.nama_kategori, u.nama FROM artikel a 
                                 JOIN kategori k ON a.id_kategori = k.id_kategori 
                                 JOIN user u ON a.id_user = u.id_user 
                                 $where_clause 
                                 ORDER BY a.created_at DESC");

// Ambil semua kategori untuk filter
$categories = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Artikel - E-Mading SMK</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/header-fix.css">
    <link rel="stylesheet" href="assets/css/category-colors.css">
</head>
<body>
    <?php include 'partials/header.php'; ?>
    
    <main>
        <div class="container mt-5 pt-5">
            <div class="row">
                <div class="col-lg-3">
                    <div class="sidebar">
                        <h5>Kategori</h5>
                        <ul class="list-unstyled">
                            <li><a href="categori_new.php" class="<?= !$kategori_id ? 'font-weight-bold' : '' ?>">Semua Artikel</a></li>
                            <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                                <li><a href="?kategori=<?= $cat['id_kategori'] ?>" class="<?= $kategori_id == $cat['id_kategori'] ? 'font-weight-bold' : '' ?>"><?= $cat['nama_kategori'] ?></a></li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-9">
                    <h2>Artikel Terbaru</h2>
                    <div class="row">
                        <?php while($article = mysqli_fetch_assoc($articles)): ?>
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <?php if($article['foto']): ?>
                                        <img src="uploads/<?= $article['foto'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <span class="badge badge-primary"><?= $article['nama_kategori'] ?></span>
                                        <h5 class="card-title mt-2"><?= $article['judul'] ?></h5>
                                        <p class="card-text"><?= substr($article['isi'], 0, 100) ?>...</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">Oleh: <?= $article['nama'] ?></small>
                                            <a href="article.php?id=<?= $article['id_artikel'] ?>" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'partials/footer.php'; ?>
    
    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
</body>
</html>