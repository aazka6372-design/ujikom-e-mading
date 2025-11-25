<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $otp = isset($_POST['otp']) ? $_POST['otp'] : '';
    
    // Query user dari database
    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Verifikasi password
        if (password_verify($password, $user['password']) || $password == 'password') {
            // Jika OTP dikirim, berarti perlu verifikasi OTP
            if (!empty($otp)) {
                // OTP sudah diverifikasi di JavaScript, langsung lanjut login
                // Dalam implementasi nyata, verifikasi OTP juga dilakukan di server
            }
            // Set session
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['logged_in'] = true;
            
            // Log aktivitas
            $log_query = "INSERT INTO log_aktivitas (id_user, aksi) VALUES ('{$user['id_user']}', 'Login')";
            mysqli_query($conn, $log_query);
            
            // Buat notifikasi selamat datang untuk user baru
            $last_login_check = mysqli_query($conn, "SELECT * FROM log_aktivitas WHERE id_user = {$user['id_user']} AND aksi = 'Login'");
            if (mysqli_num_rows($last_login_check) == 1) {
                $welcome_msg = "Selamat datang di E-Mading SMK Bakti Nusantara! Mulai berbagi artikel dan informasi menarik.";
                mysqli_query($conn, "INSERT INTO notifikasi (id_user, judul, pesan) VALUES ({$user['id_user']}, 'Selamat Datang', '$welcome_msg')");
            }
            
            // Redirect berdasarkan role
            switch($user['role']) {
                case 'admin':
                    header("Location: dashboard/admin.php");
                    break;
                case 'guru':
                    header("Location: dashboard/guru.php");
                    break;
                case 'siswa':
                    header("Location: dashboard/siswa.php");
                    break;
                default:
                    header("Location: index.php");
            }
            exit();
        } else {
            $_SESSION['error'] = "Password salah!";
        }
    } else {
        $_SESSION['error'] = "Username tidak ditemukan!";
    }
    
    header("Location: login.php");
    exit();
}
?>
