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
                <h1 class="text-5xl font-black text-red-600">Rules & Regulations</h1>
            </div>
            <p class="text-lg text-gray-300 ml-4 border-l-2 border-red-500 pl-4">Important information before you participate</p>
        </div>
    </section>

    <!-- Content -->
    <section class="py-12 bg-gray-900">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-800 border border-red-600/30 rounded-lg shadow-lg p-8 mb-8">
                <h2 class="text-3xl font-bold text-red-500 mb-6">General Rules</h2>

                <div class="space-y-6">
                    <div>
                        <h3 class="text-xl font-bold text-red-400 mb-3"><i class="fas fa-check-circle text-green-500 mr-2"></i> Eligibility</h3>
                        <ul class="list-disc list-inside text-gray-300 space-y-2">
                            <li>Must be 18 years old or above on race day</li>
                            <li>Medical clearance is required for participants over 40 years old</li>
                            <li>Must have trail running experience appropriate for chosen category</li>
                            <li>Physical fitness check-up is recommended</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-red-400 mb-3"><i class="fas fa-edit text-blue-400 mr-2"></i> Registration</h3>
                        <ul class="list-disc list-inside text-gray-300 space-y-2">
                            <li>Registration is open online through our website</li>
                            <li>Early bird discount applies for registrations before July 2026</li>
                            <li>Refund is available up to 2 weeks before race day</li>
                            <li>Non-refundable after 2 weeks before race day</li>
                            <li>You cannot change category after registration confirmation</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-red-400 mb-3"><i class="fas fa-mountain text-orange-500 mr-2"></i> Race Day Requirements</h3>
                        <ul class="list-disc list-inside text-gray-300 space-y-2">
                            <li>Bring valid ID and printed confirmation ticket</li>
                            <li>Arrive at least 1 hour before your category's start time</li>
                            <li>Wear proper trail running gear and shoes</li>
                            <li>Carry enough water and energy supplements</li>
                            <li>GPS watch or mobile phone with tracking app is recommended</li>
                            <li>Headlamp/flashlight for early morning or late evening categories</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-red-400 mb-3"><i class="fas fa-flag text-red-500 mr-2"></i> Safety & Disqualification</h3>
                        <ul class="list-disc list-inside text-gray-300 space-y-2">
                            <li>Follow all marked trails and route instructions</li>
                            <li>Respect all race marshals and medical staff</li>
                            <li>Cutting sections of the trail will result in disqualification</li>
                            <li>No littering - bring all trash with you</li>
                            <li>Runners exceeding time limits may be picked up by support vehicles</li>
                            <li>Abuse or disrespect towards staff will result in immediate disqualification</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-red-400 mb-3"><i class="fas fa-award text-purple-500 mr-2"></i> Finisher Requirements</h3>
                        <ul class="list-disc list-inside text-gray-300 space-y-2">
                            <li>Must complete the entire designated course</li>
                            <li>Must finish within the time limit for your category</li>
                            <li>Time limits vary by category - check category details</li>
                            <li>Participants finishing after time limit will not receive finisher medal</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-red-400 mb-3"><i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i> Liability & Insurance</h3>
                        <ul class="list-disc list-inside text-gray-300 space-y-2">
                            <li>BDG Explorer is not responsible for lost or damaged personal items</li>
                            <li>Participants race at their own risk</li>
                            <li>Participants must have their own personal insurance</li>
                            <li>Emergency medical services will be available along the course</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-gray-800 border-l-4 border-red-600 p-6 rounded">
                <h3 class="text-xl font-bold text-red-500 mb-2"><i class="fas fa-info-circle mr-2"></i> Important Notice</h3>
                <p class="text-gray-300">
                    By registering for BDG Ultra 100, you acknowledge that you have read and agree to all rules and regulations. 
                    You also understand the risks involved in trail running and accept all liability.
                </p>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
