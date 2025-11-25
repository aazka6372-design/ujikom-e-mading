<?php
session_start();
include 'config.php';

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Mark all as read jika ada parameter
if (isset($_GET['mark_read'])) {
    mysqli_query($conn, "UPDATE notifikasi SET is_read = 1 WHERE id_user = $user_id");
    header("Location: notifications.php");
    exit();
}

// Ambil notifikasi
$notifications = mysqli_query($conn, "SELECT * FROM notifikasi WHERE id_user = $user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Notifikasi - E-Mading SMK</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'partials/header.php'; ?>
    
    <main>
        <div class="container mt-5 pt-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Notifikasi</h2>
                <a href="?mark_read=1" class="btn btn-outline-primary">Tandai Semua Dibaca</a>
            </div>
            
            <div class="notifications-list">
                <?php if (mysqli_num_rows($notifications) > 0): ?>
                    <?php while($notif = mysqli_fetch_assoc($notifications)): ?>
                        <div class="card mb-3 <?= !$notif['is_read'] ? 'border-primary' : '' ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="card-title <?= !$notif['is_read'] ? 'font-weight-bold' : '' ?>">
                                        <?= $notif['judul'] ?>
                                        <?php if (!$notif['is_read']): ?>
                                            <span class="badge badge-primary ml-2">Baru</span>
                                        <?php endif; ?>
                                    </h6>
                                    <small class="text-muted"><?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?></small>
                                </div>
                                <p class="card-text"><?= $notif['pesan'] ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        Tidak ada notifikasi.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <?php include 'partials/footer.php'; ?>
    
    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
</body>
</html>