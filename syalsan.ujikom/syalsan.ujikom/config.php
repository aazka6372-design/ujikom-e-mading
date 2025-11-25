<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "e_salsan";

// Koneksi tanpa database untuk instalasi
$conn_install = mysqli_connect($host, $user, $pass);

// Koneksi dengan database
$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn && !$conn_install){
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi untuk hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Fungsi untuk verifikasi password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
?>
