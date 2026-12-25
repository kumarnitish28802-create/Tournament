<?php
/**
 * Booyah Esports — Core Configuration
 * Edit the values below if needed. Everything else is controlled
 * from the Admin Panel at /raj/
 */

/* ---------- Debug mode (NEVER enable on live hosting) ---------- */
if (!defined('BOOYAH_DEBUG')) {
    define('BOOYAH_DEBUG', false);
}

/* ---------- Optional hard-coded admin override ----------
   Leave empty ('') to use the admin panel credentials (default:
   username "rajpapa" / the password you set). If you fill these in,
   they take priority over panel-stored credentials.                */
define('BOOYAH_ADMIN_USER', ''); // e.g. 'myadmin'
define('BOOYAH_ADMIN_PASS', ''); // e.g. 'MyStr0ngPass!'

/* ---------- Paths ---------- */
define('BOOYAH_ROOT', dirname(__DIR__));
define('BOOYAH_DATA', BOOYAH_ROOT . '/data');
define('BOOYAH_UPLOADS', BOOYAH_DATA . '/uploads');

/* ---------- Timezone ---------- */
date_default_timezone_set('Asia/Kolkata');

/* ---------- Error handling ---------- */
error_reporting(E_ALL);
ini_set('display_errors', BOOYAH_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
