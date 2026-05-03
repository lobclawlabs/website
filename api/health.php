<?php
/**
 * GET /api/health.php
 * Quick check that PHP + DB are working.
 * Visit https://lobclawlabs.xyz/api/health.php in browser.
 */

require_once __DIR__ . '/../config/helpers.php';
set_cors();

$checks = [
    'php' => phpversion(),
    'time' => date('c'),
    'db' => 'unknown',
];

try {
    $stmt = db()->query("SELECT 1");
    $checks['db'] = $stmt->fetch() ? 'connected' : 'no_response';
} catch (Exception $e) {
    $checks['db'] = 'error';
}

json_ok(['checks' => $checks]);
