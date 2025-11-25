<?php
session_start();
include 'config.php';

$id = $_GET['id'];
$query = "SELECT a.*, u.nama, k.nama_kategori FROM artikel a 
          JOIN user u ON a.id_user = u.id_user 
          JOIN kategori k ON a.id_kategori = k.id_kategori 
          WHERE a.id_artikel = $id AND a.status = 'published'";
$result = mysqli_query($conn, $query);
$article = mysqli_fetch_assoc($result);

if (!$article) {
    header("Location: index.php");
    exit();
}

// Ambil artikel terkait
$related = mysqli_query($conn, "SELECT a.*, k.nama_kategori FROM artikel a 
                               JOIN kategori k ON a.id_kategori = k.id_kategori 
                               WHERE a.id_kategori = {$article['id_kategori']} 
                               AND a.id_artikel != $id 
                               AND a.status = 'published' 
                               LIMIT 3");

// Ambil komentar
$comments = mysqli_query($conn, "SELECT k.*, u.nama FROM komentar k 
                                JOIN user u ON k.id_user = u.id_user 
                                WHERE k.id_artikel = $id 
                                ORDER BY k.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $article['judul'] ?> - E-Mading SMK</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/global-elegant-theme.css">
    <link rel="stylesheet" href="assets/css/header-fix.css">
    <link rel="stylesheet" href="assets/css/trending-fix.css">
    <link rel="stylesheet" href="assets/css/category-colors.css">
    <style>
        body {
            background-color: #ffffff !important;
        }
        .single-article {
            background-color: #ffffff !important;
            color: #333333 !important;
            margin-bottom: 50px;
        }
        .sidebar {
            background-color: #ffffff !important;
            color: #333333 !important;
        }
        .sidebar .widget {
            background: #ffffff !important;
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 5px;
        }
        .sidebar .widget h5 {
            color: #333333 !important;
            margin-bottom: 20px;
        }
        .sidebar .related-article {
            background: #ffffff !important;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        .sidebar .related-article h6 a {
            color: #333333 !important;
        }
        .sidebar .related-article h6 a:hover {
            color: #fc3f00 !important;
        }
        .sidebar .related-article small {
            color: #666666 !important;
        }
        /* Footer styling untuk article page */
        footer {
            margin-top: 50px;
            clear: both;
        }
        .footer-area {
            background: #000000 !important;
            padding: 80px 0 40px !important;
        }
        .footer-bottom-area {
            background: #000000 !important;
        }
    </style>
</head>
<body style="background-color: #ffffff !important;">
    <?php include 'partials/header.php'; ?>
    
    <main>
        <div class="container mt-5 pt-5">
            <div class="row">
                <div class="col-lg-8">
                    <article class="single-article">
                        <div class="article-header mb-4">
                            <span class="badge badge-primary"><?= $article['nama_kategori'] ?></span>
                            <h1 class="mt-2"><?= $article['judul'] ?></h1>
                            <div class="article-meta text-muted">
                                <span>Oleh: <?= $article['nama'] ?></span> | 
                                <span><?= date('d F Y', strtotime($article['tanggal'])) ?></span>
                            </div>
                        </div>
                        
                        <?php if ($article['foto']): ?>
                            <div class="article-image mb-4">
                                <img src="uploads/<?= $article['foto'] ?>" class="img-fluid" alt="<?= $article['judul'] ?>">
                            </div>
                        <?php endif; ?>
                        
                        <div class="article-content">
                            <?= nl2br($article['isi']) ?>
                        </div>
                        
                        <div class="article-footer mt-4 pt-4 border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <?php 
                                    $likes_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM likes WHERE id_artikel = {$article['id_artikel']}"))['total'];
                                    $user_liked = false;
                                    if (isset($_SESSION['logged_in'])) {
                                        $user_like_check = mysqli_query($conn, "SELECT * FROM likes WHERE id_artikel = {$article['id_artikel']} AND id_user = {$_SESSION['user_id']}");
                                        $user_liked = mysqli_num_rows($user_like_check) > 0;
                                    }
                                    ?>
                                    <?php if (isset($_SESSION['logged_in'])): ?>
                                        <button class="btn <?= $user_liked ? 'btn-primary' : 'btn-outline-primary' ?> btn-sm" onclick="toggleLike(<?= $article['id_artikel'] ?>)" id="likeBtn">
                                            <i class="fas fa-heart"></i> <span id="likeText"><?= $user_liked ? 'Disukai' : 'Suka' ?></span> (<span id="likeCount"><?= $likes_count ?></span>)
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted"><i class="fas fa-heart"></i> <?= $likes_count ?> suka</span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <a href="index.php" class="btn btn-secondary">Kembali ke Beranda</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Komentar Section -->
                        <div class="comments-section mt-5" id="comments">
                            <h4>Komentar (<?= mysqli_num_rows($comments) ?>)</h4>
                            
                            <?php if (isset($_SESSION['logged_in'])): ?>
                                <form action="add_comment.php" method="POST" class="mb-4">
                                    <input type="hidden" name="article_id" value="<?= $article['id_artikel'] ?>">
                                    <div class="form-group">
                                        <textarea name="comment" class="form-control" rows="3" placeholder="Tulis komentar..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Kirim Komentar</button>
                                </form>
                            <?php else: ?>
                                <p class="text-muted">Silakan <a href="login.php">login</a> untuk memberikan komentar.</p>
                            <?php endif; ?>
                            
                            <div class="comments-list">
                                <?php while($comment = mysqli_fetch_assoc($comments)): ?>
                                    <div class="comment-item border-bottom py-3">
                                        <div class="d-flex justify-content-between">
                                            <strong><?= $comment['nama'] ?></strong>
                                            <small class="text-muted"><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></small>
                                        </div>
                                        <p class="mt-2 mb-0"><?= nl2br($comment['isi_komentar']) ?></p>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </article>
                </div>
                
                <div class="col-lg-4">
                    <div class="sidebar">
                        <div class="widget">
                            <h5>Artikel Terkait</h5>
                            <?php while($rel = mysqli_fetch_assoc($related)): ?>
                                <div class="related-article mb-3">
                                    <h6><a href="article.php?id=<?= $rel['id_artikel'] ?>"><?= $rel['judul'] ?></a></h6>
                                    <small class="text-muted"><?= $rel['nama_kategori'] ?></small>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'partials/footer.php'; ?>
    
    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script>
    function toggleLike(articleId) {
        $.post('like_article.php', {article_id: articleId}, function(response) {
            const data = JSON.parse(response);
            if (data.status === 'success') {
                const btn = $('#likeBtn');
                const text = $('#likeText');
                const count = $('#likeCount');
                
                if (data.action === 'liked') {
                    btn.removeClass('btn-outline-primary').addClass('btn-primary');
                    text.text('Disukai');
                } else {
                    btn.removeClass('btn-primary').addClass('btn-outline-primary');
                    text.text('Suka');
                }
                count.text(data.total);
            }
        });
    }
    </script>
</body>
</html>