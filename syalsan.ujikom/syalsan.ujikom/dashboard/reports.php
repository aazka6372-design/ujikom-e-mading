<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Statistik umum
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM user"))['total'];
$total_articles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel"))['total'];
$total_published = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel WHERE status = 'published'"))['total'];
$total_comments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM komentar"))['total'];
$total_likes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM likes"))['total'];

// Artikel per kategori
$articles_by_category = mysqli_query($conn, "SELECT k.nama_kategori, COUNT(a.id_artikel) as total 
                                           FROM kategori k 
                                           LEFT JOIN artikel a ON k.id_kategori = a.id_kategori 
                                           GROUP BY k.id_kategori");

// User paling aktif
$active_users = mysqli_query($conn, "SELECT u.nama, u.role, COUNT(a.id_artikel) as total_articles 
                                    FROM user u 
                                    LEFT JOIN artikel a ON u.id_user = a.id_user 
                                    GROUP BY u.id_user 
                                    ORDER BY total_articles DESC LIMIT 5");

// Artikel populer (berdasarkan likes dan komentar)
$popular_articles = mysqli_query($conn, "SELECT a.judul, u.nama as penulis, 
                                        (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as likes,
                                        (SELECT COUNT(*) FROM komentar k WHERE k.id_artikel = a.id_artikel) as comments
                                        FROM artikel a 
                                        JOIN user u ON a.id_user = u.id_user 
                                        WHERE a.status = 'published'
                                        ORDER BY likes DESC, comments DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan & Statistik - Admin</title>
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
                <li><a href="reports.php" class="active">Laporan</a></li>
                <li><a href="analytics.php">Analytics</a></li>
                <li><a href="../index.php">Lihat Website</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
    
    <div class="admin-main">
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2>Laporan & Statistik</h2>
                </div>
                <div>
                    <div class="btn-group">
                        <button type="button" class="btn-admin btn-success btn-sm dropdown-toggle" data-toggle="dropdown">Export Users</button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="export_data.php?type=users">CSV</a>
                            <a class="dropdown-item" href="export_pdf.php?type=users">PDF</a>
                        </div>
                    </div>
                    <div class="btn-group">
                        <button type="button" class="btn-admin btn-success btn-sm dropdown-toggle" data-toggle="dropdown">Export Artikel</button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="export_data.php?type=articles">CSV</a>
                            <a class="dropdown-item" href="export_pdf.php?type=articles">PDF</a>
                        </div>
                    </div>
                    <div class="btn-group">
                        <button type="button" class="btn-admin btn-success btn-sm dropdown-toggle" data-toggle="dropdown">Export Aktivitas</button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="export_data.php?type=activities">CSV</a>
                            <a class="dropdown-item" href="export_pdf.php?type=activities">PDF</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="admin-content">
                
            <!-- Statistik Umum -->
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="stats-card primary text-center">
                        <h2><?= $total_users ?></h2>
                        <h5>Total User</h5>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stats-card success text-center">
                        <h2><?= $total_articles ?></h2>
                        <h5>Total Artikel</h5>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stats-card info text-center">
                        <h2><?= $total_published ?></h2>
                        <h5>Published</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card warning text-center">
                        <h2><?= $total_comments ?></h2>
                        <h5>Total Komentar</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: #fff;">
                        <div class="text-center">
                            <h2><?= $total_likes ?></h2>
                            <h5>Total Likes</h5>
                        </div>
                    </div>
                </div>
            </div>
                
            <div class="row">
                <!-- Chart Artikel per Kategori -->
                <div class="col-md-6">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Artikel per Kategori</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- User Paling Aktif -->
                <div class="col-md-6">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>User Paling Aktif</h5>
                        </div>
                        <div class="card-body">
                            <table class="admin-table table">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Role</th>
                                        <th>Artikel</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($user = mysqli_fetch_assoc($active_users)): ?>
                                    <tr>
                                        <td><?= $user['nama'] ?></td>
                                        <td><span class="badge-admin badge-info"><?= ucfirst($user['role']) ?></span></td>
                                        <td><?= $user['total_articles'] ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
                
            <div class="row mt-4">
                <!-- Artikel Populer -->
                <div class="col-md-12">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Artikel Paling Populer</h5>
                        </div>
                        <div class="card-body">
                            <table class="admin-table table">
                                <thead>
                                    <tr>
                                        <th>Judul Artikel</th>
                                        <th>Penulis</th>
                                        <th>Likes</th>
                                        <th>Komentar</th>
                                        <th>Popularitas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($article = mysqli_fetch_assoc($popular_articles)): ?>
                                    <tr>
                                        <td><?= substr($article['judul'], 0, 50) ?>...</td>
                                        <td><?= $article['penulis'] ?></td>
                                        <td><?= $article['likes'] ?></td>
                                        <td><?= $article['comments'] ?></td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar" style="width: <?= min(100, ($article['likes'] + $article['comments']) * 10) ?>%; background: linear-gradient(135deg, #ff2424 0%, #e91e63 100%);"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    // Chart Artikel per Kategori
    const ctx = document.getElementById('categoryChart').getContext('2d');
    const categoryChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: [
                <?php 
                mysqli_data_seek($articles_by_category, 0);
                while($cat = mysqli_fetch_assoc($articles_by_category)): 
                ?>
                '<?= $cat['nama_kategori'] ?>',
                <?php endwhile; ?>
            ],
            datasets: [{
                data: [
                    <?php 
                    mysqli_data_seek($articles_by_category, 0);
                    while($cat = mysqli_fetch_assoc($articles_by_category)): 
                    ?>
                    <?= $cat['total'] ?>,
                    <?php endwhile; ?>
                ],
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    </script>
    <script>
    // Dropdown functionality
    document.addEventListener('DOMContentLoaded', function() {
        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
        
        dropdownToggles.forEach(function(toggle) {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const menu = this.nextElementSibling;
                
                // Close all other dropdowns
                document.querySelectorAll('.dropdown-menu').forEach(function(otherMenu) {
                    if (otherMenu !== menu) {
                        otherMenu.classList.remove('show');
                    }
                });
                
                // Toggle current dropdown
                menu.classList.toggle('show');
            });
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.btn-group')) {
                document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            }
        });
    });
    </script>
    <script src="../assets/js/admin-script.js"></script>
</body>
</html>