<?php
session_start();
require_once 'config/database.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$query = "SELECT * FROM user WHERE id_user = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

$message = '';
$error = '';

// Proses update profil
if ($_POST) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password_baru = trim($_POST['password_baru']);
    $konfirmasi_password = trim($_POST['konfirmasi_password']);
    
    // Validasi
    if (empty($nama) || empty($email)) {
        $error = 'Nama dan email harus diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif (!empty($password_baru) && $password_baru !== $konfirmasi_password) {
        $error = 'Konfirmasi password tidak cocok!';
    } else {
        $foto_profil = $user['foto_profil'];
        
        // Handle upload foto
        if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
            $upload_dir = 'uploads/profil/';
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
        
        // Update data
        if (!empty($password_baru)) {
            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $update_query = "UPDATE user SET nama = ?, email = ?, password = ?, foto_profil = ? WHERE id_user = ?";
            $stmt = mysqli_prepare($conn, $update_query);
            mysqli_stmt_bind_param($stmt, "ssssi", $nama, $email, $password_hash, $foto_profil, $user_id);
        } else {
            $update_query = "UPDATE user SET nama = ?, email = ?, foto_profil = ? WHERE id_user = ?";
            $stmt = mysqli_prepare($conn, $update_query);
            mysqli_stmt_bind_param($stmt, "sssi", $nama, $email, $foto_profil, $user_id);
        }
        
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Profil berhasil diperbarui!';
            $_SESSION['nama'] = $nama;
            // Refresh data user
            $user['nama'] = $nama;
            $user['email'] = $email;
            $user['foto_profil'] = $foto_profil;
        } else {
            $error = 'Gagal memperbarui profil!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - BAKNUS666_News</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .profile-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(45deg, #007bff, #0056b3);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 36px;
            font-weight: bold;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }
        .btn-primary {
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
            border-radius: 8px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,123,255,0.4);
        }
        .btn-secondary {
            border-radius: 8px;
            padding: 12px 30px;
            font-weight: 600;
        }
        .alert {
            border-radius: 8px;
            border: none;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            color: #0056b3;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>
        
        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-avatar" style="<?= !empty($user['foto_profil']) ? 'background-image: url(uploads/profil/'.$user['foto_profil'].'); background-size: cover; background-position: center;' : '' ?>">
                    <?= empty($user['foto_profil']) ? strtoupper(substr($user['nama'], 0, 1)) : '' ?>
                </div>
                <h2>Profil Saya</h2>
                <p class="text-muted">Kelola informasi profil Anda</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $message ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="foto_profil">📷 Foto Profil</label>
                    <input type="file" class="form-control" id="foto_profil" name="foto_profil" accept="image/*">
                    <small class="text-muted">Format: JPG, JPEG, PNG, GIF (Max 2MB)</small>
                </div>
                
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" 
                           value="<?= htmlspecialchars($user['nama']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <input type="text" class="form-control" value="<?= ucfirst($user['role']) ?>" readonly>
                </div>

                <hr class="my-4">

                <h5>Ubah Password</h5>
                <p class="text-muted small">Kosongkan jika tidak ingin mengubah password</p>

                <div class="form-group">
                    <label for="password_baru">Password Baru</label>
                    <input type="password" class="form-control" id="password_baru" name="password_baru">
                </div>

                <div class="form-group">
                    <label for="konfirmasi_password">Konfirmasi Password Baru</label>
                    <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password">
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary mr-3">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script>
        // Validasi konfirmasi password
        document.getElementById('konfirmasi_password').addEventListener('input', function() {
            const password = document.getElementById('password_baru').value;
            const konfirmasi = this.value;
            
            if (password && konfirmasi && password !== konfirmasi) {
                this.setCustomValidity('Password tidak cocok');
            } else {
                this.setCustomValidity('');
            }
        });
        
        // Preview foto profil
        document.getElementById('foto_profil').addEventListener('change', function(e) {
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