<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get all PDF files from reports directory
$reports_dir = '../reports/';
$pdf_files = [];

if (is_dir($reports_dir)) {
    $files = scandir($reports_dir);
    foreach ($files as $file) {
        if (pathinfo($file, PATHINFO_EXTENSION) === 'pdf') {
            $pdf_files[] = [
                'filename' => $file,
                'size' => filesize($reports_dir . $file),
                'date' => filemtime($reports_dir . $file)
            ];
        }
    }
    
    // Sort by date (newest first)
    usort($pdf_files, function($a, $b) {
        return $b['date'] - $a['date'];
    });
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan PDF - Admin</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://fonts.googleapis.com/css?family=Lato:300,400,700' rel='stylesheet'>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
</head>
<body>
    <aside class="admin-sidebar" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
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
                    <h2>Laporan PDF</h2>
                    <p class="welcome-text">Daftar laporan PDF yang telah dibuat</p>
                </div>
                <div>
                    <button onclick="generateAllReports()" class="btn-admin btn-primary btn-sm">Generate Semua Laporan</button>
                </div>
            </div>
        </div>
        <div class="admin-content">
            
            <div class="content-card">
                <div class="card-header">
                    <h5>Daftar Laporan PDF</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($pdf_files)): ?>
                        <div class="text-center">
                            <p class="text-muted">Belum ada laporan PDF yang dibuat.</p>
                            <button onclick="generateAllReports()" class="btn-admin btn-primary">Generate Laporan Pertama</button>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="admin-table table">
                                <thead>
                                    <tr>
                                        <th>Nama File</th>
                                        <th>Jenis Laporan</th>
                                        <th>Ukuran</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($pdf_files as $file): ?>
                                    <tr>
                                        <td><?= $file['filename'] ?></td>
                                        <td>
                                            <?php 
                                            if (strpos($file['filename'], 'users') !== false) {
                                                echo '<span class="badge-admin badge-info">Users</span>';
                                            } elseif (strpos($file['filename'], 'articles') !== false) {
                                                echo '<span class="badge-admin badge-success">Artikel</span>';
                                            } elseif (strpos($file['filename'], 'activities') !== false) {
                                                echo '<span class="badge-admin badge-warning">Aktivitas</span>';
                                            } else {
                                                echo '<span class="badge-admin badge-secondary">Lainnya</span>';
                                            }
                                            ?>
                                        </td>
                                        <td><?= number_format($file['size'] / 1024, 2) ?> KB</td>
                                        <td><?= date('d/m/Y H:i:s', $file['date']) ?></td>
                                        <td class="action-buttons">
                                            <a href="../reports/<?= $file['filename'] ?>" target="_blank" class="btn-admin btn-info btn-sm">Lihat</a>
                                            <a href="../reports/<?= $file['filename'] ?>" download class="btn-admin btn-success btn-sm">Download</a>
                                            <button onclick="deleteReport('<?= $file['filename'] ?>')" class="btn-admin btn-danger btn-sm">Hapus</button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    function generateAllReports() {
        if (confirm('Generate semua laporan PDF? Ini akan membuat laporan terbaru untuk Users, Artikel, dan Aktivitas.')) {
            window.location.href = 'generate_all_reports.php';
        }
    }
    
    function deleteReport(filename) {
        if (confirm('Hapus laporan ' + filename + '?')) {
            window.location.href = 'delete_report.php?file=' + encodeURIComponent(filename);
        }
    }
    </script>
</body>
</html>