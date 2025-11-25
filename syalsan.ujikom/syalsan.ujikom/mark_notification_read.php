<?php
session_start();
include 'config.php';

if (!isset($_SESSION['logged_in']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['status' => 'error']);
    exit();
}

$notif_id = $_POST['notif_id'];
$user_id = $_SESSION['user_id'];

// Mark notification as read
$query = "UPDATE notifikasi SET is_read = 1 WHERE id_notifikasi = $notif_id AND id_user = $user_id";
if (mysqli_query($conn, $query)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error']);
}
?>