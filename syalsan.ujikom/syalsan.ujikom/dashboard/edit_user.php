<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

// Get user data
$result = mysqli_query($conn, "SELECT * FROM user WHERE id_user = $id");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: manage_users.php");
    exit();
}

// Handle form submission
if (isset($_POST['update_user'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role = $_POST['role'];
    
    // Check if username already exists (except current user)
    $check_user = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username' AND id_user != $id");
    if (mysqli_num_rows($check_user) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $password_query = "";
        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $password_query = ", password = '$password'";
        }
        
        $query = "UPDATE user SET nama = '$nama', username = '$username', role = '$role' $password_query WHERE id_user = $id";
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = "User berhasil diupdate!";
            header("Location: manage_users.php");
            exit();
        } else {
            $error = "Gagal update user: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User - Admin</title>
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
            <h2>Edit User</h2>
        </div>
        <div class="admin-content">
            
            <?php if (isset($error)): ?>
                <div class="alert-admin alert-danger"><?= $error ?></div>
            <?php endif; ?>
                
            <div class="content-card">
                <div class="card-header">
                    <h5>Edit User: <?= htmlspecialchars($user['nama']) ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control-admin" value="<?= htmlspecialchars($user['nama']) ?>" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control-admin" value="<?= htmlspecialchars($user['username']) ?>" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                            <input type="password" name="password" class="form-control-admin">
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Role</label>
                            <select name="role" class="form-control-admin" required>
                                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                <option value="guru" <?= $user['role'] == 'guru' ? 'selected' : '' ?>>Guru</option>
                                <option value="siswa" <?= $user['role'] == 'siswa' ? 'selected' : '' ?>>Siswa</option>
                            </select>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" name="update_user" class="btn-admin btn-primary">Update User</button>
                            <a href="manage_users.php" class="btn-admin btn-secondary">← Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>