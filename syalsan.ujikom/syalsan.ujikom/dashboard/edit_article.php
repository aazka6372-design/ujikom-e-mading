<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Get article
$query = "SELECT * FROM artikel WHERE id_artikel = $id";
if ($_SESSION['role'] != 'admin') {
    $query .= " AND id_user = $user_id";
}
$result = mysqli_query($conn, $query);
$article = mysqli_fetch_assoc($result);

if (!$article) {
    header("Location: " . $_SESSION['role'] . ".php");
    exit();
}

// Handle form submission
if (isset($_POST['submit'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $kategori = (int)$_POST['kategori'];
    $status = $_POST['status'] ?? $article['status'];
    
    // Handle file upload
    $foto_query = "";
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $file_ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        
        if (in_array($file_ext, $allowed_types)) {
            $upload_dir = '../uploads/';
            $foto = time() . '_' . uniqid() . '.' . $file_ext;
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto)) {
                // Delete old photo if exists
                if ($article['foto'] && file_exists($upload_dir . $article['foto'])) {
                    unlink($upload_dir . $article['foto']);
                }
                $foto_query = ", foto = '$foto'";
            } else {
                $error = "Gagal mengupload foto.";
            }
        } else {
            $error = "Format file tidak didukung. Gunakan JPG, JPEG, PNG, atau GIF.";
        }
    }
    
    if (!isset($error)) {
        $update_query = "UPDATE artikel SET judul = '$judul', isi = '$isi', id_kategori = $kategori, status = '$status' $foto_query WHERE id_artikel = $id";
        
        $result = mysqli_query($conn, $update_query);
        if ($result) {
            $_SESSION['success'] = "Artikel berhasil diupdate!";
            
            // Immediate redirect
            if ($_SESSION['role'] == 'admin') {
                header("Location: manage_articles.php");
            } else {
                header("Location: " . $_SESSION['role'] . ".php");
            }
            exit();
        } else {
            $error = "Gagal update artikel: " . mysqli_error($conn);
        }
    }
}

$categories = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Artikel - <?= ucfirst($_SESSION['role']) ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://fonts.googleapis.com/css?family=Lato:300,400,700' rel='stylesheet'>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
</head>
<body>
    <aside class="admin-sidebar" style="background: linear-gradient(135deg, <?= $_SESSION['role'] == 'admin' ? '#343a40 0%, #495057 100%' : ($_SESSION['role'] == 'guru' ? '#28a745 0%, #20c997 100%' : '#17a2b8 0%, #138496 100%') ?>);">
        <div class="admin-logo">
            <h4>Panel <?= ucfirst($_SESSION['role']) ?></h4>
        </div>
        <nav class="admin-nav">
            <ul>
                <li><a href="<?= $_SESSION['role'] ?>.php">Dashboard</a></li>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                <li><a href="manage_users.php">Kelola User</a></li>
                <li><a href="manage_categories.php">Kelola Kategori</a></li>
                <li><a href="manage_articles.php">Kelola Artikel</a></li>
                <li><a href="reports.php">Laporan</a></li>
                <li><a href="analytics.php">Analytics</a></li>
                <?php else: ?>
                <li><a href="create_article.php">Tulis Artikel</a></li>
                <li><a href="user_statistics.php">Statistik Saya</a></li>
                <?php endif; ?>
                <li><a href="../index.php">Lihat Website</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
    
    <div class="admin-main">
        <div class="admin-header">
            <h2>Edit Artikel</h2>
        </div>
        <div class="admin-content">
                
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert-admin alert-success"><?= $_SESSION['success'] ?></div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert-admin alert-danger"><?= $error ?></div>
            <?php endif; ?>
                
            <div class="content-card">
                <div class="card-header">
                    <h5>Edit Artikel</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" id="editForm">
                        <div class="form-group mb-3">
                            <label>Judul Artikel</label>
                            <input type="text" name="judul" class="form-control-admin" value="<?= $article['judul'] ?>" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Kategori</label>
                            <select name="kategori" class="form-control-admin" required>
                                <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                                    <option value="<?= $cat['id_kategori'] ?>" <?= $cat['id_kategori'] == $article['id_kategori'] ? 'selected' : '' ?>>
                                        <?= $cat['nama_kategori'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Foto Artikel</label>
                            <?php if ($article['foto']): ?>
                                <div class="mb-2">
                                    <img src="../uploads/<?= $article['foto'] ?>" style="max-width: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);" class="img-thumbnail" alt="Foto artikel saat ini">
                                    <p class="text-muted mt-1">Foto saat ini: <?= $article['foto'] ?></p>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">Belum ada foto untuk artikel ini</p>
                            <?php endif; ?>
                            <input type="file" name="foto" class="form-control-admin" accept="image/jpeg,image/jpg,image/png,image/gif">
                            <small class="text-muted">Format yang didukung: JPG, JPEG, PNG, GIF. Kosongkan jika tidak ingin mengubah foto.</small>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Isi Artikel</label>
                            <textarea name="isi" class="form-control-admin" rows="10" required><?= htmlspecialchars($article['isi']) ?></textarea>
                        </div>
                        
                        <?php if ($_SESSION['role'] == 'admin'): ?>
                        <div class="form-group mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control-admin" required>
                                <option value="draft" <?= $article['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                                <option value="published" <?= $article['status'] == 'published' ? 'selected' : '' ?>>Published</option>
                                <option value="rejected" <?= $article['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                            </select>
                        </div>
                        <?php endif; ?>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" name="submit" class="btn-admin btn-primary" id="submitBtn">Update Artikel</button>
                            <a href="<?= $_SESSION['role'] == 'admin' ? 'manage_articles.php' : $_SESSION['role'] . '.php' ?>" class="btn-admin btn-secondary">← Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
    // Prevent double submission only
    let formSubmitted = false;
    document.getElementById('editForm').addEventListener('submit', function(e) {
        if (formSubmitted) {
            e.preventDefault();
            return false;
        }
        formSubmitted = true;
        document.getElementById('submitBtn').textContent = 'Menyimpan...';
    });
    </script>
</body>
</html>