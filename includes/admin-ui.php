<?php
/**
 * Booyah Esports — Admin panel chrome
 */

function booyah_admin_head($title)
{
    $s = booyah_settings();
    ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> — Admin | <?= e($s['siteName']) ?></title>
<link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;800;900&amp;family=Rajdhani:wght@600;700&amp;family=Inter:wght@400;500;600;700&amp;display=swap">
<link rel="stylesheet" href="/assets/css/admin.css?v=1.0.0">
</head>
<body class="adm">
<?php booyah_sprite();
}

function booyah_admin_nav()
{
    $items = array(
        'dashboard'    => array('/raj/dashboard.php', 'grid', 'Dashboard'),
        'modes'        => array('/raj/modes.php', 'eye', 'Site Modes'),
        'site'         => array('/raj/site.php', 'layout', 'Site Content'),
        'tournaments'  => array('/raj/tournaments.php', 'trophy', 'Tournaments'),
        'announcements'=> array('/raj/announcements.php', 'bell', 'Announcements'),
        'downloads'    => array('/raj/downloads.php', 'download', 'App & APK'),
        'media'        => array('/raj/media.php', 'image', 'Media'),
        'messages'     => array('/raj/messages.php', 'inbox', 'Messages'),
        'account'      => array('/raj/account.php', 'lock', 'Account'),
    );
    $unread = count(array_filter(booyah_store_read('messages', array()), function ($m) { return empty($m['read']); }));
    ?>
<div class="adm__side" id="admSide">
  <a class="adm__brand" href="/raj/dashboard.php">
    <img src="/assets/img/logo.svg" alt="" width="40" height="40">
    <span><b><?= e(strtoupper(booyah_setting('shortName'))) ?></b><i>ADMIN PANEL</i></span>
  </a>
  <nav class="adm__nav">
    <?php foreach ($items as $key => $it): ?>
    <a class="adm__lnk<?= $GLOBALS['admActive'] === $key ? ' is-on' : '' ?>" href="<?= e($it[0]) ?>">
      <?= booyah_icon($it[1]) ?><span><?= e($it[2]) ?></span>
      <?php if ($key === 'messages' && $unread): ?><em class="adm__badge"><?= $unread ?></em><?php endif; ?>
    </a>
    <?php endforeach; ?>
  </nav>
  <div class="adm__sidefoot">
    <a class="adm__lnk" href="/" target="_blank" rel="noopener"><?= booyah_icon('external') ?><span>View Site</span></a>
    <a class="adm__lnk adm__out" href="/raj/logout.php"><?= booyah_icon('logout') ?><span>Logout</span></a>
  </div>
</div>
    <?php
}

function booyah_admin_frame($active, $title, $sub = '')
{
    $GLOBALS['admActive'] = $active;
    booyah_admin_head($title);
    $s = booyah_settings();
    $cs = !empty($s['comingSoon']['enabled']);
    $mm = !empty($s['maintenance']['enabled']);
    ?>
<div class="adm__top">
  <button class="adm__burger" id="admBurger" aria-label="Menu"><?= booyah_icon('grid') ?></button>
  <div class="adm__topinfo">
    <b><?= e($title) ?></b>
    <?php if ($sub): ?><span><?= e($sub) ?></span><?php endif; ?>
  </div>
  <div class="adm__topchips">
    <span class="stat-chip<?= $cs ? ' is-on' : '' ?>"><i></i>Coming Soon <?= $cs ? 'ON' : 'OFF' ?></span>
    <span class="stat-chip<?= $mm ? ' is-on' : '' ?>"><i></i>Maintenance <?= $mm ? 'ON' : 'OFF' ?></span>
    <a class="btn btn--ghost btn--sm" href="/" target="_blank" rel="noopener"><?= booyah_icon('external') ?><span>View Site</span></a>
    <a class="btn btn--danger btn--sm" href="/raj/logout.php"><?= booyah_icon('logout') ?><span>Logout</span></a>
  </div>
</div>
<div class="adm__wrap">
  <?php booyah_admin_nav(); ?>
  <main class="adm__main">
    <?php $f = booyah_flash(); if ($f): ?>
    <div class="notice notice--<?= e($f['type']) ?>"><?= booyah_icon($f['type'] === 'ok' ? 'check' : 'warning') ?><span><?= e($f['text']) ?></span></div>
    <?php endif; ?>
    <?php
}

function booyah_admin_end()
{
    ?>
  </main>
</div>
<script src="/assets/js/admin.js?v=1.0.0" defer></script>
</body>
</html>
    <?php
}

/** Shared toggle switch markup */
function booyah_toggle($name, $checked)
{
    return '<label class="switch"><input type="checkbox" name="' . e($name) . '"' . ($checked ? ' checked' : '') . '><span class="switch__track"></span></label>';
}
