<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/admin-ui.php';
booyah_require_admin();

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!booyah_csrf_valid()) {
        booyah_flash('err', 'Security check failed — please try again.');
        header('Location: /raj/account.php');
        exit;
    }

    if (isset($_POST['do_creds'])) {
        $curPass = (string) ($_POST['cur_pass'] ?? '');
        $newUser = trim((string) ($_POST['new_user'] ?? ''));
        $newPass = (string) ($_POST['new_pass'] ?? '');
        $newPass2 = (string) ($_POST['new_pass2'] ?? '');

        $store = booyah_admin_store();
        $overrideActive = defined('BOOYAH_ADMIN_PASS') && BOOYAH_ADMIN_PASS !== '';
        $curOk = $overrideActive
            ? hash_equals(BOOYAH_ADMIN_PASS, $curPass)
            : password_verify($curPass, $store['hash']);

        if (!$curOk) {
            $err = 'Current password is incorrect.';
        } elseif ($newUser === '' || strlen($newUser) < 3 || strlen($newUser) > 40) {
            $err = 'New username must be 3–40 characters.';
        } elseif (strlen($newPass) < 8) {
            $err = 'New password must be at least 8 characters.';
        } elseif ($newPass !== $newPass2) {
            $err = 'New passwords do not match.';
        } elseif ($overrideActive) {
            $err = 'Credentials are currently set in includes/config.php — remove BOOYAH_ADMIN_USER / BOOYAH_ADMIN_PASS there first, then change them here.';
        } else {
            booyah_admin_update_credentials($newUser, $newPass);
            booyah_flash('ok', 'Credentials updated. Use them the next time you log in.');
            header('Location: /raj/account.php');
            exit;
        }
    }
}

booyah_admin_frame('account', 'Account', 'Change admin username / password');
?>
<?php if ($err): ?><div class="notice notice--err"><?= booyah_icon('warning') ?><span><?= e($err) ?></span></div><?php endif; ?>

<section class="acard">
  <h3><?= booyah_icon('lock') ?>Change credentials</h3>
  <form method="post" action="">
    <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
    <input type="hidden" name="do_creds" value="1">
    <label class="fld"><span>Current password *</span><input class="ctl" type="password" name="cur_pass" required autocomplete="current-password"></label>
    <div class="grid2">
      <label class="fld"><span>New username *</span><input class="ctl" type="text" name="new_user" maxlength="40" required value="<?= e(booyah_admin_store()['user']) ?>"></label>
      <label class="fld"><span>New password * (min 8 chars)</span><input class="ctl" type="password" name="new_pass" required autocomplete="new-password"></label>
    </div>
    <label class="fld"><span>Repeat new password *</span><input class="ctl" type="password" name="new_pass2" required autocomplete="new-password"></label>
    <button class="btn btn--primary" type="submit"><?= booyah_icon('check') ?><span>Update Credentials</span></button>
    <p class="acard__note"><?= booyah_icon('shield') ?> Passwords are stored as bcrypt hashes — never in plain text. Sessions expire after 20 minutes of inactivity.</p>
  </form>
</section>
<?php booyah_admin_end(); ?>
