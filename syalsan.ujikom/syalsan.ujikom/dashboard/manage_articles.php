<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle status update
if (isset($_POST['update_status'])) {
    $id = $_POST['article_id'];
    $status = $_POST['status'];
    
    // Ambil data artikel dan penulis
    $article_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT judul, id_user FROM artikel WHERE id_artikel = $id"));
    
    // Update status
    mysqli_query($conn, "UPDATE artikel SET status = '$status' WHERE id_artikel = $id");
    
    // Buat notifikasi untuk penulis
    $status_text = $status == 'published' ? 'dipublikasikan' : ($status == 'rejected' ? 'ditolak' : 'dijadikan draft');
    $notif_title = mysqli_real_escape_string($conn, "Status Artikel Diubah");
    $notif_message = mysqli_real_escape_string($conn, "Artikel '{$article_data['judul']}' telah $status_text oleh admin.");
    mysqli_query($conn, "INSERT INTO notifikasi (id_user, judul, pesan) VALUES ({$article_data['id_user']}, '$notif_title', '$notif_message')");
}



// Handle delete article
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM artikel WHERE id_artikel = $id");
}

// Get categories for dropdown
$categories = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");

$articles = mysqli_query($conn, "SELECT a.*, u.nama, k.nama_kategori FROM artikel a 
                                 JOIN user u ON a.id_user = u.id_user 
                                 JOIN kategori k ON a.id_kategori = k.id_kategori 
                                 ORDER BY a.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Artikel - Admin</title>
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
                <li><a href="manage_categories.php">Kelola Kategori</a></li>
                <li><a href="manage_articles.php" class="active">Kelola Artikel</a></li>
                <li><a href="reports.php">Laporan</a></li>
                <li><a href="analytics.php">Analytics</a></li>
                <li><a href="../index.php">Lihat Website</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
    
    <div class="admin-main">
        <div class="admin-header">
            <h2>Kelola Artikel</h2>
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
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5>Daftar Artikel</h5>
                        <button type="button" class="btn-admin btn-primary" data-toggle="modal" data-target="#addArticleModal">
                            Tambah Artikel
                        </button>
                    </div>
                    <div class="search-box">
                        <input type="search" class="form-control-admin" placeholder="Cari artikel..." id="searchArticle">
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="admin-table table">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        <tbody>
                            <?php while($article = mysqli_fetch_assoc($articles)): ?>
                            <tr>
                                <td title="<?= htmlspecialchars($article['judul']) ?>">
                                    <?= strlen($article['judul']) > 50 ? substr($article['judul'], 0, 50) . '...' : $article['judul'] ?>
                                </td>
                                <td><?= htmlspecialchars($article['nama']) ?></td>
                                <td><?= htmlspecialchars($article['nama_kategori']) ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="article_id" value="<?= $article['id_artikel'] ?>">
                                        <select name="status" onchange="this.form.submit()" class="form-control-admin form-control-sm">
                                            <option value="draft" <?= $article['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                                            <option value="published" <?= $article['status'] == 'published' ? 'selected' : '' ?>>Published</option>
                                            <option value="rejected" <?= $article['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td><?= date('d/m/Y', strtotime($article['created_at'])) ?></td>
                                <td class="action-buttons">
                                    <a href="view_article.php?id=<?= $article['id_artikel'] ?>" class="btn-admin btn-info btn-sm">Lihat</a>
                                    <a href="edit_article.php?id=<?= $article['id_artikel'] ?>" class="btn-admin btn-warning btn-sm">Edit</a>
                                    <a href="?delete=<?= $article['id_artikel'] ?>" class="btn-admin btn-danger btn-sm" onclick="return confirm('Yakin hapus artikel ini?')">Hapus</a>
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

    <!-- Modal Tambah Artikel -->
    <div class="modal fade modal-admin" id="addArticleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Artikel Baru</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form method="POST" action="add_article_process.php" enctype="multipart/form-data" id="addArticleForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Judul Artikel</label>
                            <input type="text" name="judul" class="form-control-admin" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-control-admin" required>
                                <option value="">Pilih Kategori</option>
                                <?php 
                                mysqli_data_seek($categories, 0);
                                while($cat = mysqli_fetch_assoc($categories)): 
                                ?>
                                <option value="<?= $cat['id_kategori'] ?>"><?= $cat['nama_kategori'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Isi Artikel</label>
                            <textarea name="isi" class="form-control-admin" rows="8" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Foto (Opsional)</label>
                            <input type="file" name="foto" class="form-control-admin" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control-admin" required>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-admin btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" name="add_article" class="btn-admin btn-primary" id="submitArticleBtn">Simpan Artikel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script>
    $(document).ready(function() {
        // Prevent double submission for add article
        let articleFormSubmitted = false;
        $('#addArticleForm').on('submit', function(e) {
            if (articleFormSubmitted) {
                e.preventDefault();
                return false;
            }
            articleFormSubmitted = true;
            $('#submitArticleBtn').text('Menyimpan...');
        });
        
        // Reset form when modal is closed
        $('#addArticleModal').on('hidden.bs.modal', function() {
            articleFormSubmitted = false;
            $('#submitArticleBtn').text('Simpan Artikel');
            this.querySelector('form').reset();
        });
    });
    </script>
</body>
</html>