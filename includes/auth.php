<?php
/**
 * Booyah Esports — Admin authentication
 * Sessions + hashed credentials + brute-force lockout + CSRF.
 */

function booyah_admin_store()
{
    $store = booyah_store_read('admin', array());
    if (empty($store['user']) || empty($store['hash'])) {
        // First run — create credentials from defaults / config overrides.
        $user = defined('BOOYAH_ADMIN_USER') && BOOYAH_ADMIN_USER !== '' ? BOOYAH_ADMIN_USER : 'rajpapa';
        $pass = defined('BOOYAH_ADMIN_PASS') && BOOYAH_ADMIN_PASS !== '' ? BOOYAH_ADMIN_PASS : '28@AbhiBeta';
        $store = array(
            'user'      => $user,
            'hash'      => password_hash($pass, PASSWORD_DEFAULT),
            'createdAt' => time(),
            'updatedAt' => time(),
        );
        booyah_store_write('admin', $store);
    }
    return $store;
}

function booyah_admin_logged_in()
{
    return !empty($_SESSION['booyah_admin']) && $_SESSION['booyah_admin'] === 'ok'
        && !empty($_SESSION['booyah_admin_at']) && (time() - (int) $_SESSION['booyah_admin_at']) < 7200; // 2h idle
}

function booyah_require_admin()
{
    if (!booyah_admin_logged_in()) {
        header('Location: ' . booyah_admin_base() . '/index.php');
        exit;
    }
    $_SESSION['booyah_admin_at'] = time(); // sliding expiration
}

function booyah_admin_base()
{
    // Works both at site root (/raj) and in subfolders (/sub/raj)
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $pos = strrpos($dir, '/raj');
    return $pos !== false ? substr($dir, 0, $pos + 4) : rtrim($dir, '/');
}

function booyah_login_rate_ok()
{
    $lockedUntil = isset($_SESSION['login_lock_until']) ? (int) $_SESSION['login_lock_until'] : 0;
    if ($lockedUntil && time() < $lockedUntil) {
        return false;
    }
    return true;
}

function booyah_login_fail()
{
    $_SESSION['login_fails'] = (isset($_SESSION['login_fails']) ? (int) $_SESSION['login_fails'] : 0) + 1;
    if ($_SESSION['login_fails'] >= 5) {
        $_SESSION['login_lock_until'] = time() + 600; // 10 minutes
        $_SESSION['login_fails'] = 0;
    }
}

function booyah_login_success()
{
    unset($_SESSION['login_fails'], $_SESSION['login_lock_until']);
    session_regenerate_id(true);
    $_SESSION['booyah_admin'] = 'ok';
    $_SESSION['booyah_admin_at'] = time();
}

function booyah_admin_logout()
{
    unset($_SESSION['booyah_admin'], $_SESSION['booyah_admin_at']);
}

/** Change credentials from the admin panel. */
function booyah_admin_update_credentials($user, $pass)
{
    $store = booyah_admin_store();
    $store['user'] = $user;
    $store['hash'] = password_hash($pass, PASSWORD_DEFAULT);
    $store['updatedAt'] = time();
    return booyah_store_write('admin', $store);
}
