<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/admin-ui.php';
booyah_require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!booyah_csrf_valid()) {
        booyah_flash('err', 'Security check failed — please try again.');
        header('Location: /raj/modes.php');
        exit;
    }

    $new = array();

    /* Coming Soon */
    $new['comingSoon']['enabled'] = !empty($_POST['cs_enabled']);
    $new['comingSoon']['title'] = trim((string) ($_POST['cs_title'] ?? ''));
    $new['comingSoon']['message'] = trim((string) ($_POST['cs_message'] ?? ''));
    $dateRaw = trim((string) ($_POST['cs_date'] ?? ''));
    if ($dateRaw !== '') {
        $ts = strtotime($dateRaw);
        $new['comingSoon']['date'] = $ts ? date('Y-m-d H:i', $ts) : '';
    } else {
        $new['comingSoon']['date'] = '';
    }
    if ($new['comingSoon']['title'] === '') $new['comingSoon']['title'] = 'Something big is loading…';
    if ($new['comingSoon']['message'] === '') $new['comingSoon']['message'] = 'The official Booyah Esports website is launching soon. Stay tuned.';

    /* Maintenance */
    $new['maintenance']['enabled'] = !empty($_POST['mm_enabled']);
    $new['maintenance']['title'] = trim((string) ($_POST['mm_title'] ?? ''));
    $new['maintenance']['message'] = trim((string) ($_POST['mm_message'] ?? ''));
    if ($new['maintenance']['title'] === '') $new['maintenance']['title'] = 'Quick maintenance break';
    if ($new['maintenance']['message'] === '') $new['maintenance']['message'] = 'We are upgrading the arena. We will be back shortly.';

    booyah_settings_save($new);
    booyah_flash('ok', 'Site modes saved — changes are live for all visitors now.');
    header('Location: /raj/modes.php');
    exit;
}

$s = booyah_settings();
$cs = $s['comingSoon'];
$mm = $s['maintenance'];

booyah_admin_frame('modes', 'Site Modes', 'Coming Soon page & Maintenance page — instantly global');
?>
<form method="post" action="">
  <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
  <section class="acard">
    <div class="mode <?= !empty($cs['enabled']) ? 'is-on' : '' ?>">
      <div class="mode__info">
        <h3><?= booyah_icon('star') ?>Coming Soon Mode</h3>
        <p>Replaces the whole website with a branded "Coming Soon" page — logo, custom message, optional live countdown and an email-capture box (emails land in your inbox).</p>
        <div class="mode__switch"><?= booyah_toggle('cs_enabled', !empty($cs['enabled'])) ?><span class="mode__swlbl">Enable</span></div>
      </div>
      <div class="mode__fields">
        <label class="fld"><span>Title</span><input class="ctl" type="text" name="cs_title" maxlength="120" value="<?= e($cs['title']) ?>"></label>
        <label class="fld"><span>Message</span><textarea class="ctl" name="cs_message" rows="3" maxlength="400"><?= e($cs['message']) ?></textarea></label>
        <label class="fld"><span>Launch countdown (optional — empty = no timer)</span>
          <input class="ctl" type="datetime-local" name="cs_date" value="<?= e($cs['date'] ? date('Y-m-d\TH:i', strtotime($cs['date'])) : '') ?>">
        </label>
      </div>
    </div>

    <div class="mode <?= !empty($mm['enabled']) ? 'is-on' : '' ?>">
      <div class="mode__info">
        <h3><?= booyah_icon('settings') ?>Maintenance Mode</h3>
        <p>Animated gears + your message. Use during server or app updates. Maintenance overrides Coming Soon. Admins always bypass both modes to preview the site.</p>
        <div class="mode__switch"><?= booyah_toggle('mm_enabled', !empty($mm['enabled'])) ?><span class="mode__swlbl">Enable</span></div>
      </div>
      <div class="mode__fields">
        <label class="fld"><span>Title</span><input class="ctl" type="text" name="mm_title" maxlength="120" value="<?= e($mm['title']) ?>"></label>
        <label class="fld"><span>Message</span><textarea class="ctl" name="mm_message" rows="3" maxlength="400"><?= e($mm['message']) ?></textarea></label>
      </div>
    </div>

    <div class="row-btns">
      <button class="btn btn--primary" type="submit"><?= booyah_icon('check') ?><span>Save Modes — Publish Instantly</span></button>
      <a class="btn btn--ghost" href="/" target="_blank" rel="noopener"><?= booyah_icon('external') ?><span>Preview Site</span></a>
    </div>
    <p class="acard__note"><?= booyah_icon('info') ?> You are logged in as admin, so you see the real site with a small preview banner while any mode is ON — visitors see the gate page instead.</p>
  </section>
</form>
<?php booyah_admin_end(); ?>
