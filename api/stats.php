<?php
/**
 * GET /api/stats.php
 * 
 * Returns dynamic counter buat landing page:
 * - ais_built_today (e.g., "/182 AIS BUILT TODAY")
 * - total_ais_built (e.g., "935+ AIs and counting")
 * - builders_online (e.g., "312 BUILDERS ONLINE")
 * - waitlist_count (real count dari DB)
 * 
 * Counter manual (ais_built_today, total_ais_built, builders_online) 
 * dari settings table. Update kapan aja via SQL:
 *   UPDATE settings SET value='1247' WHERE key_name='total_ais_built';
 */

require_once __DIR__ . '/../config/helpers.php';
set_cors();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_error('Method not allowed', 405);
}

check_rate_limit('stats', LIMIT_GENERAL);

try {
    $settings = get_settings_bulk(['ais_built_today', 'total_ais_built', 'builders_online']);
    
    $db = db();
    $stmt = $db->query("SELECT COUNT(*) AS c FROM waitlist");
    $waitlist_count = (int)$stmt->fetch()['c'];
    
    json_ok([
        'ais_built_today' => (int)($settings['ais_built_today'] ?? 0),
        'total_ais_built' => (int)($settings['total_ais_built'] ?? 0),
        'builders_online' => (int)($settings['builders_online'] ?? 0),
        'waitlist_count' => $waitlist_count,
    ]);
    
} catch (PDOException $e) {
    error_log('Stats fetch error: ' . $e->getMessage());
    json_ok([
        'ais_built_today' => 182,
        'total_ais_built' => 935,
        'builders_online' => 312,
        'waitlist_count' => 0,
    ]);
}
