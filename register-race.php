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
$user_name = $_SESSION['user_name'] ?? 'User';
$error_message = '';
$success_message = '';

// Handle race registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_race') {
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';

    if (empty($category)) {
        $error_message = 'Pilih kategori race terlebih dahulu!';
    } else {
        $valid_categories = ['13k', '27k', '42k', '70k', '100k', '161k'];
        
        if (!in_array($category, $valid_categories)) {
            $error_message = 'Kategori tidak valid!';
        } else {
            $table_name = 'race_' . $category;

            // Check if user already registered
            $check_query = "SELECT id FROM $table_name WHERE user_id = ? LIMIT 1";
            $check_stmt = $conn->prepare($check_query);
            if (!$check_stmt) {
                $error_message = 'Database error: ' . htmlspecialchars($conn->error);
            } else {
                $check_stmt->bind_param("i", $user_id);
                $check_stmt->execute();
                $check_result = $check_stmt->get_result();

                if ($check_result->num_rows > 0) {
                    $error_message = 'Anda sudah terdaftar di kategori ini!';
                } else {
                    // Get next bib number
                    $bib_query = "SELECT MAX(CAST(SUBSTRING(bib_number, 4) AS UNSIGNED)) as last_bib FROM $table_name";
                    $bib_result = $conn->query($bib_query);
                    $bib_row = $bib_result->fetch_assoc();
                    $next_bib = (intval($bib_row['last_bib'] ?? 0)) + 1;
                    $bib_number = strtoupper(str_replace('k', '', $category)) . '-' . str_pad($next_bib, 4, '0', STR_PAD_LEFT);

                    // Insert registration
                    $insert_query = "INSERT INTO $table_name (user_id, name, email, phone, bib_number, status) VALUES (?, ?, ?, ?, ?, 'registered')";
                    $insert_stmt = $conn->prepare($insert_query);
                    if (!$insert_stmt) {
                        $error_message = 'Database error: ' . htmlspecialchars($conn->error);
                    } else {
                        $user_email = $_SESSION['user_email'] ?? '';
                        
                        // Get user phone
                        $phone_query = "SELECT phone FROM users WHERE id = ? LIMIT 1";
                        $phone_stmt = $conn->prepare($phone_query);
                        $phone_stmt->bind_param("i", $user_id);
                        $phone_stmt->execute();
                        $phone_result = $phone_stmt->get_result();
                        $phone_data = $phone_result->fetch_assoc();
                        $user_phone = $phone_data['phone'] ?? '';
                        
                        $insert_stmt->bind_param("issss", $user_id, $user_name, $user_email, $user_phone, $bib_number);

                        if ($insert_stmt->execute()) {
                            // Update race categories count
                            $update_query = "UPDATE race_categories SET registered_count = registered_count + 1 WHERE LOWER(name) LIKE ? LIMIT 1";
                            $like_pattern = '%' . strtoupper($category) . '%';
                            $update_stmt = $conn->prepare($update_query);
                            if ($update_stmt) {
                                $update_stmt->bind_param("s", $like_pattern);
                                $update_stmt->execute();
                            }
                            $success_message = 'Pendaftaran berhasil! Nomor BIB Anda: ' . htmlspecialchars($bib_number);
                        } else {
                            $error_message = 'Terjadi kesalahan saat mendaftar: ' . htmlspecialchars($insert_stmt->error);
                        }
                    }
                }
                $check_stmt->close();
            }
        }
    }
}

// Get user registrations
$registrations = [];
$categories_list = ['13k', '27k', '42k', '70k', '100k', '161k'];

foreach ($categories_list as $cat) {
    $query = "SELECT id, bib_number, name, email, phone, status, registration_date FROM race_" . $cat . " WHERE user_id = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $reg = $result->fetch_assoc();
            $registrations[$cat] = $reg;
        }
        $stmt->close();
    }
}

// Get all categories
$categories_query = "SELECT id, name, distance, description, start_time, duration, elevation_gain, price, quota, registered_count FROM race_categories ORDER BY name ASC";
$categories_result = $conn->query($categories_query);
$categories = [];
if ($categories_result) {
    while ($row = $categories_result->fetch_assoc()) {
        $categories[] = $row;
    }
}
?>
<?php include '../includes/header.php'; ?>

