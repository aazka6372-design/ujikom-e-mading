<?php
session_start();
include '../config.php';

// Cek login dan role
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$edit_mode = isset($_GET['edit']) && $_GET['edit'] == '1';

// Ambil data user
$query = "SELECT * FROM user WHERE id_user = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$message = '';
$error = '';

// Proses update profil
if ($_POST && $edit_mode) {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password_baru = trim($_POST['password_baru']);
    $konfirmasi_password = trim($_POST['konfirmasi_password']);
    
    if (empty($nama) || empty($username)) {
        $error = 'Nama dan username harus diisi!';
    } elseif (!empty($password_baru) && $password_baru !== $konfirmasi_password) {
        $error = 'Konfirmasi password tidak cocok!';
    } else {
        $foto_profil = isset($user['foto_profil']) ? $user['foto_profil'] : '';
        
        // Handle upload foto
        if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
            $upload_dir = '../uploads/profil/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_ext = strtolower(pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($file_ext, $allowed_ext)) {
                $foto_profil = 'profil_' . $user_id . '_' . time() . '.' . $file_ext;
                move_uploaded_file($_FILES['foto_profil']['tmp_name'], $upload_dir . $foto_profil);
            }
        }
        
        if (!empty($password_baru)) {
            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $update_query = "UPDATE user SET nama = '$nama', username = '$username', password = '$password_hash', foto_profil = '$foto_profil' WHERE id_user = $user_id";
        } else {
            $update_query = "UPDATE user SET nama = '$nama', username = '$username', foto_profil = '$foto_profil' WHERE id_user = $user_id";
        }
        
        if (mysqli_query($conn, $update_query)) {
            $message = 'Profil berhasil diperbarui!';
            $_SESSION['nama'] = $nama;
            $user['nama'] = $nama;
            $user['username'] = $username;
            $user['foto_profil'] = $foto_profil;
            header('Location: profil_siswa.php');
            exit();
        } else {
            $error = 'Gagal memperbarui profil!';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil Saya - Dashboard Siswa</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://fonts.googleapis.com/css?family=Lato:300,400,700' rel='stylesheet'>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <link rel="stylesheet" href="../assets/css/siswa-only.css">
    <style>
        .profile-card {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(45deg, #17a2b8, #138496);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            font-weight: bold;
            margin: 0 auto 20px;
            border: 4px solid #fff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .profile-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #495057;
        }
        .info-value {
            color: #6c757d;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
        }
        .form-control:focus {
            border-color: #17a2b8;
            box-shadow: 0 0 0 0.2rem rgba(23,162,184,.25);
        }
        .btn-edit {
            background: linear-gradient(45deg, #17a2b8, #138496);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(23,162,184,0.4);
            color: white;
        }
    </style>
</head>
<body class="siswa-dashboard">
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <h4>Panel Siswa</h4>
        </div>
        <nav class="admin-nav">
            <ul>
                <li><a href="siswa.php">Dashboard</a></li>
                <li><a href="create_article.php">Tulis Artikel</a></li>
                <li><a href="profil_siswa.php" class="active">Profil Saya</a></li>
                <li><a href="user_statistics.php">Statistik Saya</a></li>
                <li><a href="../index.php">Lihat Website</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
    
    <div class="admin-main">
        <div class="admin-header">
            <h2>Profil Saya</h2>
            <p class="welcome-text">Kelola informasi profil Anda</p>
        </div>
        
        <div class="admin-content">
            <div class="profile-card">
                <div class="text-center">
                    <div class="profile-avatar" style="<?= !empty($user['foto_profil']) ? 'background-image: url(../uploads/profil/'.$user['foto_profil'].'); background-size: cover; background-position: center;' : '' ?>">
                        <?= empty($user['foto_profil']) ? strtoupper(substr($user['nama'], 0, 1)) : '' ?>
                    </div>
                    <h3><?= htmlspecialchars($user['nama']) ?></h3>
                    <p class="text-muted mb-3">@<?= htmlspecialchars($user['username']) ?></p>
                    <span class="badge badge-info"><?= ucfirst($user['role']) ?></span>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success mt-3">
                        <?= $message ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger mt-3">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <?php if (!$edit_mode): ?>
                    <!-- Mode Tampil Profil -->
                    <div class="profile-info mt-4">
                        <div class="info-item">
                            <span class="info-label">Nama Lengkap</span>
                            <span class="info-value"><?= htmlspecialchars($user['nama']) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Username</span>
                            <span class="info-value">@<?= htmlspecialchars($user['username']) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Role</span>
                            <span class="info-value"><?= ucfirst($user['role']) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Bergabung</span>
                            <span class="info-value"><?= date('d F Y', strtotime($user['created_at'] ?? date('Y-m-d'))) ?></span>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <a href="profil_siswa.php?edit=1" class="btn btn-edit">
                            Edit Profil
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Mode Edit Profil -->
                    <form method="POST" enctype="multipart/form-data" class="mt-4">
                        <div class="form-group">
                            <label>Foto Profil</label>
                            <input type="file" class="form-control" name="foto_profil" accept="image/*">
                            <small class="text-muted">Format: JPG, JPEG, PNG, GIF (Max 2MB)</small>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" class="form-control" name="nama" 
                                           value="<?= htmlspecialchars($user['nama']) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" class="form-control" name="username" 
                                           value="<?= htmlspecialchars($user['username']) ?>" required>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h5>Ubah Password</h5>
                        <p class="text-muted small">Kosongkan jika tidak ingin mengubah password</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Password Baru</label>
                                    <input type="password" class="form-control" name="password_baru">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Konfirmasi Password</label>
                                    <input type="password" class="form-control" name="konfirmasi_password">
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn-admin btn-primary">
                                Simpan Perubahan
                            </button>
                            <a href="profil_siswa.php" class="btn-admin btn-secondary ml-2">
                                Batal
                            </a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Preview foto profil
        document.querySelector('input[name="foto_profil"]').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const avatar = document.querySelector('.profile-avatar');
                    avatar.style.backgroundImage = `url(${e.target.result})`;
                    avatar.style.backgroundSize = 'cover';
                    avatar.style.backgroundPosition = 'center';
                    avatar.innerHTML = '';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>

    <script>
        // Preview foto profil
        document.querySelector('input[name="foto_profil"]')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const avatar = document.querySelector('.profile-avatar');
                    avatar.style.backgroundImage = `url(${e.target.result})`;
                    avatar.style.backgroundSize = 'cover';
                    avatar.style.backgroundPosition = 'center';
                    avatar.innerHTML = '';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>