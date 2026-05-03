<?php
/**
 * POST /api/waitlist.php
 * 
 * Body: { "email": "user@example.com", "wallet": "Solana...", "hp": "" }
 * Response: { "ok": true, "message": "..." }
 */

require_once __DIR__ . '/../config/helpers.php';
set_cors();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_error('Method not allowed', 405);
}

check_rate_limit('waitlist', LIMIT_WAITLIST);

$body = get_json_body();
$email = trim(strtolower($body['email'] ?? ''));
$wallet = trim($body['wallet'] ?? '');
$source = trim($body['source'] ?? 'landing');
$honeypot = trim($body['hp'] ?? '');  // anti-bot honeypot field (must be empty)

// Honeypot check: real user ga akan fill hidden field ini
if ($honeypot !== '') {
    // Silently fake success buat confuse bot
    json_ok(['message' => "You're on the list."]);
}

// Validate email
if (!is_valid_email($email)) {
    json_error('Please enter a valid email address.');
}

// Validate wallet (optional)
if ($wallet !== '' && !is_valid_solana_wallet($wallet)) {
    json_error('Invalid Solana wallet address.');
}

// Sanitize source
$source = preg_match('/^[a-z0-9_-]{1,50}$/', $source) ? $source : 'landing';

try {
    $db = db();
    
    // Cek email udah ada atau belum
    $stmt = $db->prepare("SELECT id, wallet FROM waitlist WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Udah ada di list. Kalo user kasih wallet baru tapi sebelumnya ga ada, update.
        if ($wallet && !$existing['wallet']) {
            $stmt = $db->prepare("UPDATE waitlist SET wallet = ? WHERE id = ?");
            $stmt->execute([$wallet, $existing['id']]);
            json_ok(['message' => "You're already on the list. Wallet linked!"]);
        }
        json_ok(['message' => "You're already on the list."]);
    }
    
    // Insert new
    $stmt = $db->prepare(
        "INSERT INTO waitlist (email, wallet, source, ip, user_agent) 
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $email,
        $wallet ?: null,
        $source,
        client_ip(),
        substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500),
    ]);
    
    log_stat('waitlist_signup', $source);
    
    json_ok([
        'message' => $wallet 
            ? "You're in. Wallet linked. We'll notify you at launch." 
            : "You're in. We'll notify you at launch.",
    ]);
    
} catch (PDOException $e) {
    error_log('Waitlist insert error: ' . $e->getMessage());
    json_error('Something went wrong. Try again.', 500);
}
