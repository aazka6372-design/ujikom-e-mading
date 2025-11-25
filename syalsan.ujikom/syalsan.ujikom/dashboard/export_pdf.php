<?php
session_start();
include '../config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$type = $_GET['type'];
$title = '';

switch($type) {
    case 'users':
        $title = 'Laporan Data Users';
        $query = "SELECT id_user, nama, username, role, created_at FROM user ORDER BY created_at DESC";
        $headers = ['ID', 'Nama', 'Username', 'Role', 'Tanggal Daftar'];
        break;
        
    case 'articles':
        $title = 'Laporan Data Artikel';
        $query = "SELECT a.id_artikel, a.judul, u.nama as penulis, k.nama_kategori, a.status, a.created_at 
                  FROM artikel a 
                  JOIN user u ON a.id_user = u.id_user 
                  JOIN kategori k ON a.id_kategori = k.id_kategori 
                  ORDER BY a.created_at DESC";
        $headers = ['ID', 'Judul', 'Penulis', 'Kategori', 'Status', 'Tanggal Dibuat'];
        break;
        
    case 'activities':
        $title = 'Laporan Aktivitas User';
        $query = "SELECT l.id_log, u.nama, l.aksi, l.waktu 
                  FROM log_aktivitas l 
                  JOIN user u ON l.id_user = u.id_user 
                  ORDER BY l.waktu DESC LIMIT 50";
        $headers = ['ID', 'User', 'Aktivitas', 'Waktu'];
        break;
        
    default:
        header("Location: reports.php");
        exit();
}

$result = mysqli_query($conn, $query);

// Create simple PDF content using FPDF-like approach
class SimplePDF {
    private $content = '';
    
    public function __construct() {
        $this->content = "%PDF-1.4\n";
        $this->content .= "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $this->content .= "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
    }
    
    public function addPage($html) {
        // Convert HTML to simple text for PDF
        $text = strip_tags($html);
        $text = str_replace(['&nbsp;', '&amp;', '&lt;', '&gt;'], [' ', '&', '<', '>'], $text);
        
        $this->content .= "3 0 obj\n";
        $this->content .= "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R >>\n";
        $this->content .= "endobj\n";
        
        $stream = "BT /F1 12 Tf 50 750 Td (" . addslashes($text) . ") Tj ET";
        $this->content .= "4 0 obj\n";
        $this->content .= "<< /Length " . strlen($stream) . " >>\n";
        $this->content .= "stream\n" . $stream . "\nendstream\n";
        $this->content .= "endobj\n";
    }
    
    public function output($filename) {
        $this->content .= "xref\n0 5\n";
        $this->content .= "0000000000 65535 f \n";
        $this->content .= "0000000009 00000 n \n";
        $this->content .= "0000000074 00000 n \n";
        $this->content .= "0000000131 00000 n \n";
        $this->content .= "0000000214 00000 n \n";
        $this->content .= "trailer\n<< /Size 5 /Root 1 0 R >>\n";
        $this->content .= "startxref\n" . strlen($this->content) . "\n%%EOF";
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo $this->content;
    }
}

// Untuk sementara, gunakan HTML yang bisa di-print sebagai PDF
$html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>' . $title . '</title>';
$html .= '<style>body{font-family:Arial;font-size:12px;margin:20px;}table{width:100%;border-collapse:collapse;}th,td{border:1px solid #ddd;padding:8px;text-align:left;}th{background:#f5f5f5;}</style>';
$html .= '</head><body>';
$html .= '<h1 style="text-align:center;">' . $title . '</h1>';
$html .= '<p style="text-align:center;">Tanggal: ' . date('d/m/Y H:i:s') . '</p>';
$html .= '<table><thead><tr>';

foreach($headers as $header) {
    $html .= '<th>' . $header . '</th>';
}
$html .= '</tr></thead><tbody>';

while($row = mysqli_fetch_assoc($result)) {
    $html .= '<tr>';
    $values = array_values($row);
    foreach($values as $index => $value) {
        $html .= '<td>';
        if($index == count($values) - 1 && strtotime($value)) {
            $html .= date('d/m/Y H:i', strtotime($value));
        } elseif($type == 'articles' && $index == 1) {
            $html .= substr($value, 0, 40) . (strlen($value) > 40 ? '...' : '');
        } else {
            $html .= htmlspecialchars($value);
        }
        $html .= '</td>';
    }
    $html .= '</tr>';
}

$html .= '</tbody></table></body></html>';

// Output as HTML that can be printed to PDF
header('Content-Type: text/html; charset=utf-8');
echo $html;
echo '<script>window.onload=function(){window.print();setTimeout(function(){window.close();},1000);}</script>';
exit();
?>