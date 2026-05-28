<?php
session_start();
require_once '../config/database.php';

// Set headers untuk download CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=bdg_ultra_categories_' . date('Y-m-d') . '.csv');

// Create output stream
$output = fopen('php://output', 'w');

// Add UTF-8 BOM for Excel
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Add header
fputcsv($output, ['Kategori', 'Distance', 'Start Time', 'Duration', 'Elevation', 'Harga', 'Quota Total', 'Terdaftar', 'Kuota Tersisa', 'Persentase']);

// Get all categories
$query = "SELECT * FROM race_categories ORDER BY name ASC";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    $tersisa = $row['quota'] - $row['registered_count'];
    $persentase = round(($row['registered_count'] / $row['quota']) * 100, 2);
    
    fputcsv($output, [
        $row['name'],
        $row['distance'],
        $row['start_time'],
        $row['duration'],
        $row['elevation_gain'],
        'Rp ' . number_format($row['price'], 0, ',', '.'),
        $row['quota'],
        $row['registered_count'],
        $tersisa,
        $persentase . '%'
    ]);
}

fclose($output);
exit();
?>
