<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['logged_in']) || !isset($_POST['id_artikel'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$id_artikel = (int)$_POST['id_artikel'];
$id_user = $_SESSION['user_id'];

// Check if user already liked
$check_like = mysqli_query($conn, "SELECT id_like FROM likes WHERE id_artikel = $id_artikel AND id_user = $id_user");

if (mysqli_num_rows($check_like) > 0) {
    // Unlike
    mysqli_query($conn, "DELETE FROM likes WHERE id_artikel = $id_artikel AND id_user = $id_user");
    $liked = false;
} else {
    // Like
    mysqli_query($conn, "INSERT INTO likes (id_artikel, id_user) VALUES ($id_artikel, $id_user)");
    $liked = true;
}

// Get total likes
$like_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM likes WHERE id_artikel = $id_artikel"))['total'];

echo json_encode([
    'success' => true,
    'liked' => $liked,
    'like_count' => $like_count
]);
?>