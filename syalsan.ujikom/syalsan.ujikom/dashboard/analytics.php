<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Statistik per bulan (6 bulan terakhir)
$monthly_stats = [];
for($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $month_name = date('M Y', strtotime("-$i months"));
    
    $articles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel WHERE DATE_FORMAT(created_at, '%Y-%m') = '$month'"))['total'];
    $users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM user WHERE DATE_FORMAT(created_at, '%Y-%m') = '$month'"))['total'];
    $comments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM komentar WHERE DATE_FORMAT(created_at, '%Y-%m') = '$month'"))['total'];
    
    $monthly_stats[] = [
        'month' => $month_name,
        'articles' => $articles,
        'users' => $users,
        'comments' => $comments
    ];
}

// Top kategori
$top_categories = mysqli_query($conn, "SELECT k.nama_kategori, COUNT(a.id_artikel) as total,
                                      AVG((SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel)) as avg_likes
                                      FROM kategori k 
                                      LEFT JOIN artikel a ON k.id_kategori = a.id_kategori 
                                      WHERE a.status = 'published'
                                      GROUP BY k.id_kategori 
                                      ORDER BY total DESC");

// Engagement rate per user role
$engagement_by_role = mysqli_query($conn, "SELECT u.role, 
                                          COUNT(DISTINCT a.id_artikel) as articles,
                                          COUNT(DISTINCT k.id_komentar) as comments,
                                          COUNT(DISTINCT l.id_like) as likes
                                          FROM user u 
                                          LEFT JOIN artikel a ON u.id_user = a.id_user
                                          LEFT JOIN komentar k ON u.id_user = k.id_user
                                          LEFT JOIN likes l ON u.id_user = l.id_user
                                          GROUP BY u.role");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Analytics - Admin</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://fonts.googleapis.com/css?family=Lato:300,400,700' rel='stylesheet'>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <link rel="stylesheet" href="../assets/css/siswa-only.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="admin-dashboard">
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <h4>Panel Admin</h4>
        </div>
        <nav class="admin-nav">
            <ul>
                <li><a href="admin.php">Dashboard</a></li>
                <li><a href="manage_users.php">Kelola User</a></li>
                <li><a href="manage_categories.php">Kelola Kategori</a></li>
                <li><a href="manage_articles.php">Kelola Artikel</a></li>
                <li><a href="reports.php">Laporan</a></li>
                <li><a href="analytics.php" class="active">Analytics</a></li>
                <li><a href="../index.php">Lihat Website</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
    
    <div class="admin-main">
        <div class="admin-header">
            <h2>Analytics Dashboard</h2>
        </div>
        <div class="admin-content">
                
            <!-- Trend 6 Bulan -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Trend 6 Bulan Terakhir</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="trendChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
                
            <div class="row">
                <!-- Kategori Populer -->
                <div class="col-md-6">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Performa Kategori</h5>
                        </div>
                        <div class="card-body">
                            <table class="admin-table table">
                                <thead>
                                    <tr>
                                        <th>Kategori</th>
                                        <th>Artikel</th>
                                        <th>Avg Likes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($cat = mysqli_fetch_assoc($top_categories)): ?>
                                    <tr>
                                        <td><?= $cat['nama_kategori'] ?></td>
                                        <td><?= $cat['total'] ?></td>
                                        <td><?= number_format($cat['avg_likes'], 1) ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Engagement by Role -->
                <div class="col-md-6">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Engagement per Role</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="engagementChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    // Trend Chart
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    const trendChart = new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: [
                <?php foreach($monthly_stats as $stat): ?>
                '<?= $stat['month'] ?>',
                <?php endforeach; ?>
            ],
            datasets: [{
                label: 'Artikel',
                data: [
                    <?php foreach($monthly_stats as $stat): ?>
                    <?= $stat['articles'] ?>,
                    <?php endforeach; ?>
                ],
                borderColor: '#36A2EB',
                fill: false
            }, {
                label: 'User Baru',
                data: [
                    <?php foreach($monthly_stats as $stat): ?>
                    <?= $stat['users'] ?>,
                    <?php endforeach; ?>
                ],
                borderColor: '#FF6384',
                fill: false
            }, {
                label: 'Komentar',
                data: [
                    <?php foreach($monthly_stats as $stat): ?>
                    <?= $stat['comments'] ?>,
                    <?php endforeach; ?>
                ],
                borderColor: '#FFCE56',
                fill: false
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
    
    // Engagement Chart
    const engCtx = document.getElementById('engagementChart').getContext('2d');
    const engagementChart = new Chart(engCtx, {
        type: 'bar',
        data: {
            labels: [
                <?php 
                mysqli_data_seek($engagement_by_role, 0);
                while($role = mysqli_fetch_assoc($engagement_by_role)): 
                ?>
                '<?= ucfirst($role['role']) ?>',
                <?php endwhile; ?>
            ],
            datasets: [{
                label: 'Artikel',
                data: [
                    <?php 
                    mysqli_data_seek($engagement_by_role, 0);
                    while($role = mysqli_fetch_assoc($engagement_by_role)): 
                    ?>
                    <?= $role['articles'] ?>,
                    <?php endwhile; ?>
                ],
                backgroundColor: '#36A2EB'
            }, {
                label: 'Komentar',
                data: [
                    <?php 
                    mysqli_data_seek($engagement_by_role, 0);
                    while($role = mysqli_fetch_assoc($engagement_by_role)): 
                    ?>
                    <?= $role['comments'] ?>,
                    <?php endwhile; ?>
                ],
                backgroundColor: '#FF6384'
            }, {
                label: 'Likes',
                data: [
                    <?php 
                    mysqli_data_seek($engagement_by_role, 0);
                    while($role = mysqli_fetch_assoc($engagement_by_role)): 
                    ?>
                    <?= $role['likes'] ?>,
                    <?php endwhile; ?>
                ],
                backgroundColor: '#FFCE56'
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