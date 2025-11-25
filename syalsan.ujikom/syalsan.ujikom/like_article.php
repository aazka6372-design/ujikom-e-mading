<?php
session_start();
include 'config.php';

if (!isset($_SESSION['logged_in'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit();
}

if ($_POST) {
    $article_id = (int)$_POST['article_id'];
    $user_id = $_SESSION['user_id'];
    
    // Check if user already liked
    $check = mysqli_query($conn, "SELECT * FROM likes WHERE id_artikel = $article_id AND id_user = $user_id");
    
    if (mysqli_num_rows($check) > 0) {
        // Unlike
        mysqli_query($conn, "DELETE FROM likes WHERE id_artikel = $article_id AND id_user = $user_id");
        $action = 'unliked';
    } else {
        // Like
        mysqli_query($conn, "INSERT INTO likes (id_artikel, id_user) VALUES ($article_id, $user_id)");
        $action = 'liked';
    }
    
    // Get total likes
    $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM likes WHERE id_artikel = $article_id"))['total'];
    
    echo json_encode([
        'status' => 'success',
        'action' => $action,
        'total' => $total
    ]);
}
?>