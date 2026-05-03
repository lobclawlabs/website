<?php
/**
 * GET /api/ca.php
 * 
 * Returns: { "ok": true, "ca": "...", "status": "pre_launch|live", "pumpfun_url": "...", ... }
 * 
 * Ini launch-day magic endpoint.
 * Update DB sekali, semua page (landing + whitepaper) auto-sync.
 * 
 * Buat go live, update settings table:
 *   UPDATE settings SET value='YOUR_CA' WHERE key_name='ca_address';
 *   UPDATE settings SET value='live' WHERE key_name='ca_status';
 *   UPDATE settings SET value='https://pump.fun/coin/YOUR_CA' WHERE key_name='pumpfun_url';
 */

require_once __DIR__ . '/../config/helpers.php';
set_cors();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_error('Method not allowed', 405);
}

try {
    $settings = get_settings_bulk([
        'ca_address',
        'ca_status',
        'pumpfun_url',
        'launch_date_utc',
    ]);
    
    json_ok([
        'ca' => $settings['ca_address'] ?? 'TBA',
        'status' => $settings['ca_status'] ?? 'pre_launch',
        'pumpfun_url' => $settings['pumpfun_url'] ?? 'https://pump.fun',
        'launch_date_utc' => $settings['launch_date_utc'] ?? '2026-05-05T20:00:00Z',
        'is_live' => ($settings['ca_status'] ?? '') === 'live',
    ]);
    
} catch (PDOException $e) {
    error_log('CA fetch error: ' . $e->getMessage());
    // Fallback: jangan pernah breakin page
    json_ok([
        'ca' => 'TBA',
        'status' => 'pre_launch',
        'pumpfun_url' => 'https://pump.fun',
        'launch_date_utc' => '2026-05-05T20:00:00Z',
        'is_live' => false,
    ]);
}
