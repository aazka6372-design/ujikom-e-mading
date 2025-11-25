<?php
session_start();
include 'config.php';

$keyword = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

$articles = [];
if ($keyword) {
    $query = "SELECT a.*, k.nama_kategori, u.nama FROM artikel a 
              JOIN kategori k ON a.id_kategori = k.id_kategori 
              JOIN user u ON a.id_user = u.id_user 
              WHERE a.status = 'published' 
              AND (a.judul LIKE '%$keyword%' OR a.isi LIKE '%$keyword%' OR k.nama_kategori LIKE '%$keyword%')
              ORDER BY a.created_at DESC";
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)) {
        $articles[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pencarian: <?= $keyword ?> - E-Mading SMK</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'partials/header.php'; ?>
    
    <main>
        <div class="container mt-5 pt-5">
            <h2>Hasil Pencarian: "<?= $keyword ?>"</h2>
            <p>Ditemukan <?= count($articles) ?> artikel</p>
            
            <div class="row">
                <?php if (count($articles) > 0): ?>
                    <?php foreach($articles as $article): ?>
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
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info">
                            Tidak ada artikel yang ditemukan dengan kata kunci "<?= $keyword ?>"
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <?php include 'partials/footer.php'; ?>
    
    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
</body>
</html>