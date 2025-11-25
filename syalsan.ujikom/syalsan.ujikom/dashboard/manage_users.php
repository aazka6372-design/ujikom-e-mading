<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle delete user
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Prevent deleting current admin
    if ($id == $_SESSION['user_id']) {
        $_SESSION['error'] = "Tidak bisa menghapus akun sendiri!";
        header("Location: manage_users.php");
        exit();
    }
    
    // Delete user's articles first
    mysqli_query($conn, "DELETE FROM artikel WHERE id_user = $id");
    
    // Delete user
    $result = mysqli_query($conn, "DELETE FROM user WHERE id_user = $id");
    
    if ($result && mysqli_affected_rows($conn) > 0) {
        $_SESSION['success'] = "User berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus user atau user tidak ditemukan!";
    }
    
    header("Location: manage_users.php");
    exit();
}

$users = mysqli_query($conn, "SELECT * FROM user ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola User - Admin</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://fonts.googleapis.com/css?family=Lato:300,400,700' rel='stylesheet'>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <link rel="stylesheet" href="../assets/css/siswa-only.css">
</head>
<body class="admin-dashboard">
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <h4>Panel Admin</h4>
        </div>
        <nav class="admin-nav">
            <ul>
                <li><a href="admin.php">Dashboard</a></li>
                <li><a href="manage_users.php" class="active">Kelola User</a></li>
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
            <h2>Kelola User</h2>
        </div>
        <div class="admin-content">
            
            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-admin alert-success">
                <?= $_SESSION['success'] ?>
            </div>
            <?php unset($_SESSION['success']); endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert-admin alert-danger">
                <?= $_SESSION['error'] ?>
            </div>
            <?php unset($_SESSION['error']); endif; ?>
                
            <div class="content-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Daftar User</h5>
                    <a href="add_user.php" class="btn-admin btn-primary">Tambah User</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="admin-table table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($user = mysqli_fetch_assoc($users)): ?>
                                <tr>
                                    <td><?= $user['id_user'] ?></td>
                                    <td><?= htmlspecialchars($user['nama']) ?></td>
                                    <td><?= htmlspecialchars($user['username']) ?></td>
                                    <td><span class="badge-admin badge-info"><?= ucfirst($user['role']) ?></span></td>
                                    <td><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                                    <td class="action-buttons">
                                        <a href="edit_user.php?id=<?= $user['id_user'] ?>" class="btn-admin btn-warning btn-sm">Edit</a>
                                        <?php if($user['id_user'] != $_SESSION['user_id']): ?>
                                        <a href="javascript:void(0)" class="btn-admin btn-danger btn-sm" onclick="deleteUser(<?= $user['id_user'] ?>)">Hapus</a>
                                        <?php endif; ?>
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
    <script>
    function deleteUser(userId) {
        if (confirm('Yakin hapus user ini? Semua artikel user juga akan dihapus!')) {
            window.location.href = '?delete=' + userId;
        }
    }
    </script>
</body>
</html>