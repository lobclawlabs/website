<?php
/**
 * LOBCLAW LABS — API Helpers
 * Shared utilities untuk semua endpoint.
 */

require_once __DIR__ . '/db.php';

// =====================================================
// CORS HEADERS
// =====================================================
function set_cors() {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if (in_array($origin, ALLOWED_ORIGINS, true)) {
        header("Access-Control-Allow-Origin: $origin");
    } else {
        header("Access-Control-Allow-Origin: https://lobclawlabs.xyz");
    }
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Accept");
    header("Access-Control-Max-Age: 3600");
    
    // Handle preflight
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}

// =====================================================
// JSON RESPONSE
// =====================================================
function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_ok($data = []) {
    json_response(array_merge(['ok' => true], $data));
}

function json_error($msg, $status = 400) {
    json_response(['ok' => false, 'error' => $msg], $status);
}

// =====================================================
// JSON BODY PARSER
// =====================================================
function get_json_body() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

// =====================================================
// CLIENT IP
// =====================================================
function client_ip() {
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = explode(',', $_SERVER[$key])[0];
            return trim($ip);
        }
    }
    return '0.0.0.0';
}

// =====================================================
// RATE LIMIT (per IP, per endpoint)
// =====================================================
function check_rate_limit($endpoint, $limit_per_hour) {
    $ip = client_ip();
    $db = db();
    
    // Cleanup old records (1% chance, biar ga overhead)
    if (mt_rand(1, 100) === 1) {
        $db->exec("DELETE FROM rate_limit WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 HOUR)");
    }
    
    $stmt = $db->prepare(
        "SELECT COUNT(*) AS c FROM rate_limit 
         WHERE ip = ? AND endpoint = ? 
         AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)"
    );
    $stmt->execute([$ip, $endpoint]);
    $count = (int)$stmt->fetch()['c'];
    
    if ($count >= $limit_per_hour) {
        json_error('Too many requests. Try again later.', 429);
    }
    
    $stmt = $db->prepare("INSERT INTO rate_limit (ip, endpoint) VALUES (?, ?)");
    $stmt->execute([$ip, $endpoint]);
}

// =====================================================
// EMAIL VALIDATION
// =====================================================
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false 
        && strlen($email) <= 255;
}

// =====================================================
// SOLANA WALLET ADDRESS VALIDATION
// Solana addresses are base58, 32-44 chars
// =====================================================
function is_valid_solana_wallet($wallet) {
    if (!$wallet) return true;  // optional field
    return preg_match('/^[1-9A-HJ-NP-Za-km-z]{32,44}$/', $wallet) === 1;
}

// =====================================================
// LOG STATS EVENT (non-blocking)
// =====================================================
function log_stat($event, $page = null) {
    if (!LOG_STATS) return;
    try {
        $db = db();
        $stmt = $db->prepare(
            "INSERT INTO stats_log (event, page, ip, referer) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            substr($event, 0, 50),
            $page ? substr($page, 0, 100) : null,
            client_ip(),
            isset($_SERVER['HTTP_REFERER']) ? substr($_SERVER['HTTP_REFERER'], 0, 500) : null,
        ]);
    } catch (Exception $e) {
        error_log('log_stat failed: ' . $e->getMessage());
    }
}

// =====================================================
// GET / SET SETTINGS
// =====================================================
function get_setting($key, $default = null) {
    $stmt = db()->prepare("SELECT value FROM settings WHERE key_name = ? LIMIT 1");
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['value'] : $default;
}

function get_settings_bulk(array $keys) {
    if (empty($keys)) return [];
    $placeholders = implode(',', array_fill(0, count($keys), '?'));
    $stmt = db()->prepare("SELECT key_name, value FROM settings WHERE key_name IN ($placeholders)");
    $stmt->execute($keys);
    $out = [];
    foreach ($stmt->fetchAll() as $row) {
        $out[$row['key_name']] = $row['value'];
    }
    return $out;
}
