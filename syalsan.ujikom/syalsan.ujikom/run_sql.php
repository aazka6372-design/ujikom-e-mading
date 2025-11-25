<?php
include 'config.php';

// Baca file SQL
$sql = file_get_contents('database/e_salsan.sql');

// Pisahkan query berdasarkan semicolon
$queries = array_filter(array_map('trim', explode(';', $sql)));

$success = 0;
$errors = [];

foreach ($queries as $query) {
    if (empty($query) || strpos($query, '--') === 0) continue;
    
    if (mysqli_multi_query($conn, $query . ';')) {
        do {
            if ($result = mysqli_store_result($conn)) {
                mysqli_free_result($result);
            }
        } while (mysqli_next_result($conn));
        $success++;
    } else {
        $errors[] = mysqli_error($conn);
    }
}

echo "Berhasil: $success query\n";
if (!empty($errors)) {
    echo "Error:\n";
    foreach ($errors as $error) {
        echo "- $error\n";
    }
}

mysqli_close($conn);
?>
