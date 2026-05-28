<?php
/**
 * Helper Functions for BDG Ultra 100
 */

/**
 * Format Indonesian Currency
 */
function formatCurrency($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Format Date (Indonesia)
 */
function formatDate($date, $format = 'd/m/Y') {
    return date($format, strtotime($date));
}

/**
 * Format Date Time (Indonesia)
 */
function formatDateTime($date) {
    return date('d/m/Y H:i', strtotime($date));
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Sanitize Input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate Email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate Phone (Indonesia)
 */
function validatePhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return preg_match('/^(\+62|62|0)[0-9]{9,12}$/', $phone);
}

/**
 * Generate BIB Number
 */
function generateBibNumber($category, $number) {
    $cat_prefix = strtoupper(str_replace('k', '', $category));
    return $cat_prefix . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
}

/**
 * Get Category Label
 */
function getCategoryLabel($category) {
    $labels = [
        '13k' => '13K',
        '27k' => '27K',
        '42k' => '42K',
        '70k' => '70K',
        '100k' => '100K',
        '161k' => '161K'
    ];
    
    return $labels[$category] ?? 'Unknown';
}

/**
 * Get Category Name
 */
function getCategoryName($category) {
    $names = [
        '13k' => '13K - Sukawana Trail Run',
        '27k' => '27K - Jayagiri Trail Run',
        '42k' => '42K - Dayang Sumbi Marathon',
        '70k' => '70K - Sri Ajnyana Ultra Trail',
        '100k' => '100K - Bujangga Manik Ultra Trail',
        '161k' => '161K - Sangkuriang Ultra Trail'
    ];
    
    return $names[$category] ?? 'Unknown Category';
}

/**
 * Check if category is valid
 */
function isValidCategory($category) {
    $valid_categories = ['13k', '27k', '42k', '70k', '100k', '161k'];
    return in_array($category, $valid_categories);
}

/**
 * Get percentage
 */
function getPercentage($part, $whole) {
    if ($whole == 0) return 0;
    return round(($part / $whole) * 100, 2);
}

/**
 * Set Flash Message
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_message_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

/**
 * Get Flash Message
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_message_type'] ?? 'info';
        $message = $_SESSION['flash_message'];
        
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_message_type']);
        
        return [
            'type' => $type,
            'message' => $message
        ];
    }
    
    return null;
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

/**
 * Log Activity
 */
function logActivity($user_id, $activity, $conn) {
    $query = "INSERT INTO activities (user_id, activity, created_at) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("is", $user_id, $activity);
    return $stmt->execute();
}

?>
