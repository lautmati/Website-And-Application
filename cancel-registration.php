<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Validate category
$valid_categories = ['13k', '27k', '42k', '70k', '100k', '161k'];

if (!in_array($category, $valid_categories)) {
    $_SESSION['error_message'] = 'Kategori tidak valid!';
    header('Location: my-registrations.php');
    exit();
}

// Delete registration
$table_name = 'race_' . $category;
$delete_query = "DELETE FROM $table_name WHERE user_id = ? LIMIT 1";
$delete_stmt = $conn->prepare($delete_query);
$delete_stmt->bind_param("i", $user_id);

if ($delete_stmt->execute()) {
    // Update race categories registered count
    $update_query = "UPDATE race_categories SET registered_count = registered_count - 1 WHERE registered_count > 0 AND LOWER(name) LIKE ?";
    $like_pattern = '%' . strtoupper($category) . '%';
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("s", $like_pattern);
    $update_stmt->execute();

    $_SESSION['success_message'] = 'Registrasi berhasil dibatalkan!';
} else {
    $_SESSION['error_message'] = 'Terjadi kesalahan saat membatalkan registrasi!';
}

header('Location: my-registrations.php');
exit();
?>
