<?php
session_start();
require_once '../config/database.php';

// Set headers untuk download CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=bdg_ultra_users_' . date('Y-m-d') . '.csv');

// Create output stream
$output = fopen('php://output', 'w');

// Add UTF-8 BOM for Excel
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Add header
fputcsv($output, ['ID', 'Nama', 'Email', 'Telepon', 'Provider', 'Terdaftar Pada']);

// Get all users
$query = "SELECT id, name, email, phone, auth_provider, created_at FROM users ORDER BY created_at DESC";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['id'],
        $row['name'],
        $row['email'],
        $row['phone'],
        $row['auth_provider'],
        date('d/m/Y H:i', strtotime($row['created_at']))
    ]);
}

fclose($output);
exit();
?>
