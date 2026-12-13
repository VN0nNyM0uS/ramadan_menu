<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';
mb_internal_encoding('UTF-8');
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');
try { start_session(); db(); }
catch (Throwable $e) {
    http_response_code(500);
    exit('<!doctype html><meta charset="utf-8"><body style="font-family:sans-serif;max-width:560px;margin:60px auto;padding:0 20px"><h2>Database not connected</h2><p>Open <b>includes/config.php</b> and check the database name, username and password from Hostinger. Also make sure you imported <b>roadha-database.sql</b>.</p></body>');
}
