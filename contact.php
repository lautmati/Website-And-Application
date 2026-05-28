<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../includes/header.php';
?>

<body>
    <?php include '../includes/navbar.php'; ?>

    <!-- Header Section -->
    <section class="bg-gray-900 text-white py-16 border-b-4 border-red-600 mt-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4 mb-4">
                <div class="h-12 w-1 bg-gradient-to-b from-red-600 to-red-700 rounded-full"></div>
                <h1 class="text-5xl font-black text-red-600">Contact Us</h1>
            </div>
            <p class="text-lg text-gray-300 ml-4 border-l-2 border-red-500 pl-4">Get in touch with the BDG Ultra 100 team</p>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="py-12 bg-gray-900">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <!-- Email -->
                <div class="bg-gray-800 border border-red-600/30 rounded-lg shadow-lg p-6 text-center hover:border-red-600/60 transition">
                    <div class="text-5xl text-red-600 mb-4"><i class="fas fa-envelope"></i></div>
                    <h3 class="text-xl font-bold text-red-500 mb-2">Email</h3>
                    <p class="text-gray-300">For general inquiries and support</p>
                    <a href="mailto:bdgexplorer.contact@gmail.com" class="text-red-400 font-bold mt-4 hover:text-red-300 transition">
                        bdgexplorer@gmail.com
                    </a>
                </div>

                <!-- Phone -->
                <div class="bg-gray-800 border border-red-600/30 rounded-lg shadow-lg p-6 text-center hover:border-red-600/60 transition">
                    <div class="text-5xl text-red-600 mb-4"><i class="fas fa-phone"></i></div>
                    <h3 class="text-xl font-bold text-red-500 mb-2">Phone</h3>
                    <p class="text-gray-300">Call us for urgent matters</p>
                    <a href="tel:+62812345678" class="text-red-400 font-bold mt-4 hover:text-red-300 transition">
                        +62 812-3456-7890
                    </a>
                </div>

                <!-- Location -->
                <div class="bg-gray-800 border border-red-600/30 rounded-lg shadow-lg p-6 text-center hover:border-red-600/60 transition">
                    <div class="text-5xl text-red-600 mb-4"><i class="fas fa-map-marker-alt"></i></div>
                    <h3 class="text-xl font-bold text-red-500 mb-2">Location</h3>
                    <p class="text-gray-300 mt-4">
                        Bandung, Jawa Barat<br>
                        Indonesia
                    </p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-gray-800 border border-red-600/30 rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-red-500 mb-6">Send us a Message</h2>

                <form action="submit-contact.php" method="POST">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-red-400 font-bold mb-2">Name</label>
                            <input type="text" name="name" class="w-full px-4 py-3 bg-gray-700 border border-red-600/30 text-white rounded-lg focus:outline-none focus:border-red-600 transition" required>
                        </div>

                        <div>
                            <label class="block text-red-400 font-bold mb-2">Email</label>
                            <input type="email" name="email" class="w-full px-4 py-3 bg-gray-700 border border-red-600/30 text-white rounded-lg focus:outline-none focus:border-red-600 transition" required>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-red-400 font-bold mb-2">Subject</label>
                        <input type="text" name="subject" class="w-full px-4 py-3 bg-gray-700 border border-red-600/30 text-white rounded-lg focus:outline-none focus:border-red-600 transition" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-red-400 font-bold mb-2">Message</label>
                        <textarea name="message" rows="6" class="w-full px-4 py-3 bg-gray-700 border border-red-600/30 text-white rounded-lg focus:outline-none focus:border-red-600 transition" required></textarea>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-gray-900 hover:from-red-700 hover:to-black text-white py-4 rounded-lg font-bold transition">
                        <i class="fas fa-paper-plane mr-2"></i> Send Message
                    </button>
                </form>
            </div>

            <!-- Social Media -->
            <div class="mt-12 bg-gray-800 border border-red-600/30 rounded-lg shadow-lg p-8 text-center">
                <h2 class="text-3xl font-bold text-red-500 mb-6">Follow Us</h2>
                <p class="text-gray-300 mb-6">Stay updated with the latest news and announcements</p>

                <div class="flex justify-center space-x-8">
                    <a href="https://instagram.com" target="_blank" class="text-gray-500 hover:text-red-500 transition">
                        <i class="fab fa-instagram text-5xl"></i>
                    </a>
                    <a href="https://youtube.com" target="_blank" class="text-gray-500 hover:text-red-600 transition">
                        <i class="fab fa-youtube text-5xl"></i>
                    </a>
                    <a href="https://tiktok.com" target="_blank" class="text-gray-500 hover:text-red-500 transition">
                        <i class="fab fa-tiktok text-5xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
