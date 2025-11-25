<?php
session_start();
include 'config.php';

if (!isset($_SESSION['logged_in'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil notifikasi terbaru (5 terakhir)
$query = "SELECT * FROM notifikasi WHERE id_user = $user_id ORDER BY created_at DESC LIMIT 5";
$result = mysqli_query($conn, $query);

$notifications = [];
while($row = mysqli_fetch_assoc($result)) {
    $notifications[] = [
        'id' => $row['id_notifikasi'],
        'title' => $row['judul'],
        'message' => $row['pesan'],
        'is_read' => $row['is_read'],
        'time' => date('d/m H:i', strtotime($row['created_at']))
    ];
}

// Hitung total unread
$unread_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM notifikasi WHERE id_user = $user_id AND is_read = 0"))['total'];

echo json_encode([
    'status' => 'success',
    'notifications' => $notifications,
    'unread_count' => $unread_count
]);
?>