<body class="register-page bg-[#050505] text-white" style="overflow-x: hidden;">
    <?php include '../includes/navbar.php'; ?>

    <style>
        * { box-sizing: border-box; }
        body.register-page { background: #050505; overflow-x: hidden; margin: 0; padding: 0; }
        body.register-page nav { background: #070707 !important; box-shadow: 0 18px 40px rgba(0,0,0,0.45); border-bottom: 1px solid rgba(255,255,255,0.06); }
        body.register-page nav a { color: #e5e7eb !important; word-break: break-word; }
        body.register-page nav a:hover { color: #f87171 !important; }
        body.register-page nav .bg-red-700 { background-color: #ef4444 !important; }
        body.register-page nav button { word-break: break-word; }
        .page-hero { background: radial-gradient(circle at top left, rgba(248,113,113,0.16), transparent 28%), linear-gradient(180deg, #111 0%, #090909 100%); border:1px solid rgba(255,255,255,0.08); box-shadow: 0 30px 80px rgba(0,0,0,0.45); }
        .accent-btn { background: linear-gradient(135deg,#ef4444,#b91c1c); color:#fff; transition: all 0.3s ease; font-size: inherit; word-break: break-word; }
        .accent-btn:hover:not(:disabled) { background: linear-gradient(135deg,#f87171,#dc2626); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(248,113,113,0.3); }
        .accent-btn:disabled { opacity: 0.55; cursor: not-allowed; }
        .status-chip { background: rgba(248,113,113,0.12); color:#fca5a5; border:1px solid rgba(248,113,113,0.28); white-space: nowrap; }
        .card-info { word-break: break-word; }
        .info-label { display: inline-block; font-weight: 600; }
        .info-value { word-break: break-all; }
        
        @media (max-width: 640px) {
            .page-hero { border-radius: 0.75rem; padding: 1.25rem; }
            .text-4xl { font-size: 1.5rem !important; }
            .text-3xl { font-size: 1.25rem !important; }
            .text-2xl { font-size: 1.125rem !important; }
            .text-xl { font-size: 1rem !important; }
            .text-lg { font-size: 0.875rem !important; }
            .gap-8 { gap: 1rem !important; }
            .gap-6 { gap: 1rem !important; }
            .p-8 { padding: 1rem !important; }
            .p-6 { padding: 1rem !important; }
            .py-3 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
            .mb-6 { margin-bottom: 1rem !important; }
            .mb-8 { margin-bottom: 1.5rem !important; }
            h1 { font-size: 1.5rem !important; }
            h2 { font-size: 1.25rem !important; }
        }
        
        @media (max-width: 480px) {
            .text-3xl { font-size: 1rem !important; }
            .text-2xl { font-size: 0.875rem !important; }
            .space-y-3 > * + * { margin-top: 0.5rem !important; }
        }
    </style>

    <div class="w-screen min-h-screen overflow-x-hidden px-3 sm:px-4 md:px-6 lg:px-8 py-6 sm:py-8 md:py-10" style="background: #050505;">
        <div class="w-full max-w-7xl mx-auto space-y-6 sm:space-y-8 md:space-y-10">
            <section class="page-hero rounded-2xl sm:rounded-3xl p-5 sm:p-8 lg:p-12 w-full">
                <div class="space-y-3 sm:space-y-4 md:space-y-6 max-w-3xl">
                    <span class="text-xs uppercase tracking-widest text-red-300 block">Dashboard</span>
                    <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-black text-white mb-2 break-words">Daftar Race</h1>
                    <p class="text-gray-300 text-xs sm:text-sm md:text-base lg:text-lg leading-relaxed break-words">Selamat datang <?php echo htmlspecialchars($user_name); ?>! Pilih kategori race yang ingin Anda ikuti dan amankan nomor BIB Anda untuk Bandung Ultra 100.</p>
                </div>
            </section>

            <?php if (!empty($error_message)): ?>
            <div class="w-full p-3 sm:p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-100 shadow-lg break-words text-xs sm:text-sm" role="alert">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($success_message)): ?>
            <div class="w-full p-3 sm:p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-100 shadow-lg break-words text-xs sm:text-sm" role="status">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($registrations)): ?>
            <div class="w-full bg-[#111] border border-white/10 rounded-2xl sm:rounded-3xl shadow-2xl p-5 sm:p-8">
                <h2 class="text-xl sm:text-2xl font-bold text-white mb-4 sm:mb-6 break-words">Registrasi Anda</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 md:gap-6">
                    <?php foreach ($registrations as $cat => $reg): ?>
                    <div class="bg-[#101010] border border-white/10 rounded-lg sm:rounded-2xl p-3 sm:p-4 md:p-6 w-full overflow-hidden">
                        <h3 class="text-base sm:text-lg md:text-xl font-bold text-red-300 mb-2 sm:mb-3 break-words"><?php echo strtoupper($cat); ?></h3>
                        <div class="space-y-1 sm:space-y-2 text-xs sm:text-sm text-gray-300">
                            <div class="break-words card-info"><span class="info-label">Peserta:</span> <span class="info-value"><?php echo htmlspecialchars($reg['name'] ?? ''); ?></span></div>
                            <div class="break-words card-info"><span class="info-label">Email:</span> <span class="info-value"><?php echo htmlspecialchars($reg['email'] ?? ''); ?></span></div>
                            <?php if (!empty($reg['phone'])): ?>
                            <div class="break-words card-info"><span class="info-label">Telepon:</span> <span class="info-value"><?php echo htmlspecialchars($reg['phone']); ?></span></div>
                            <?php endif; ?>
                            <div class="break-words card-info"><span class="info-label">BIB:</span> <span class="font-mono info-value"><?php echo htmlspecialchars($reg['bib_number'] ?? ''); ?></span></div>
                            <div class="break-words card-info"><span class="info-label">Status:</span> <span class="text-red-300 font-bold"><?php echo ucfirst($reg['status'] ?? 'unknown'); ?></span></div>
                            <div class="break-words card-info"><span class="info-label">Daftar:</span> <?php echo date('d/m/Y H:i', strtotime($reg['registration_date'])); ?></div>
                        </div>
                        <a href="/bdg_ultra/dashboard/cancel-registration.php?category=<?php echo urlencode($cat); ?>" class="block mt-3 sm:mt-4 text-center text-red-400 hover:text-red-300 font-semibold transition text-xs sm:text-sm underline">
                            Batalkan
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="w-full bg-[#111] border border-white/10 rounded-2xl sm:rounded-3xl shadow-2xl p-5 sm:p-8">
                <h2 class="text-xl sm:text-2xl font-bold text-white mb-4 sm:mb-6 break-words">Pilih Kategori</h2>

                <?php if (empty($categories)): ?>
                <div class="text-center text-gray-400 py-8">
                    <p>Tidak ada kategori race yang tersedia.</p>
                </div>
                <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 md:gap-6 lg:gap-8 w-full">
                    <?php foreach ($categories as $category): 
                        $cat_key = str_replace('K', 'k', strtolower(str_replace(' ', '', substr($category['name'], 0, 3))));
                        $is_registered = isset($registrations[$cat_key]);
                        $remaining_quota = max(0, intval($category['quota'] ?? 0) - intval($category['registered_count'] ?? 0));
                        $is_full = $remaining_quota <= 0;
                    ?>
                    <div class="w-full bg-[#101010] border border-white/10 rounded-lg sm:rounded-2xl p-3 sm:p-4 md:p-6 hover:border-red-500 transition overflow-hidden flex flex-col <?php echo $is_registered ? 'opacity-50 pointer-events-none' : 'cursor-pointer'; ?>">
                        <h3 class="text-lg sm:text-2xl md:text-3xl font-bold text-red-300 mb-1 sm:mb-2 break-words"><?php echo htmlspecialchars($category['distance']); ?></h3>
                        <h4 class="text-sm sm:text-base md:text-lg font-semibold text-white mb-2 sm:mb-3 break-words"><?php echo htmlspecialchars($category['name']); ?></h4>
                        
                        <p class="text-xs sm:text-sm text-gray-300 mb-3 sm:mb-4 break-words line-clamp-2"><?php echo htmlspecialchars($category['description']); ?></p>

                        <div class="space-y-1 sm:space-y-2 mb-3 sm:mb-4 text-xs sm:text-sm text-gray-300">
                            <div class="flex justify-between gap-2 min-w-0">
                                <span class="flex-shrink-0">Start:</span>
                                <span class="text-right break-words"><?php echo htmlspecialchars($category['start_time']); ?> WIB</span>
                            </div>
                            <div class="flex justify-between gap-2 min-w-0">
                                <span class="flex-shrink-0">Duration:</span>
                                <span class="text-right break-words"><?php echo htmlspecialchars($category['duration']); ?></span>
                            </div>
                            <div class="flex justify-between gap-2 min-w-0">
                                <span class="flex-shrink-0">Elevation:</span>
                                <span class="text-right break-words"><?php echo htmlspecialchars($category['elevation_gain']); ?></span>
                            </div>
                            <div class="flex justify-between gap-2 min-w-0 pt-2 border-t border-gray-800">
                                <span class="flex-shrink-0">Quota:</span>
                                <span class="text-right font-semibold"><?php echo $remaining_quota; ?> / <?php echo $category['quota']; ?></span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-3 sm:mb-4 mt-auto">
                            <span class="text-base sm:text-lg md:text-2xl font-bold text-red-300 break-words">Rp <?php echo number_format($category['price'], 0, ',', '.'); ?></span>
                            <?php if ($is_registered): ?>
                                <span class="text-red-300 font-bold text-xs">Terdaftar</span>
                            <?php endif; ?>
                        </div>

                        <?php if (!$is_registered): ?>
                        <form method="POST" action="" class="w-full">
                            <input type="hidden" name="action" value="register_race">
                            <input type="hidden" name="category" value="<?php echo htmlspecialchars($cat_key); ?>">
                            <button type="submit" class="accent-btn w-full py-2 sm:py-2.5 md:py-3 px-3 sm:px-4 rounded-lg font-bold text-xs sm:text-sm" <?php echo $is_full ? 'disabled' : ''; ?>>
                                <?php echo $is_full ? 'PENUH' : 'DAFTAR'; ?>
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
