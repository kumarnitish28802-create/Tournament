<?php
/**
 * Booyah Esports — Bootstrap
 * Loads everything, starts the session, prepares storage and
 * runs the Coming Soon / Maintenance gate for public pages.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/defaults.php';
require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/jsonld.php';
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/render.php';
require_once __DIR__ . '/gate.php';
require_once __DIR__ . '/assets.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name('BOOYAHSESS');
    session_set_cookie_params(array(
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ));
    session_start();
}

/* Ensure runtime storage + folders exist */
if (!is_dir(BOOYAH_DATA)) {
    @mkdir(BOOYAH_DATA, 0755, true);
}
if (!is_dir(BOOYAH_UPLOADS)) {
    @mkdir(BOOYAH_UPLOADS, 0755, true);
}
booyah_settings();
booyah_admin_store(); // creates default credentials on first run
booyah_emit_binary_assets();

/* Security headers */
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');
