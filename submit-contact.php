<?php
session_start();

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    $_SESSION['error_message'] = 'Semua field harus diisi!';
    header('Location: contact.php');
    exit();
}

// Send email
$to = 'bdgexplorer.contact@gmail.com';
$headers = "From: " . htmlspecialchars($email) . "\r\n";
$headers .= "Reply-To: " . htmlspecialchars($email) . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$full_message = "Nama: " . htmlspecialchars($name) . "\r\n";
$full_message .= "Email: " . htmlspecialchars($email) . "\r\n\r\n";
$full_message .= "Pesan:\r\n" . htmlspecialchars($message);

if (mail($to, "BDG Ultra 100 - " . htmlspecialchars($subject), $full_message, $headers)) {
    $_SESSION['success_message'] = 'Pesan Anda telah terkirim! Kami akan segera membalas.';
} else {
    $_SESSION['error_message'] = 'Terjadi kesalahan saat mengirim pesan!';
}

header('Location: contact.php');
exit();
?>
