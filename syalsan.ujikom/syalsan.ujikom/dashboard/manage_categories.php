<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle add category
if (isset($_POST['add_category'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    if (mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')")) {
        $_SESSION['success'] = "Kategori berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan kategori!";
    }
    header("Location: manage_categories.php");
    exit();
}

// Handle delete category
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if (mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = $id")) {
        $_SESSION['success'] = "Kategori berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus kategori!";
    }
    header("Location: manage_categories.php");
    exit();
}

$categories = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Kategori - Admin</title>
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
                <li><a href="manage_users.php">Kelola User</a></li>
                <li><a href="manage_categories.php" class="active">Kelola Kategori</a></li>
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
            <h2>Kelola Kategori</h2>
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
                
            <div class="row">
                <div class="col-md-4">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Tambah Kategori</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="form-group mb-3">
                                    <label>Nama Kategori</label>
                                    <input type="text" name="nama_kategori" class="form-control-admin" required>
                                </div>
                                <button type="submit" name="add_category" class="btn-admin btn-primary">Tambah</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Daftar Kategori</h5>
                        </div>
                        <div class="card-body">
                            <table class="admin-table table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Kategori</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($category = mysqli_fetch_assoc($categories)): ?>
                                    <tr>
                                        <td><?= $category['id_kategori'] ?></td>
                                        <td><?= $category['nama_kategori'] ?></td>
                                        <td><?= date('d/m/Y', strtotime($category['created_at'])) ?></td>
                                        <td>
                                            <a href="?delete=<?= $category['id_kategori'] ?>" class="btn-admin btn-danger btn-sm" onclick="return confirm('Yakin hapus kategori ini?')">Hapus</a>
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
    // Simple form handling
    let formSubmitted = false;
    document.querySelector('form').addEventListener('submit', function(e) {
        if (formSubmitted) {
            e.preventDefault();
            return false;
        }
        formSubmitted = true;
    });
    </script>
</body>
</html>