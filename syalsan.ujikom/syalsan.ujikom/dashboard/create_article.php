<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || ($_SESSION['role'] != 'guru' && $_SESSION['role'] != 'siswa')) {
    header("Location: ../login.php");
    exit();
}

// Handle form submission
if (isset($_POST['submit'])) {
    // Validasi input
    if (empty(trim($_POST['judul'])) || empty(trim($_POST['isi'])) || empty($_POST['kategori'])) {
        $error = "Semua field wajib diisi!";
    } else {
        $judul = mysqli_real_escape_string($conn, trim($_POST['judul']));
        $isi = mysqli_real_escape_string($conn, trim($_POST['isi']));
        $kategori = (int)$_POST['kategori'];
        $user_id = $_SESSION['user_id'];
        
        // Handle file upload
        $foto = '';
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $upload_dir = '../uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
            $file_ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            
            if (in_array($file_ext, $allowed_ext)) {
                $foto = 'artikel_' . time() . '.' . $file_ext;
                if (!move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto)) {
                    $foto = '';
                }
            }
        }
        
        // Insert ke database
        $query = "INSERT INTO artikel (judul, isi, id_user, id_kategori, foto, status, created_at) VALUES (?, ?, ?, ?, ?, 'draft', NOW())";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssiis", $judul, $isi, $user_id, $kategori, $foto);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Artikel berhasil dibuat!";
            mysqli_stmt_close($stmt);
            header("Location: " . $_SESSION['role'] . ".php");
            exit();
        } else {
            $error = "Gagal membuat artikel: " . mysqli_error($conn);
            mysqli_stmt_close($stmt);
        }
    }
}

$categories = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");

// Ambil artikel terkait berdasarkan kategori
$related_articles = mysqli_query($conn, "SELECT a.*, k.nama_kategori, u.nama 
                                        FROM artikel a 
                                        JOIN kategori k ON a.id_kategori = k.id_kategori 
                                        JOIN user u ON a.id_user = u.id_user 
                                        WHERE a.status = 'published' 
                                        ORDER BY a.created_at DESC 
                                        LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tulis Artikel - <?= ucfirst($_SESSION['role']) ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://fonts.googleapis.com/css?family=Lato:300,400,700' rel='stylesheet'>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <link rel="stylesheet" href="../assets/css/siswa-only.css">
</head>
<body class="<?= $_SESSION['role'] ?>-dashboard">
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <h4>Panel <?= ucfirst($_SESSION['role']) ?></h4>
        </div>
        <nav class="admin-nav">
            <ul>
                <li><a href="<?= $_SESSION['role'] ?>.php">Dashboard</a></li>
                <li><a href="create_article.php" class="active">Tulis Artikel</a></li>
                <?php if($_SESSION['role'] == 'siswa'): ?>
                <li><a href="profil_siswa.php">Profil Saya</a></li>
                <?php endif; ?>
                <li><a href="user_statistics.php">Statistik Saya</a></li>
                <li><a href="../index.php">Lihat Website</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
    
    <div class="admin-main">
        <div class="admin-header">
            <h2>Tulis Artikel Baru</h2>
        </div>
        <div class="admin-content">
                
            <?php if (isset($success)): ?>
                <div class="alert-admin alert-success"><?= $success ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert-admin alert-danger"><?= $error ?></div>
            <?php endif; ?>
                
            <div class="row">
                <div class="col-md-8">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Form Artikel</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="form-group mb-3">
                                    <label>Judul Artikel</label>
                                    <input type="text" name="judul" class="form-control-admin" value="<?= isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : '' ?>" required>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label>Kategori</label>
                                    <select name="kategori" class="form-control-admin" required>
                                        <option value="">Pilih Kategori</option>
                                        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                                            <option value="<?= $cat['id_kategori'] ?>"><?= $cat['nama_kategori'] ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label>Foto (Opsional)</label>
                                    <input type="file" name="foto" class="form-control-admin" accept="image/*">
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label>Isi Artikel</label>
                                    <textarea name="isi" class="form-control-admin" rows="10" required><?= isset($_POST['isi']) ? htmlspecialchars($_POST['isi']) : '' ?></textarea>
                                </div>
                                
                                <button type="submit" name="submit" class="btn-admin btn-primary" id="submitBtn">Simpan Artikel</button>
                                <a href="<?= $_SESSION['role'] ?>.php" class="btn-admin btn-secondary">← Kembali</a>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="content-card">
                        <div class="card-header">
                            <h5>Artikel Terkait</h5>
                        </div>
                        <div class="card-body">
                            <?php if (mysqli_num_rows($related_articles) > 0): ?>
                                <?php while($article = mysqli_fetch_assoc($related_articles)): ?>
                                    <div class="activity-item">
                                        <div class="activity-content">
                                            <div class="activity-title">
                                                <span class="badge-admin badge-info"><?= $article['nama_kategori'] ?></span>
                                            </div>
                                            <div style="margin: 8px 0;">
                                                <a href="../article.php?id=<?= $article['id_artikel'] ?>" style="color: #333; text-decoration: none; font-weight: 500;">
                                                    <?= substr($article['judul'], 0, 50) ?><?= strlen($article['judul']) > 50 ? '...' : '' ?>
                                                </a>
                                            </div>
                                            <div class="activity-time">oleh <?= $article['nama'] ?></div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p class="text-muted mb-0">Belum ada artikel terkait.</p>
                            <?php endif; ?>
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
        document.querySelector('button[type="submit"]').textContent = 'Menyimpan...';
    });
    </script>
</body>
</html>