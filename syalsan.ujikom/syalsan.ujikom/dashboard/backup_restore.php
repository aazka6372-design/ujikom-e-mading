<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = '';

// Handle backup
if (isset($_POST['backup'])) {
    $backup_file = '../backups/backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    // Create backups directory if not exists
    if (!file_exists('../backups')) {
        mkdir('../backups', 0777, true);
    }
    
    $command = "mysqldump --host=localhost --user=root --password= e_mading > $backup_file";
    exec($command, $output, $return_var);
    
    if ($return_var == 0) {
        $message = "Backup berhasil dibuat: " . basename($backup_file);
    } else {
        $message = "Backup gagal dibuat!";
    }
}

// Get existing backups
$backups = [];
if (file_exists('../backups')) {
    $files = scandir('../backups');
    foreach($files as $file) {
        if (pathinfo($file, PATHINFO_EXTENSION) == 'sql') {
            $backups[] = [
                'name' => $file,
                'size' => filesize('../backups/' . $file),
                'date' => date('d/m/Y H:i:s', filemtime('../backups/' . $file))
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Backup & Restore - Admin</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 text-white p-3" style="min-height: 100vh; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                <h4>Panel Admin</h4>
                <hr>
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="admin.php" class="nav-link text-white">Dashboard</a></li>
                    <li class="nav-item"><a href="manage_users.php" class="nav-link text-white">Kelola User</a></li>
                    <li class="nav-item"><a href="manage_categories.php" class="nav-link text-white">Kelola Kategori</a></li>
                    <li class="nav-item"><a href="manage_articles.php" class="nav-link text-white">Kelola Artikel</a></li>
                    <li class="nav-item"><a href="reports.php" class="nav-link text-white">Laporan</a></li>
                    <li class="nav-item"><a href="analytics.php" class="nav-link text-white">Analytics</a></li>
                    <li class="nav-item"><a href="backup_restore.php" class="nav-link text-white active">Backup</a></li>
                    <li class="nav-item"><a href="../logout.php" class="nav-link text-white">Logout</a></li>
                </ul>
            </div>
            <div class="col-md-10 p-4">
                <h2>Backup & Restore Database</h2>
                
                <?php if ($message): ?>
                    <div class="alert alert-info"><?= $message ?></div>
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Buat Backup Baru</h5>
                            </div>
                            <div class="card-body">
                                <p>Backup akan menyimpan semua data database saat ini.</p>
                                <form method="POST">
                                    <button type="submit" name="backup" class="btn btn-primary" onclick="return confirm('Yakin ingin membuat backup?')">
                                        Buat Backup Sekarang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Backup Tersedia</h5>
                            </div>
                            <div class="card-body">
                                <?php if (count($backups) > 0): ?>
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>File</th>
                                                <th>Ukuran</th>
                                                <th>Tanggal</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($backups as $backup): ?>
                                            <tr>
                                                <td><?= $backup['name'] ?></td>
                                                <td><?= number_format($backup['size']/1024, 2) ?> KB</td>
                                                <td><?= $backup['date'] ?></td>
                                                <td>
                                                    <a href="../backups/<?= $backup['name'] ?>" class="btn btn-sm btn-success" download>Download</a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php else: ?>
                                    <p class="text-muted">Belum ada backup tersedia.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Informasi Sistem</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>Database:</strong><br>
                                        <?= mysqli_get_server_info($conn) ?>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>PHP Version:</strong><br>
                                        <?= phpversion() ?>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Server:</strong><br>
                                        <?= $_SERVER['SERVER_SOFTWARE'] ?>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Disk Space:</strong><br>
                                        <?= number_format(disk_free_space('.') / 1024 / 1024 / 1024, 2) ?> GB Free
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>