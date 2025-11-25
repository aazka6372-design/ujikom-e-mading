<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || ($_SESSION['role'] != 'guru' && $_SESSION['role'] != 'siswa')) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Statistik user
$total_articles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel WHERE id_user = $user_id"))['total'];
$published_articles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel WHERE id_user = $user_id AND status = 'published'"))['total'];
$total_likes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM likes l JOIN artikel a ON l.id_artikel = a.id_artikel WHERE a.id_user = $user_id"))['total'];
$total_comments_received = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM komentar k JOIN artikel a ON k.id_artikel = a.id_artikel WHERE a.id_user = $user_id"))['total'];
$total_comments_made = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM komentar WHERE id_user = $user_id"))['total'];

// Artikel populer user
$popular_articles = mysqli_query($conn, "SELECT a.judul, 
                                        (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as likes,
                                        (SELECT COUNT(*) FROM komentar k WHERE k.id_artikel = a.id_artikel) as comments
                                        FROM artikel a 
                                        WHERE a.id_user = $user_id AND a.status = 'published'
                                        ORDER BY likes DESC, comments DESC LIMIT 5");

// Aktivitas per bulan (6 bulan terakhir)
$monthly_activity = [];
for($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $month_name = date('M Y', strtotime("-$i months"));
    
    $articles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel WHERE id_user = $user_id AND DATE_FORMAT(created_at, '%Y-%m') = '$month'"))['total'];
    $comments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM komentar WHERE id_user = $user_id AND DATE_FORMAT(created_at, '%Y-%m') = '$month'"))['total'];
    
    $monthly_activity[] = [
        'month' => $month_name,
        'articles' => $articles,
        'comments' => $comments
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Statistik Saya - <?= ucfirst($_SESSION['role']) ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://fonts.googleapis.com/css?family=Lato:300,400,700' rel='stylesheet'>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <link rel="stylesheet" href="../assets/css/siswa-only.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="<?= $_SESSION['role'] ?>-dashboard">
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <h4>Panel <?= ucfirst($_SESSION['role']) ?></h4>
        </div>
        <nav class="admin-nav">
            <ul>
                <li><a href="<?= $_SESSION['role'] ?>.php">Dashboard</a></li>
                <li><a href="create_article.php">Tulis Artikel</a></li>
                <?php if($_SESSION['role'] == 'siswa'): ?>
                <li><a href="profil_siswa.php">Profil Saya</a></li>
                <?php endif; ?>
                <li><a href="user_statistics.php" class="active">Statistik Saya</a></li>
                <li><a href="../index.php">Lihat Website</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
    
    <div class="admin-main">
        <div class="admin-header">
            <h2>Statistik Aktivitas Saya</h2>
            <p class="welcome-text">Selamat datang, <?= $_SESSION['nama'] ?>!</p>
        </div>
        <div class="admin-content">
                
            <!-- Statistik Cards -->
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="stats-card primary text-center">
                        <h2><?= $total_articles ?></h2>
                        <h5>Total Artikel</h5>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stats-card success text-center">
                        <h2><?= $published_articles ?></h2>
                        <h5>Published</h5>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stats-card info text-center">
                        <h2><?= $total_likes ?></h2>
                        <h5>Total Likes</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card warning text-center">
                        <h2><?= $total_comments_received ?></h2>
                        <h5>Komentar Diterima</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: #fff;">
                        <div class="text-center">
                            <h2><?= $total_comments_made ?></h2>
                            <h5>Komentar Dibuat</h5>
                        </div>
                    </div>
                </div>
            </div>
                
            <div class="row">
                <!-- Chart Aktivitas -->
                <div class="col-md-8">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Aktivitas 6 Bulan Terakhir</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="activityChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Artikel Populer -->
                <div class="col-md-4">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Artikel Populer Saya</h5>
                        </div>
                        <div class="card-body">
                            <?php if (mysqli_num_rows($popular_articles) > 0): ?>
                                <table class="admin-table table">
                                    <thead>
                                        <tr>
                                            <th>Judul</th>
                                            <th>Likes</th>
                                            <th>Komentar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($article = mysqli_fetch_assoc($popular_articles)): ?>
                                        <tr>
                                            <td><?= substr($article['judul'], 0, 20) ?>...</td>
                                            <td><?= $article['likes'] ?></td>
                                            <td><?= $article['comments'] ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p class="text-muted">Belum ada artikel published.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    // Activity Chart
    const ctx = document.getElementById('activityChart').getContext('2d');
    const activityChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [
                <?php foreach($monthly_activity as $activity): ?>
                '<?= $activity['month'] ?>',
                <?php endforeach; ?>
            ],
            datasets: [{
                label: 'Artikel',
                data: [
                    <?php foreach($monthly_activity as $activity): ?>
                    <?= $activity['articles'] ?>,
                    <?php endforeach; ?>
                ],
                borderColor: '#36A2EB',
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                fill: true
            }, {
                label: 'Komentar',
                data: [
                    <?php foreach($monthly_activity as $activity): ?>
                    <?= $activity['comments'] ?>,
                    <?php endforeach; ?>
                ],
                borderColor: '#FF6384',
                backgroundColor: 'rgba(255, 99, 132, 0.1)',
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    </script>
    <script src="../assets/js/admin-script.js"></script>
</body>
</html>