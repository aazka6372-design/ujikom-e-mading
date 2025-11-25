<?php
include 'config.php';

echo "<h3>Struktur Tabel Artikel:</h3>";

// Tampilkan struktur tabel artikel
$columns = mysqli_query($conn, "SHOW COLUMNS FROM artikel");
if ($columns) {
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    while($col = mysqli_fetch_assoc($columns)) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . mysqli_error($conn);
}

// Cek apakah kolom created_at ada
$check_created_at = mysqli_query($conn, "SHOW COLUMNS FROM artikel LIKE 'created_at'");
if (mysqli_num_rows($check_created_at) == 0) {
    echo "<br><strong>Menambahkan kolom created_at...</strong><br>";
    $add_created_at = "ALTER TABLE artikel ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
    if (mysqli_query($conn, $add_created_at)) {
        echo "✅ Kolom created_at berhasil ditambahkan!<br>";
    } else {
        echo "❌ Error: " . mysqli_error($conn) . "<br>";
    }
}

// Tampilkan beberapa data artikel untuk test
echo "<br><h3>Data Artikel (5 terakhir):</h3>";
$articles = mysqli_query($conn, "SELECT * FROM artikel ORDER BY id_artikel DESC LIMIT 5");
if (mysqli_num_rows($articles) > 0) {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Judul</th><th>Status</th><th>User ID</th><th>Kategori ID</th></tr>";
    while($article = mysqli_fetch_assoc($articles)) {
        echo "<tr>";
        echo "<td>{$article['id_artikel']}</td>";
        echo "<td>" . substr($article['judul'], 0, 30) . "...</td>";
        echo "<td>{$article['status']}</td>";
        echo "<td>{$article['id_user']}</td>";
        echo "<td>{$article['id_kategori']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Belum ada artikel.";
}

mysqli_close($conn);
?>