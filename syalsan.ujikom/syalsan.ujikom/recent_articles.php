<?php 
session_start(); 
include 'config.php';

// Ambil artikel terbaru
$articles = mysqli_query($conn, "SELECT a.*, k.nama_kategori FROM artikel a 
                                 JOIN kategori k ON a.id_kategori = k.id_kategori 
                                 WHERE a.status = 'published' 
                                 ORDER BY a.created_at DESC LIMIT 5");
?>
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Recent Articles - syalsan.ujikom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .recent-articles-list {
            max-width: 400px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .single-recent-cap {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 15px;
        }
        .recent-img {
            width: 130px;
            height: 130px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
        }
        .recent-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .recent-cap {
            margin-left: 15px;
            flex: 1;
        }
        .recent-cap span {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .concert { background: #ffe5e5; color: #ff4444; }
        .sea-beach { background: #e5f5ff; color: #0088cc; }
        .bike-show { background: #f0ffe5; color: #88cc00; }
        .see-beach { background: #fff5e5; color: #ff9900; }
        .skeping { background: #f0f0f0; color: #666; }
        .recent-cap h4 {
            font-size: 16px;
            line-height: 1.4;
            margin: 0;
            font-weight: 600;
            color: #333;
        }
        .recent-cap h4 a {
            color: #333;
            text-decoration: none;
        }
        .recent-cap h4 a:hover {
            color: #ff4444;
        }
    </style>
</head>
<body>
    <div class="recent-articles-list">
        <?php 
        $colors = ['concert', 'sea-beach', 'bike-show', 'see-beach', 'skeping'];
        $i = 0;
        while($article = mysqli_fetch_assoc($articles)): 
        ?>
        <div class="single-recent-cap">
            <div class="recent-img">
                <img src="<?= $article['foto'] ? 'uploads/'.$article['foto'] : 'assets/img/blog/default.jpg' ?>" alt="">
            </div>
            <div class="recent-cap">
                <span class="<?= $colors[$i % 5] ?>"><?= strtoupper($article['nama_kategori']) ?></span>
                <h4><a href="article.php?id=<?= $article['id_artikel'] ?>">Welcome To The Best Model Winner Contest</a></h4>
            </div>
        </div>
        <?php 
        $i++;
        endwhile; 
        ?>
    </div>
</body>
</html>
