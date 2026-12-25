<?php
/**
 * Booyah Esports — Coming Soon / Maintenance gate
 * Runs before ANY output on public pages. Logged-in admins always
 * see the real site (with a small preview banner) so they can test.
 */

function booyah_gate_active()
{
    $s = booyah_settings();
    $admin = booyah_admin_logged_in();
    if (!empty($s['maintenance']['enabled']) && !$admin) {
        return 'maintenance';
    }
    if (!empty($s['comingSoon']['enabled']) && !$admin) {
        return 'comingsoon';
    }
    return null;
}

function booyah_gate_check()
{
    $mode = booyah_gate_active();
    if ($mode === null) {
        if (booyah_admin_logged_in()) {
            $s = booyah_settings();
            if (!empty($s['maintenance']['enabled']) || !empty($s['comingSoon']['enabled'])) {
                echo '<div class="admin-preview-bar"><svg class="ic" aria-hidden="true"><use href="#i-eye"/></svg> Admin preview — '
                    . (!empty($s['maintenance']['enabled']) ? 'Maintenance mode' : 'Coming Soon mode')
                    . ' is ON for visitors. <a href="' . e(booyah_admin_base()) . '/modes.php">Change</a></div>';
            }
        }
        return;
    }
    $mode === 'comingsoon' ? booyah_render_coming_soon() : booyah_render_maintenance();
    exit;
}

function booyah_gate_head($title, $desc)
{
    header('Content-Type: text/html; charset=UTF-8');
    header('Retry-After: 3600');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
        . '<meta name="robots" content="noindex, nofollow">'
        . '<title>' . e($title) . '</title>'
        . '<meta name="description" content="' . e($desc) . '">'
        . '<link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">'
        . '<link rel="preconnect" href="https://fonts.googleapis.com">'
        . '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
        . '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;800;900&amp;family=Rajdhani:wght@600;700&amp;family=Inter:wght@400;500;600&amp;display=swap">'
        . '<link rel="stylesheet" href="/assets/css/style.css?v=1.0.0">'
        . '</head><body class="gate-body">';
    booyah_sprite();
}

function booyah_render_coming_soon()
{
    $s = booyah_settings();
    $cs = $s['comingSoon'];
    $socials = array();
    foreach (array('instagram', 'telegram', 'youtube', 'discord', 'whatsapp') as $net) {
        $u = booyah_social_url($net);
        if ($u) {
            $socials[] = array($net, $u);
        }
    }

    /* Real email capture — stored in the admin inbox, no fake data */
    $notifyDone = false;
    $notifyError = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notify_email'])) {
        if (!booyah_csrf_valid()) {
            $notifyError = 'Security check failed. Please try again.';
        } elseif (!filter_var($_POST['notify_email'], FILTER_VALIDATE_EMAIL)) {
            $notifyError = 'Please enter a valid email address.';
        } else {
            $email = trim($_POST['notify_email']);
            booyah_store_update('messages', function ($msgs) use ($email) {
                $msgs[] = array(
                    'id'      => booyah_id('msg'),
                    'name'    => 'Launch Notify',
                    'email'   => $email,
                    'topic'   => 'Launch Notification',
                    'message' => 'Visitor requested a notification when the website goes live.',
                    'ip'      => $_SERVER['REMOTE_ADDR'] ?? '',
                    'read'    => false,
                    'time'    => time(),
                );
                return $msgs;
            });
            $notifyDone = true;
        }
    }

    $hasDate = trim((string) $cs['date']) !== '' && strtotime($cs['date']) > time();
    booyah_gate_head($s['siteName'] . ' — Coming Soon', $cs['message']);
    ?>
<div class="gate" role="main">
  <div class="gate__rings" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="gate__inner">
    <img class="gate__logo" src="/assets/img/logo.svg" alt="Booyah Esports" width="110" height="110">
    <p class="gate__brand"><?= e($s['siteName']) ?></p>
    <h1 class="gate__title"><?= e($cs['title']) ?></h1>
    <p class="gate__msg"><?= e($cs['message']) ?></p>

    <?php if ($hasDate): ?>
    <div class="gate__count" id="gate-count" data-target="<?= e(date('c', strtotime($cs['date']))) ?>">
      <div class="gate__cell"><b id="gd">00</b><span>Days</span></div>
      <div class="gate__cell"><b id="gh">00</b><span>Hours</span></div>
      <div class="gate__cell"><b id="gm">00</b><span>Mins</span></div>
      <div class="gate__cell"><b id="gs">00</b><span>Secs</span></div>
    </div>
    <?php endif; ?>

    <?php if ($notifyDone): ?>
      <div class="gate__success"><?= booyah_icon('check', 'ic') ?> You are on the list — we will email you at launch.</div>
    <?php else: ?>
    <form class="gate__form" method="post" action="">
      <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
      <input type="email" name="notify_email" placeholder="Email me when we launch" required aria-label="Email address">
      <button class="btn btn--primary" type="submit"><?= booyah_icon('bell', 'ic') ?> Notify Me</button>
    </form>
    <?php if ($notifyError !== ''): ?><p class="gate__error"><?= e($notifyError) ?></p><?php endif; ?>
    <?php endif; ?>

    <?php if ($socials): ?>
    <div class="gate__socials">
      <?php foreach ($socials as $so): ?>
      <a class="gate__soc" href="<?= e($so[1]) ?>" target="_blank" rel="noopener" aria-label="<?= e($so[0]) ?>"><?= booyah_icon($so[0] === 'whatsapp' ? 'users' : $so[0], 'ic') ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>
<script>
(function () {
  var el = document.getElementById('gate-count');
  if (!el) return;
  var target = new Date(el.getAttribute('data-target')).getTime();
  function pad(n) { return n < 10 ? '0' + n : '' + n; }
  function tick() {
    var diff = Math.max(0, target - Date.now());
    var d = Math.floor(diff / 864e5); diff -= d * 864e5;
    var h = Math.floor(diff / 36e5); diff -= h * 36e5;
    var m = Math.floor(diff / 6e4); diff -= m * 6e4;
    var s = Math.floor(diff / 1e3);
    document.getElementById('gd').textContent = pad(d);
    document.getElementById('gh').textContent = pad(h);
    document.getElementById('gm').textContent = pad(m);
    document.getElementById('gs').textContent = pad(s);
  }
  tick(); setInterval(tick, 1000);
})();
</script>
</body></html>
    <?php
}

function booyah_render_maintenance()
{
    $s = booyah_settings();
    $m = $s['maintenance'];
    booyah_gate_head($s['siteName'] . ' — ' . $m['title'], $m['message']);
    ?>
<div class="gate" role="main">
  <div class="gate__rings" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="gate__inner">
    <div class="gate__gears" aria-hidden="true">
      <svg class="gear gear--1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="3.2"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M18.7 5.3l-2.1 2.1M7.4 16.6l-2.1 2.1"/></svg>
      <svg class="gear gear--2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3.2"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M18.7 5.3l-2.1 2.1M7.4 16.6l-2.1 2.1"/></svg>
    </div>
    <p class="gate__brand"><?= e($s['siteName']) ?></p>
    <h1 class="gate__title"><?= e($m['title']) ?></h1>
    <p class="gate__msg"><?= e($m['message']) ?></p>
    <a class="btn btn--ghost" href="mailto:<?= e($s['contactEmail']) ?>"><?= booyah_icon('mail', 'ic') ?> Contact Support</a>
  </div>
</div>
</body></html>
    <?php
}
