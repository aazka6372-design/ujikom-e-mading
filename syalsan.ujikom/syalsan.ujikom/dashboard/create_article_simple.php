<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || ($_SESSION['role'] != 'guru' && $_SESSION['role'] != 'siswa')) {
    header("Location: ../login.php");
    exit();
}

// Handle form submission
if (isset($_POST['submit'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $kategori = (int)$_POST['kategori'];
    $user_id = $_SESSION['user_id'];
    $tanggal = date('Y-m-d');
    
    $query = "INSERT INTO artikel (judul, isi, tanggal, id_user, id_kategori, status) 
              VALUES ('$judul', '$isi', '$tanggal', $user_id, $kategori, 'draft')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Artikel berhasil dibuat!";
    } else {
        $error = "Gagal: " . mysqli_error($conn);
    }
}

$categories = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Create Article</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Test Create Article (Simple)</h2>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            
            <div class="form-group mb-3">
                <label>Kategori</label>
                <select name="kategori" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $cat['id_kategori'] ?>"><?= $cat['nama_kategori'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group mb-3">
                <label>Isi</label>
                <textarea name="isi" class="form-control" rows="5" required></textarea>
            </div>
            
            <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= $_SESSION['role'] ?>.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>