<?php
// Application Configuration
define('APP_NAME', 'BDG Ultra 100');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/bdg_ultra');

// Database Settings
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bdg_ultra');

// Race Event Details
define('EVENT_NAME', 'Bandung Ultra 100');
define('EVENT_DATE', '2026-08-28');
define('EVENT_LOCATION', 'Bandung, Jawa Barat, Indonesia');
define('EVENT_ORGANIZER', 'BDG Explorer');

// Categories
define('CATEGORIES', [
    '13k' => [
        'name' => '13K - Sukawana Trail Run',
        'distance' => '13 KM',
        'price' => 250000,
        'start_time' => '06:00 WIB',
        'duration' => '4 Hours',
        'elevation' => '+720 M',
        'quota' => 500
    ],
    '27k' => [
        'name' => '27K - Jayagiri Trail Run',
        'distance' => '27 KM',
        'price' => 350000,
        'start_time' => '05:30 WIB',
        'duration' => '8 Hours',
        'elevation' => '+1,390 M',
        'quota' => 400
    ],
    '42k' => [
        'name' => '42K - Dayang Sumbi Marathon',
        'distance' => '42 KM',
        'price' => 450000,
        'start_time' => '01:00 WIB',
        'duration' => '14 Hours',
        'elevation' => '+2,640 M',
        'quota' => 300
    ],
    '70k' => [
        'name' => '70K - Sri Ajnyana Ultra Trail',
        'distance' => '70 KM',
        'price' => 550000,
        'start_time' => '05:15 WIB',
        'duration' => '19 Hours',
        'elevation' => '+3,490 M',
        'quota' => 200
    ],
    '100k' => [
        'name' => '100K - Bujangga Manik Ultra Trail',
        'distance' => '100 KM',
        'price' => 650000,
        'start_time' => '05:00 WIB',
        'duration' => '33 Hours',
        'elevation' => '+6,610 M',
        'quota' => 150
    ],
    '161k' => [
        'name' => '161K - Sangkuriang Ultra Trail',
        'distance' => '161 KM',
        'price' => 750000,
        'start_time' => '19:00 WIB',
        'duration' => '45 Hours',
        'elevation' => '+9,637 M',
        'quota' => 100
    ]
]);

// Email Configuration
define('ADMIN_EMAIL', 'bdgexplorer.contact@gmail.com');
define('NOREPLY_EMAIL', 'noreply@bdgexplorer.com');

// Session Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour

// Password Policy
define('MIN_PASSWORD_LENGTH', 6);
define('MAX_PASSWORD_LENGTH', 128);

// File Upload
define('MAX_UPLOAD_SIZE', 5242880); // 5MB
define('ALLOWED_UPLOAD_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'pdf']);

?>
