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

// Ensure profile_photo column exists
$conn->query("ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) DEFAULT NULL");

// Get user info
$user_query = "SELECT name, email, phone, profile_photo FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_query);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $profile_photo = $user['profile_photo'];

    // Handle file upload
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $file_name = $_FILES['profile_photo']['name'];
        $file_tmp = $_FILES['profile_photo']['tmp_name'];
        $file_type = mime_content_type($file_tmp);
        $file_size = $_FILES['profile_photo']['size'];

        // Validation
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if (!in_array($file_type, $allowed_types)) {
            $error_message = 'Tipe file tidak didukung! Gunakan JPG, PNG, GIF, atau WebP.';
        } elseif ($file_size > $max_size) {
            $error_message = 'Ukuran file terlalu besar! Maksimal 5MB.';
        } else {
            $upload_dir = '../assets/images/profiles/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
            $new_filename = 'profile_' . $user_id . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $upload_path)) {
                $profile_photo = 'assets/images/profiles/' . $new_filename;
            } else {
                $error_message = 'Gagal mengupload file!';
            }
        }
    }

    if (empty($name)) {
        $error_message = 'Nama tidak boleh kosong!';
    } elseif (empty($error_message)) {
        $update_query = "UPDATE users SET name = ?, phone = ?, profile_photo = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("sssi", $name, $phone, $profile_photo, $user_id);

        if ($update_stmt->execute()) {
            $_SESSION['user_name'] = $name;
            $user['name'] = $name;
            $user['phone'] = $phone;
            $user['profile_photo'] = $profile_photo;
            $success_message = 'Profil berhasil diperbarui!';
        } else {
            $error_message = 'Terjadi kesalahan saat memperbarui profil!';
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<body class="profile-page bg-[#050505] text-white" style="overflow-x: hidden;">
    <?php include '../includes/navbar.php'; ?>

    <style>
        * { box-sizing: border-box; }
        body.profile-page { background: #050505; overflow-x: hidden; margin: 0; padding: 0; }
        body.profile-page nav { background: #070707 !important; border-bottom: 1px solid rgba(255,255,255,0.06); }
        .page-hero { background: radial-gradient(circle at top left, rgba(248,113,113,0.16), transparent 28%), linear-gradient(180deg, #111 0%, #090909 100%); border: 1px solid rgba(255,255,255,0.08); }
        .form-card { background: #101010; border: 1px solid rgba(255,255,255,0.1); }
        .form-input { background: #1a1a1a; border: 1px solid rgba(255,255,255,0.1); color: #fff; padding: 0.75rem 1rem; }
        .form-input:focus { outline: none; border-color: #ef4444; background: #1f1f1f; }
        .form-input:disabled { background: #0a0a0a; color: #888; }
        .form-label { color: #e5e7eb; font-weight: 600; }
        .accent-btn { background: linear-gradient(135deg, #ef4444, #b91c1c); color: #fff; transition: all 0.3s ease; }
        .accent-btn:hover { background: linear-gradient(135deg, #f87171, #dc2626); transform: translateY(-2px); }
        .secondary-btn { background: #1f2937; color: #e5e7eb; border: 1px solid #374151; transition: all 0.3s ease; }
        .secondary-btn:hover { background: #374151; }
        
        @media (max-width: 640px) {
            .text-3xl { font-size: 1.5rem !important; }
            .text-2xl { font-size: 1.25rem !important; }
            .gap-6 { gap: 1rem !important; }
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
                    <h1 class="text-2xl sm:text-3xl md:text-4xl font-black text-white break-words">Edit Profil</h1>
                    <p class="text-gray-300 text-xs sm:text-sm break-words">Perbarui informasi profil Anda di BDG Ultra 100</p>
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
                <form method="POST" action="" enctype="multipart/form-data" class="space-y-4 sm:space-y-6">
                    <!-- Profile Photo Section -->
                    <div class="flex flex-col items-center gap-4 pb-6 border-b border-gray-700">
                        <div class="relative">
                            <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-full bg-gradient-to-br from-red-600 to-gray-900 flex items-center justify-center overflow-hidden border-4 border-red-600">
                                <?php if ($user['profile_photo'] && file_exists('../' . $user['profile_photo'])): ?>
                                    <img src="/bdg_ultra/<?php echo htmlspecialchars($user['profile_photo']); ?>" alt="Profile Photo" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <i class="fas fa-user text-4xl sm:text-5xl text-gray-400"></i>
                                <?php endif; ?>
                            </div>
                            <label for="profile_photo" class="absolute bottom-0 right-0 bg-red-600 hover:bg-red-700 text-white p-2 rounded-full cursor-pointer transition">
                                <i class="fas fa-camera text-sm"></i>
                            </label>
                        </div>
                        <input type="file" id="profile_photo" name="profile_photo" accept="image/*" class="hidden" onchange="previewImage(this)">
                        <p class="text-gray-400 text-xs sm:text-sm text-center">Klik kamera untuk mengubah foto profil (Max 5MB)</p>
                    </div>

                    <div>
                        <label class="form-label block mb-2 text-xs sm:text-sm">Nama Lengkap</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" class="form-input w-full rounded-lg text-xs sm:text-sm" required>
                    </div>

                    <div>
                        <label class="form-label block mb-2 text-xs sm:text-sm">Email</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="form-input w-full rounded-lg text-xs sm:text-sm bg-[#0a0a0a]" disabled>
                        <p class="text-gray-400 text-xs mt-2">Email tidak dapat diubah</p>
                    </div>

                    <div>
                        <label class="form-label block mb-2 text-xs sm:text-sm">No. Telepon</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" class="form-input w-full rounded-lg text-xs sm:text-sm">
                    </div>

                    <button type="submit" class="accent-btn w-full py-2.5 sm:py-3 rounded-lg font-bold text-xs sm:text-sm mt-6 sm:mt-8">
                        Simpan Perubahan
                    </button>
                </form>
            </form-card>

            <script>
                function previewImage(input) {
                    if (input.files && input.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const profileDiv = input.parentElement.parentElement.querySelector('.w-24');
                            profileDiv.innerHTML = '<img src="' + e.target.result + '" alt="Preview" class="w-full h-full object-cover">';
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                }
            </script>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
