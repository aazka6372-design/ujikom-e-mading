<?php
function generatePDFReport($type, $conn) {
    $data = [];
    $title = '';
    $filename = '';
    
    switch($type) {
        case 'users':
            $title = 'Laporan Data Users';
            $filename = 'users_report_' . date('Y-m-d_H-i-s') . '.pdf';
            $query = "SELECT id_user, nama, username, role, created_at FROM user ORDER BY created_at DESC";
            $headers = ['ID', 'Nama', 'Username', 'Role', 'Tanggal Daftar'];
            break;
            
        case 'articles':
            $title = 'Laporan Data Artikel';
            $filename = 'articles_report_' . date('Y-m-d_H-i-s') . '.pdf';
            $query = "SELECT a.id_artikel, a.judul, u.nama as penulis, k.nama_kategori, a.status, a.created_at 
                      FROM artikel a 
                      JOIN user u ON a.id_user = u.id_user 
                      JOIN kategori k ON a.id_kategori = k.id_kategori 
                      ORDER BY a.created_at DESC";
            $headers = ['ID', 'Judul', 'Penulis', 'Kategori', 'Status', 'Tanggal Dibuat'];
            break;
            
        case 'activities':
            $title = 'Laporan Aktivitas User';
            $filename = 'activities_report_' . date('Y-m-d_H-i-s') . '.pdf';
            $query = "SELECT l.id_log, u.nama, l.aksi, l.waktu 
                      FROM log_aktivitas l 
                      JOIN user u ON l.id_user = u.id_user 
                      ORDER BY l.waktu DESC LIMIT 50";
            $headers = ['ID', 'User', 'Aktivitas', 'Waktu'];
            break;
            
        default:
            return false;
    }
    
    $result = mysqli_query($conn, $query);
    if (!$result) return false;
    
    // Create CSV content instead of HTML for now
    $csv_content = '';
    
    // Add headers
    $csv_content .= implode(',', $headers) . "\n";
    
    // Add data
    while($row = mysqli_fetch_assoc($result)) {
        $values = array_values($row);
        foreach($values as $index => $value) {
            if($index == count($values) - 1 && strtotime($value)) {
                $values[$index] = date('d/m/Y H:i', strtotime($value));
            } elseif($type == 'articles' && $index == 1) {
                $values[$index] = substr($value, 0, 40) . (strlen($value) > 40 ? '...' : '');
            } else {
                $values[$index] = str_replace(',', ';', $value);
            }
        }
        $csv_content .= implode(',', $values) . "\n";
    }
    
    // Save to file
    $filepath = '../reports/' . str_replace('.pdf', '.csv', $filename);
    
    // Create reports directory if it doesn't exist
    if (!file_exists('../reports/')) {
        mkdir('../reports/', 0777, true);
    }
    
    file_put_contents($filepath, $csv_content);
    
    return str_replace('.pdf', '.csv', $filename);
}

function autoGenerateReports($conn) {
    $reports = ['users', 'articles', 'activities'];
    $generated = [];
    
    foreach($reports as $type) {
        $filename = generatePDFReport($type, $conn);
        if($filename) {
            $generated[] = $filename;
        }
    }
    
    return $generated;
}
?>