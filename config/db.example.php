<?php
/**
 * LOBCLAW LABS — Database Configuration EXAMPLE
 * 
 * Copy this file to `db.php` and fill in your credentials.
 * NEVER commit `db.php` with real credentials to git.
 */

// =====================================================
// DB CREDENTIALS — fill these in
// =====================================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');
define('DB_CHARSET', 'utf8mb4');

// =====================================================
// CORS — domains allowed to call your API
// =====================================================
define('ALLOWED_ORIGINS', [
    'https://lobclawlabs.xyz',
    'https://www.lobclawlabs.xyz',
    'http://localhost',
    'http://127.0.0.1:5500',
]);

// =====================================================
// RATE LIMITS (per IP, per hour)
// =====================================================
define('LIMIT_WAITLIST', 5);
define('LIMIT_GENERAL', 60);

// =====================================================
// FEATURE FLAGS
// =====================================================
define('REQUIRE_WALLET_SIG', false);
define('LOG_STATS', true);

// =====================================================
// PDO CONNECTION
// =====================================================
function db() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            error_log('DB connection failed: ' . $e->getMessage());
            echo json_encode(['ok' => false, 'error' => 'Database unavailable']);
            exit;
        }
    }
    return $pdo;
}
