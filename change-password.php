<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: ../auth/login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$error_message = '';
$success_message = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_password = isset($_POST['old_password']) ? $_POST['old_password'] : '';
    $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        $error_message = 'Semua field harus diisi!';
    } elseif ($new_password !== $confirm_password) {
        $error_message = 'Password baru tidak cocok!';
    } elseif (strlen($new_password) < 6) {
        $error_message = 'Password baru minimal 6 karakter!';
    } else {
        // Get current password hash
        $user_query = "SELECT password FROM users WHERE id = ?";
        $user_stmt = $conn->prepare($user_query);
        $user_stmt->bind_param("i", $user_id);
        $user_stmt->execute();
        $user_result = $user_stmt->get_result();
        $user = $user_result->fetch_assoc();

        if (!password_verify($old_password, $user['password'])) {
            $error_message = 'Password lama tidak benar!';
        } else {
            // Update password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_query = "UPDATE users SET password = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_query);
            $update_stmt->bind_param("si", $hashed_password, $user_id);

            if ($update_stmt->execute()) {
                $success_message = 'Password berhasil diubah!';
            } else {
                $error_message = 'Terjadi kesalahan saat mengubah password!';
            }
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<body class="password-page bg-[#050505] text-white" style="overflow-x: hidden;">
    <?php include '../includes/navbar.php'; ?>

    <style>
        * { box-sizing: border-box; }
        body.password-page { background: #050505; overflow-x: hidden; margin: 0; padding: 0; }
        body.password-page nav { background: #070707 !important; border-bottom: 1px solid rgba(255,255,255,0.06); }
        .page-hero { background: radial-gradient(circle at top left, rgba(248,113,113,0.16), transparent 28%), linear-gradient(180deg, #111 0%, #090909 100%); border: 1px solid rgba(255,255,255,0.08); }
        .form-card { background: #101010; border: 1px solid rgba(255,255,255,0.1); }
        .form-input { background: #1a1a1a; border: 1px solid rgba(255,255,255,0.1); color: #fff; padding: 0.75rem 1rem; }
        .form-input:focus { outline: none; border-color: #ef4444; background: #1f1f1f; }
        .form-label { color: #e5e7eb; font-weight: 600; }
        .accent-btn { background: linear-gradient(135deg, #ef4444, #b91c1c); color: #fff; transition: all 0.3s ease; }
        .accent-btn:hover { background: linear-gradient(135deg, #f87171, #dc2626); transform: translateY(-2px); }
        
        @media (max-width: 640px) {
            .text-3xl { font-size: 1.5rem !important; }
            .text-2xl { font-size: 1.25rem !important; }
            .p-8 { padding: 1rem !important; }
            .mb-6 { margin-bottom: 1rem !important; }
        }
    </style>

    <div class="w-screen min-h-screen overflow-x-hidden px-3 sm:px-4 md:px-6 lg:px-8 py-6 sm:py-8 md:py-10" style="background: #050505;">
        <div class="w-full max-w-2xl mx-auto space-y-6 sm:space-y-8">
            <a href="/bdg_ultra/dashboard/my-registrations.php" class="text-red-400 hover:text-red-300 font-semibold transition text-xs sm:text-sm inline-flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>

            <section class="page-hero rounded-2xl sm:rounded-3xl p-5 sm:p-8 lg:p-12 w-full">
                <div class="space-y-2 sm:space-y-3">
                    <span class="text-xs uppercase tracking-widest text-red-300 block">Pengaturan</span>
                    <h1 class="text-2xl sm:text-3xl md:text-4xl font-black text-white break-words">Ubah Password</h1>
                    <p class="text-gray-300 text-xs sm:text-sm break-words">Perbarui password akun Anda untuk keamanan yang lebih baik</p>
                </div>
            </section>

            <?php if ($error_message): ?>
            <div class="p-3 sm:p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-100 shadow-lg break-words text-xs sm:text-sm">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
            <?php endif; ?>

            <?php if ($success_message): ?>
            <div class="p-3 sm:p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-100 shadow-lg break-words text-xs sm:text-sm">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
            <?php endif; ?>

            <form-card class="form-card rounded-2xl sm:rounded-3xl p-5 sm:p-8 lg:p-12 w-full">
                <form method="POST" action="" class="space-y-4 sm:space-y-6">
                    <div>
                        <label class="form-label block mb-2 text-xs sm:text-sm">Password Lama</label>
                        <input type="password" name="old_password" class="form-input w-full rounded-lg text-xs sm:text-sm" required>
                    </div>

                    <div>
                        <label class="form-label block mb-2 text-xs sm:text-sm">Password Baru</label>
                        <input type="password" name="new_password" class="form-input w-full rounded-lg text-xs sm:text-sm" required>
                        <p class="text-gray-400 text-xs mt-2">Minimal 6 karakter</p>
                    </div>

                    <div>
                        <label class="form-label block mb-2 text-xs sm:text-sm">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" class="form-input w-full rounded-lg text-xs sm:text-sm" required>
                    </div>

                    <button type="submit" class="accent-btn w-full py-2.5 sm:py-3 rounded-lg font-bold text-xs sm:text-sm mt-6 sm:mt-8">
                        Ubah Password
                    </button>
                </form>
            </form-card>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
