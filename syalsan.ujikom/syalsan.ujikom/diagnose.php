<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Diagnosa Masalah E-Salsan</h1>";
echo "<style>body{font-family:Arial;padding:20px;} .success{color:green;} .error{color:red;} .warning{color:orange;}</style>";

// 1. Cek PHP Version
echo "<h2>1. PHP Version</h2>";
echo "<p class='success'>PHP Version: " . phpversion() . "</p>";

// 2. Cek koneksi database
echo "<h2>2. Database Connection</h2>";
try {
    include 'config.php';
    if($conn) {
        echo "<p class='success'>✓ Database connection successful</p>";
        
        // Test query
        $result = mysqli_query($conn, "SHOW TABLES");
        if($result) {
            echo "<p class='success'>✓ Database queries working</p>";
            echo "<p>Tables found:</p><ul>";
            while($row = mysqli_fetch_array($result)) {
                echo "<li>" . $row[0] . "</li>";
            }
            echo "</ul>";
        }
    } else {
        echo "<p class='error'>✗ Database connection failed</p>";
    }
} catch(Exception $e) {
    echo "<p class='error'>✗ Database error: " . $e->getMessage() . "</p>";
}

// 3. Cek file-file penting
echo "<h2>3. File Check</h2>";
$important_files = [
    'login.php',
    'index.php', 
    'config.php',
    'partials/header.php',
    'partials/footer.php'
];

foreach($important_files as $file) {
    if(file_exists($file)) {
        echo "<p class='success'>✓ $file exists</p>";
    } else {
        echo "<p class='error'>✗ $file missing</p>";
    }
}

// 4. Cek folder uploads
echo "<h2>4. Folder Permissions</h2>";
if(is_dir('uploads')) {
    if(is_writable('uploads')) {
        echo "<p class='success'>✓ uploads folder writable</p>";
    } else {
        echo "<p class='warning'>⚠ uploads folder not writable</p>";
    }
} else {
    echo "<p class='warning'>⚠ uploads folder doesn't exist</p>";
}

// 5. Test session
echo "<h2>5. Session Test</h2>";
session_start();
if(session_status() == PHP_SESSION_ACTIVE) {
    echo "<p class='success'>✓ Sessions working</p>";
} else {
    echo "<p class='error'>✗ Sessions not working</p>";
}

// 6. Test include header
echo "<h2>6. Header Include Test</h2>";
try {
    ob_start();
    include 'partials/header.php';
    $header = ob_get_clean();
    echo "<p class='success'>✓ Header included successfully</p>";
} catch(Exception $e) {
    echo "<p class='error'>✗ Header include failed: " . $e->getMessage() . "</p>";
}

// 7. Test direct access
echo "<h2>7. Direct Access Links</h2>";
echo "<p><a href='login.php' target='_blank'>Test Login Page</a></p>";
echo "<p><a href='index.php' target='_blank'>Test Index Page</a></p>";
echo "<p><a href='register.php' target='_blank'>Test Register Page</a></p>";

// 8. Server info
echo "<h2>8. Server Information</h2>";
echo "<p>Server: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p>Current Directory: " . __DIR__ . "</p>";

// 9. Error log check
echo "<h2>9. Recent PHP Errors</h2>";
$error_log = ini_get('error_log');
if($error_log && file_exists($error_log)) {
    $errors = file_get_contents($error_log);
    $recent_errors = array_slice(explode("\n", $errors), -10);
    echo "<pre>" . implode("\n", $recent_errors) . "</pre>";
} else {
    echo "<p>No error log found or configured</p>";
}

echo "<hr>";
echo "<h2>Kemungkinan Solusi:</h2>";
echo "<ol>";
echo "<li>Pastikan XAMPP Apache dan MySQL sudah running</li>";
echo "<li>Akses melalui: <strong>http://localhost/syalsan.ujikom/login.php</strong></li>";
echo "<li>Cek apakah ada error di browser console (F12)</li>";
echo "<li>Pastikan database e_salsan sudah dibuat</li>";
echo "<li>Cek file .htaccess jika ada</li>";
echo "</ol>";
?>