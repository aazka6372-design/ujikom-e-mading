<?php
echo "<h2>Fix Upload Directory</h2>";

$upload_dir = 'uploads/';

// Cek apakah folder uploads ada
if (!file_exists($upload_dir)) {
    echo "Creating uploads directory...<br>";
    if (mkdir($upload_dir, 0777, true)) {
        echo "✓ Uploads directory created successfully<br>";
    } else {
        echo "✗ Failed to create uploads directory<br>";
        exit;
    }
} else {
    echo "✓ Uploads directory already exists<br>";
}

// Set permission
if (chmod($upload_dir, 0777)) {
    echo "✓ Permissions set to 0777<br>";
} else {
    echo "✗ Failed to set permissions<br>";
}

// Test write permission
$test_file = $upload_dir . 'test.txt';
if (file_put_contents($test_file, 'test')) {
    echo "✓ Write permission test successful<br>";
    unlink($test_file); // Delete test file
} else {
    echo "✗ Write permission test failed<br>";
}

// Create .htaccess for security
$htaccess_content = "# Prevent direct access to PHP files\n<Files \"*.php\">\n    Order Deny,Allow\n    Deny from all\n</Files>\n\n# Allow only image files\n<FilesMatch \"\\.(jpg|jpeg|png|gif)$\">\n    Order Allow,Deny\n    Allow from all\n</FilesMatch>";

if (file_put_contents($upload_dir . '.htaccess', $htaccess_content)) {
    echo "✓ .htaccess file created for security<br>";
} else {
    echo "✗ Failed to create .htaccess file<br>";
}

echo "<br><strong>Upload directory setup complete!</strong><br>";
echo "<a href='dashboard/create_article.php'>Test Create Article</a> | ";
echo "<a href='dashboard/debug_upload.php'>Debug Upload</a>";
?>