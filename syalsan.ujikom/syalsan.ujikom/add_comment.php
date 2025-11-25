<?php
session_start();
include 'config.php';

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_POST) {
    $article_id = (int)$_POST['article_id'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    $user_id = $_SESSION['user_id'];
    
    $query = "INSERT INTO komentar (id_artikel, id_user, isi_komentar) VALUES ($article_id, $user_id, '$comment')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: article.php?id=$article_id#comments");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>