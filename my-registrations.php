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
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Get user's registrations
$registrations = [];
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
    $query = "SELECT id, name, email, phone, bib_number, status, registration_date FROM race_" . $cat . " WHERE user_id = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $reg = $result->fetch_assoc();
        $registrations[$cat] = $reg;
    }
}
?>
<?php include '../includes/header.php'; ?>

<body class="registrations-page bg-[#050505] text-white" style="overflow-x: hidden;">
    <?php include '../includes/navbar.php'; ?>

    <style>
        @import url('/bdg_ultra/assets/css/animations.css');
    </style>

    <style>
        * { box-sizing: border-box; }
        body.registrations-page { background: #050505; overflow-x: hidden; margin: 0; padding: 0; }
        body.registrations-page nav { background: #070707 !important; border-bottom: 1px solid rgba(255,255,255,0.06); }
        body.registrations-page nav a { color: #e5e7eb !important; }
        body.registrations-page nav a:hover { color: #f87171 !important; }
        .page-hero { background: radial-gradient(circle at top left, rgba(248,113,113,0.16), transparent 28%), linear-gradient(180deg, #111 0%, #090909 100%); border: 1px solid rgba(255,255,255,0.08); }
        .stat-card { background: linear-gradient(135deg, rgba(248,113,113,0.1), rgba(0,0,0,0.2)); border: 1px solid rgba(248,113,113,0.2); }
        .stat-card:hover { border-color: rgba(248,113,113,0.4); }
        .info-card { background: #101010; border: 1px solid rgba(255,255,255,0.1); }
        .table-header { background: linear-gradient(90deg, #ef4444 0%, #b91c1c 100%); }
        .table-row { border-bottom: 1px solid rgba(255,255,255,0.08); }
        .table-row:hover { background: rgba(248,113,113,0.05); }
        .accent-btn { background: linear-gradient(135deg, #ef4444, #b91c1c); color: #fff; transition: all 0.3s ease; }
        .accent-btn:hover { background: linear-gradient(135deg, #f87171, #dc2626); transform: translateY(-2px); }
        .secondary-btn { background: #1f2937; color: #fff; border: 1px solid #374151; }
        .secondary-btn:hover { background: #374151; }
        
        @media (max-width: 640px) {
            .text-4xl { font-size: 1.5rem !important; }
            .text-3xl { font-size: 1.25rem !important; }
            .text-2xl { font-size: 1.125rem !important; }
            .text-xl { font-size: 1rem !important; }
            .gap-6 { gap: 1rem !important; }
            .p-8 { padding: 1rem !important; }
            .p-6 { padding: 1rem !important; }
            .mb-8 { margin-bottom: 1.5rem !important; }
            .mb-6 { margin-bottom: 1rem !important; }
            .px-6 { padding-left: 1rem !important; padding-right: 1rem !important; }
            .py-4 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
            table { font-size: 0.875rem !important; }
        }
    </style>

    <div class="w-screen min-h-screen overflow-x-hidden px-3 sm:px-4 md:px-6 lg:px-8 py-6 sm:py-8 md:py-10" style="background: #050505;">
        <div class="w-full max-w-7xl mx-auto space-y-6 sm:space-y-8">
            <!-- Header -->
            <section class="page-hero rounded-2xl sm:rounded-3xl p-5 sm:p-8 lg:p-12 w-full" data-fade-up>
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                    <div class="space-y-2 sm:space-y-3">
                        <span class="text-xs uppercase tracking-widest text-red-300 block">Dashboard</span>
                        <h1 class="text-2xl sm:text-3xl md:text-4xl font-black text-white break-words">Registrasi Saya</h1>
                        <p class="text-gray-300 text-xs sm:text-sm break-words">Kelola dan pantau semua pendaftaran race Anda di BDG Ultra 100</p>
                    </div>
                    <a href="/bdg_ultra/dashboard/register-race.php" class="accent-btn px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-bold text-xs sm:text-sm inline-flex items-center justify-center whitespace-nowrap">
                        <i class="fas fa-plus mr-2"></i> Daftar Baru
                    </a>
                </div>
            </section>

            <!-- User Info Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-6" data-stagger>
                <div class="stat-card rounded-2xl p-4 sm:p-6" data-card>
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="text-red-400 text-2xl sm:text-3xl">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-xs text-gray-400 uppercase tracking-wide">Nama</h3>
                            <p class="text-base sm:text-lg font-bold text-white break-words"><?php echo htmlspecialchars($user_name); ?></p>
                        </div>
                    </div>
                </div>

                <div class="stat-card rounded-2xl p-4 sm:p-6" data-card>
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="text-red-400 text-2xl sm:text-3xl">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-xs text-gray-400 uppercase tracking-wide">Email</h3>
                            <p class="text-sm sm:text-base font-bold text-white break-all"><?php echo htmlspecialchars($user_email); ?></p>
                        </div>
                    </div>
                </div>

                <div class="stat-card rounded-2xl p-4 sm:p-6" data-card>
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="text-red-400 text-2xl sm:text-3xl">
                            <i class="fas fa-running"></i>
                        </div>
                        <div>
                            <h3 class="text-xs text-gray-400 uppercase tracking-wide">Total Registrasi</h3>
                            <p class="text-2xl sm:text-3xl font-bold text-red-300"><?php echo count($registrations); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Info Banner -->
            <?php 
            $confirmed_regs = array_filter($registrations, function($reg) { return $reg['status'] === 'confirmed'; });
            $pending_regs = array_filter($registrations, function($reg) { return $reg['status'] === 'registered'; });
            ?>
            <?php if (!empty($confirmed_regs)): ?>
            <div class="bg-gradient-to-r from-green-600/20 to-emerald-600/20 border border-green-500/30 rounded-2xl p-4 sm:p-6 mt-6">
                <div class="flex items-start gap-4">
                    <div class="text-green-400 text-2xl sm:text-3xl flex-shrink-0">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-bold text-green-300 mb-1">✓ Anda Sudah Di Entry List!</h3>
                        <p class="text-xs sm:text-sm text-green-200">
                            <?php echo count($confirmed_regs); ?> pendaftaran Anda telah dikonfirmasi dan muncul di Entry List resmi BDG Ultra 100. Selamat! Anda siap untuk berkompetisi.
                            <a href="/bdg_ultra/pages/entry-list.php" class="text-green-100 hover:text-white font-bold underline ml-1">Lihat Entry List →</a>
                        </p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($pending_regs)): ?>
            <div class="bg-gradient-to-r from-blue-600/20 to-cyan-600/20 border border-blue-500/30 rounded-2xl p-4 sm:p-6 mt-3">
                <div class="flex items-start gap-4">
                    <div class="text-blue-400 text-2xl sm:text-3xl flex-shrink-0">
                        <i class="fas fa-hourglass-end"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-bold text-blue-300 mb-1">⏳ Menunggu Konfirmasi</h3>
                        <p class="text-xs sm:text-sm text-blue-200">
                            <?php echo count($pending_regs); ?> pendaftaran Anda sedang dalam proses verifikasi (payment & qualification). Anda akan diberitahu segera setelah status berubah menjadi confirmed dan masuk ke Entry List.
                        </p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Registrations Section -->
            <?php if (empty($registrations)): ?>
            <div class="info-card rounded-2xl sm:rounded-3xl p-8 sm:p-12 text-center">
                <div class="text-5xl sm:text-6xl text-gray-600 mb-4">
                    <i class="fas fa-inbox"></i>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold text-white mb-2 break-words">Belum Ada Registrasi</h2>
                <p class="text-gray-400 text-sm sm:text-base mb-6 break-words">Anda belum terdaftar di kategori apapun. Segera daftar untuk mengikuti BDG Ultra 100!</p>
                <a href="/bdg_ultra/dashboard/register-race.php" class="accent-btn inline-block px-6 py-3 rounded-lg font-bold text-xs sm:text-sm">
                    <i class="fas fa-arrow-right mr-2"></i> Daftar Sekarang
                </a>
            </div>
            <?php else: ?>
            <div class="info-card rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl">
                <div class="table-header px-4 sm:px-8 py-4 sm:py-6">
                    <h2 class="text-lg sm:text-2xl font-bold text-white">Pendaftaran Race Anda</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs sm:text-sm">
                        <thead class="bg-[#0a0a0a] border-b border-white/10">
                            <tr>
                                <th class="px-3 sm:px-6 py-3 sm:py-4 text-left font-bold text-red-300 uppercase tracking-wider">Kategori</th>
                                <th class="px-3 sm:px-6 py-3 sm:py-4 text-left font-bold text-red-300 uppercase tracking-wider">Peserta</th>
                                <th class="px-3 sm:px-6 py-3 sm:py-4 text-left font-bold text-red-300 uppercase tracking-wider">BIB</th>
                                <th class="px-3 sm:px-6 py-3 sm:py-4 text-left font-bold text-red-300 uppercase tracking-wider">Status</th>
                                <th class="px-3 sm:px-6 py-3 sm:py-4 text-left font-bold text-red-300 uppercase tracking-wider hidden sm:table-cell">Tanggal</th>
                                <th class="px-3 sm:px-6 py-3 sm:py-4 text-center font-bold text-red-300 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registrations as $cat => $reg): ?>
                            <tr class="table-row hover:bg-[#1a1a1a] transition">
                                <td class="px-3 sm:px-6 py-3 sm:py-4">
                                    <div class="font-bold text-white break-words"><?php echo htmlspecialchars($category_names[$cat]); ?></div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 sm:py-4">
                                    <div class="font-semibold text-white break-words"><?php echo htmlspecialchars($reg['name']); ?></div>
                                    <div class="text-xs text-gray-400 break-all"><?php echo htmlspecialchars($reg['email']); ?></div>
                                    <?php if (!empty($reg['phone'])): ?>
                                    <div class="text-xs text-gray-400 break-all"><?php echo htmlspecialchars($reg['phone']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 sm:px-6 py-3 sm:py-4">
                                    <span class="font-mono font-bold text-red-300 break-words"><?php echo htmlspecialchars($reg['bib_number']); ?></span>
                                </td>
                                <td class="px-3 sm:px-6 py-3 sm:py-4">
                                    <span class="inline-block px-2 sm:px-3 py-1 rounded text-xs font-bold <?php echo $reg['status'] === 'registered' ? 'bg-blue-500/20 text-blue-300 border border-blue-500/30' : ($reg['status'] === 'confirmed' ? 'bg-green-500/20 text-green-300 border border-green-500/30' : 'bg-red-500/20 text-red-300 border border-red-500/30'); ?> whitespace-nowrap">
                                        <?php 
                                        if ($reg['status'] === 'registered') {
                                            echo '⏳ Pending';
                                        } elseif ($reg['status'] === 'confirmed') {
                                            echo '✓ In Entry List';
                                        } else {
                                            echo '✕ Cancelled';
                                        }
                                        ?>
                                    </span>
                                </td>
                                <td class="px-3 sm:px-6 py-3 sm:py-4 text-gray-400 hidden sm:table-cell whitespace-nowrap">
                                    <?php echo date('d/m/Y H:i', strtotime($reg['registration_date'])); ?>
                                </td>
                                <td class="px-3 sm:px-6 py-3 sm:py-4 text-center">
                                    <a href="/bdg_ultra/dashboard/cancel-registration.php?category=<?php echo $cat; ?>" class="text-red-400 hover:text-red-300 font-semibold transition text-xs break-words" onclick="return confirm('Apakah Anda yakin ingin membatalkan registrasi ini?');">
                                        Batalkan
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- Account Settings -->
            <div class="info-card rounded-2xl sm:rounded-3xl p-5 sm:p-8">
                <h2 class="text-lg sm:text-2xl font-bold text-white mb-4 sm:mb-6 break-words">Pengaturan Akun</h2>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                    <a href="/bdg_ultra/dashboard/edit-profile.php" class="secondary-btn px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-gray-600 transition font-bold text-xs sm:text-sm inline-flex items-center justify-center">
                        <i class="fas fa-edit mr-2"></i> Edit Profil
                    </a>
                    <a href="/bdg_ultra/dashboard/change-password.php" class="secondary-btn px-4 sm:px-6 py-2 sm:py-3 rounded-lg hover:bg-gray-600 transition font-bold text-xs sm:text-sm inline-flex items-center justify-center">
                        <i class="fas fa-key mr-2"></i> Ubah Password
                    </a>
                    <a href="/bdg_ultra/auth/logout.php" class="accent-btn px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-bold text-xs sm:text-sm inline-flex items-center justify-center" onclick="return confirm('Apakah Anda yakin ingin logout?');">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
