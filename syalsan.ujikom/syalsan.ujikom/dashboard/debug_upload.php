<?php
session_start();
include '../config.php';

echo "<h2>Debug Upload Artikel</h2>";

// Cek session
echo "<h3>1. Session Check:</h3>";
if (isset($_SESSION['logged_in'])) {
    echo "✓ User logged in: " . $_SESSION['nama'] . " (Role: " . $_SESSION['role'] . ")<br>";
    echo "✓ User ID: " . $_SESSION['user_id'] . "<br>";
} else {
    echo "✗ User not logged in<br>";
}

// Cek database connection
echo "<h3>2. Database Connection:</h3>";
if ($conn) {
    echo "✓ Database connected<br>";
} else {
    echo "✗ Database connection failed: " . mysqli_connect_error() . "<br>";
}

// Cek tabel kategori
echo "<h3>3. Categories Check:</h3>";
$categories = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
if ($categories && mysqli_num_rows($categories) > 0) {
    echo "✓ Categories found: " . mysqli_num_rows($categories) . "<br>";
    while($cat = mysqli_fetch_assoc($categories)) {
        echo "- " . $cat['nama_kategori'] . " (ID: " . $cat['id_kategori'] . ")<br>";
    }
} else {
    echo "✗ No categories found or query failed<br>";
    if (!$categories) {
        echo "Query error: " . mysqli_error($conn) . "<br>";
    }
}

// Cek folder uploads
echo "<h3>4. Upload Directory Check:</h3>";
$upload_dir = '../uploads/';
if (file_exists($upload_dir)) {
    echo "✓ Upload directory exists<br>";
    if (is_writable($upload_dir)) {
        echo "✓ Upload directory is writable<br>";
    } else {
        echo "✗ Upload directory is not writable<br>";
    }
} else {
    echo "✗ Upload directory does not exist<br>";
    echo "Attempting to create directory...<br>";
    if (mkdir($upload_dir, 0777, true)) {
        echo "✓ Upload directory created successfully<br>";
    } else {
        echo "✗ Failed to create upload directory<br>";
    }
}

// Cek PHP upload settings
echo "<h3>5. PHP Upload Settings:</h3>";
echo "file_uploads: " . (ini_get('file_uploads') ? 'ON' : 'OFF') . "<br>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "max_file_uploads: " . ini_get('max_file_uploads') . "<br>";

// Test form submission
if ($_POST) {
    echo "<h3>6. Form Submission Test:</h3>";
    echo "POST data received:<br>";
    print_r($_POST);
    
    if ($_FILES) {
        echo "<br>FILES data received:<br>";
        print_r($_FILES);
    }
    
    // Test database insert
    if (isset($_POST['test_insert'])) {
        $judul = "Test Artikel " . date('Y-m-d H:i:s');
        $isi = "Ini adalah test artikel untuk debug";
        $kategori = 1; // Assuming category 1 exists
        $user_id = $_SESSION['user_id'] ?? 1;
        $tanggal = date('Y-m-d');
        
        $query = "INSERT INTO artikel (judul, isi, tanggal, id_user, id_kategori, status) 
                  VALUES ('$judul', '$isi', '$tanggal', $user_id, $kategori, 'draft')";
        
        if (mysqli_query($conn, $query)) {
            echo "✓ Test article inserted successfully<br>";
        } else {
            echo "✗ Failed to insert test article: " . mysqli_error($conn) . "<br>";
        }
    }
}
?>

<h3>7. Test Form:</h3>
<form method="POST" enctype="multipart/form-data">
    <p>
        <label>Test Insert Article:</label><br>
        <button type="submit" name="test_insert">Insert Test Article</button>
    </p>
    
    <p>
        <label>Test File Upload:</label><br>
        <input type="file" name="test_file" accept="image/*">
    </p>
    
    <p>
        <button type="submit" name="test_form">Test Form Submission</button>
    </p>
</form>

<p><a href="create_article.php">← Back to Create Article</a></p>