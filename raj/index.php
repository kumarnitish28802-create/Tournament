<?php
/**
 * Admin — Login
 * rajpapa / your password (defaults). Brute-force lockout: 5 tries → 10 min.
 */
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/admin-ui.php';

if (booyah_admin_logged_in()) {
    header('Location: /raj/dashboard.php');
    exit;
}

$err = '';
$lockedFor = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lockedUntil = isset($_SESSION['login_lock_until']) ? (int) $_SESSION['login_lock_until'] : 0;
    if ($lockedUntil && time() < $lockedUntil) {
        $lockedFor = $lockedUntil - time();
    } elseif (!booyah_csrf_valid()) {
        $err = 'Security check failed — please try again.';
    } else {
        $user = trim((string) ($_POST['username'] ?? ''));
        $pass = (string) ($_POST['password'] ?? '');
        $store = booyah_admin_store();

        // config.php overrides take priority when filled
        $okUser = (defined('BOOYAH_ADMIN_USER') && BOOYAH_ADMIN_USER !== '')
            ? hash_equals(BOOYAH_ADMIN_USER, $user)
            : hash_equals($store['user'], $user);
        $okPass = (defined('BOOYAH_ADMIN_PASS') && BOOYAH_ADMIN_PASS !== '')
            ? hash_equals(BOOYAH_ADMIN_PASS, $pass)
            : password_verify($pass, $store['hash']);

        if ($okUser && $okPass) {
            booyah_login_success();
            header('Location: /raj/dashboard.php');
            exit;
        }
        booyah_login_fail();
        $fails = (int) ($_SESSION['login_fails'] ?? 0);
        $lockedUntil = (int) ($_SESSION['login_lock_until'] ?? 0);
        if ($lockedUntil && time() < $lockedUntil) {
            $lockedFor = $lockedUntil - time();
        } else {
            $err = 'Invalid username or password. Attempt ' . $fails . ' of 5.';
        }
    }
}

booyah_admin_head('Login');
?>
<div class="login">
  <div class="login__rings" aria-hidden="true"><i></i><i></i><i></i></div>
  <form class="login__card" method="post" action="" autocomplete="off">
    <img class="login__logo" src="/assets/img/logo.svg" alt="Booyah Esports" width="80" height="80">
    <h1 class="login__t">BOOYAH <span class="grad">ADMIN</span></h1>
    <p class="login__s">Restricted Area — Authorised Staff Only</p>
    <?php if ($lockedFor > 0): ?>
    <div class="login__err"><?= booyah_icon('warning') ?> Too many attempts. Locked for <?= (int) ceil($lockedFor / 60) ?> minute(s).</div>
    <?php elseif ($err): ?>
    <div class="login__err"><?= booyah_icon('warning') ?> <?= e($err) ?></div>
    <?php endif; ?>
    <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
    <label class="fld">
      <span>Username</span>
      <input class="ctl" type="text" name="username" required autofocus spellcheck="false" placeholder="Enter username">
    </label>
    <label class="fld">
      <span>Password</span>
      <span class="pwd">
        <input class="ctl" type="password" name="password" id="pwd" required placeholder="Enter password">
        <button type="button" class="pwd__eye" id="pwdEye" aria-label="Show password"><?= booyah_icon('eye') ?></button>
      </span>
    </label>
    <button class="btn btn--primary btn--lg btn--block" type="submit"><?= booyah_icon('lock') ?><span>Unlock Panel</span></button>
    <p class="login__hint">Sessions expire after 20 minutes of inactivity. All activity is logged.</p>
  </form>
</div>
<script src="/assets/js/admin.js?v=1.0.0" defer></script>
</body></html>
