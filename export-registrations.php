<?php
session_start();
require_once '../config/database.php';

// Set headers untuk download CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=bdg_ultra_registrations_' . date('Y-m-d') . '.csv');

// Create output stream
$output = fopen('php://output', 'w');

// Add UTF-8 BOM for Excel
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Add header
fputcsv($output, ['Kategori', 'User ID', 'Nama Peserta', 'Email', 'Telepon', 'Nomor BIB', 'Status', 'Terdaftar Pada']);

// Get all registrations
$categories_list = ['13k', '27k', '42k', '70k', '100k', '161k'];
$category_names = [
    '13k' => '13K - Sukawana Trail Run',
    '27k' => '27K - Jayagiri Trail Run',
    '42k' => '42K - Dayang Sumbi Marathon',
    '70k' => '70K - Sri Ajnyana Ultra Trail',
    '100k' => '100K - Bujangga Manik Ultra Trail',
    '161k' => '161K - Sangkuriang Ultra Trail'
];

foreach ($categories_list as $cat) {
    $query = "SELECT user_id, name, email, phone, bib_number, status, registration_date 
              FROM race_" . $cat . " 
              ORDER BY registration_date DESC";
    
    $result = $conn->query($query);
    
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $category_names[$cat],
            $row['user_id'],
            $row['name'],
            $row['email'],
            $row['phone'],
            $row['bib_number'],
            ucfirst($row['status']),
            date('d/m/Y H:i', strtotime($row['registration_date']))
        ]);
    }
}

fclose($output);
exit();
?>
