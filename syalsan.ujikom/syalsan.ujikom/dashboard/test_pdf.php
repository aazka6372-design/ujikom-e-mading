<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include 'pdf_generator.php';

echo "<h2>Test PDF Generator</h2>";

// Test generate users report
echo "<h3>Testing Users Report...</h3>";
$users_pdf = generatePDFReport('users', $conn);
if ($users_pdf) {
    echo "✅ Users PDF generated: <a href='../reports/$users_pdf' target='_blank'>$users_pdf</a><br>";
} else {
    echo "❌ Failed to generate users PDF<br>";
}

// Test generate articles report
echo "<h3>Testing Articles Report...</h3>";
$articles_pdf = generatePDFReport('articles', $conn);
if ($articles_pdf) {
    echo "✅ Articles PDF generated: <a href='../reports/$articles_pdf' target='_blank'>$articles_pdf</a><br>";
} else {
    echo "❌ Failed to generate articles PDF<br>";
}

// Test generate activities report
echo "<h3>Testing Activities Report...</h3>";
$activities_pdf = generatePDFReport('activities', $conn);
if ($activities_pdf) {
    echo "✅ Activities PDF generated: <a href='../reports/$activities_pdf' target='_blank'>$activities_pdf</a><br>";
} else {
    echo "❌ Failed to generate activities PDF<br>";
}

echo "<br><a href='view_reports.php'>View All Reports</a> | <a href='reports.php'>Back to Reports</a>";
?>