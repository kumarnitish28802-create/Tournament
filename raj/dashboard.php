<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/admin-ui.php';
booyah_require_admin();

$s = booyah_settings();
$tournaments = booyah_store_read('tournaments', array());
$messages = booyah_store_read('messages', array());
$unread = count(array_filter($messages, function ($m) { return empty($m['read']); }));
$upcoming = array_filter($tournaments, function ($t) { return $t['status'] === 'upcoming'; });
$live = array_filter($tournaments, function ($t) { return $t['status'] === 'live'; });

booyah_admin_frame('dashboard', 'Dashboard', 'Everything on the site is controlled from here');
?>
<div class="cards4">
  <div class="stat<?= $live ? ' is-live' : '' ?>">
    <div class="stat__ic"><?= booyah_icon('trophy') ?></div>
    <b><?= count($tournaments) ?></b><span>Tournaments total</span>
    <small><?= count($upcoming) ?> upcoming · <?= count($live) ?> live</small>
  </div>
  <div class="stat<?= $unread ? ' is-warn' : '' ?>">
    <div class="stat__ic"><?= booyah_icon('inbox') ?></div>
    <b><?= count($messages) ?></b><span>Messages received</span>
    <small><?= $unread ?> unread</small>
  </div>
  <div class="stat">
    <div class="stat__ic"><?= booyah_icon('download') ?></div>
    <b><?= number_format((int) $s['stats']['downloads']) ?></b><span>APK downloads</span>
    <small>Real counter — increments per delivery</small>
  </div>
  <div class="stat<?= ($s['comingSoon']['enabled'] || $s['maintenance']['enabled']) ? ' is-warn' : '' ?>">
    <div class="stat__ic"><?= booyah_icon('eye') ?></div>
    <b><?= $s['maintenance']['enabled'] ? 'Maint.' : ($s['comingSoon']['enabled'] ? 'CS' : 'Public') ?></b><span>Site status</span>
    <small><?= $s['maintenance']['enabled'] ? 'Maintenance mode active' : ($s['comingSoon']['enabled'] ? 'Coming Soon mode active' : 'Site fully public') ?></small>
  </div>
</div>

<div class="panels2">
  <section class="acard">
    <h3><?= booyah_icon('zap') ?>Quick actions</h3>
    <div class="qa">
      <a class="qa__item" href="/raj/modes.php">
        <b><?= booyah_icon('eye') ?>Site Modes</b>
        <span>Turn Coming Soon or Maintenance on/off with custom messages and a launch countdown.</span>
      </a>
      <a class="qa__item" href="/raj/tournaments.php?action=new">
        <b><?= booyah_icon('trophy') ?>Add Tournament</b>
        <span>Publish a real event — game, mode, prize pool, schedule, slots and rules.</span>
      </a>
      <a class="qa__item" href="/raj/downloads.php">
        <b><?= booyah_icon('download') ?>App &amp; APK</b>
        <span>Upload the APK file or set an external download link, set version &amp; Play Store URL.</span>
      </a>
      <a class="qa__item" href="/raj/media.php">
        <b><?= booyah_icon('image') ?>Media</b>
        <span>Replace the logo, hero art, app screenshots and social share image with your own files.</span>
      </a>
    </div>
  </section>

  <section class="acard">
    <h3><?= booyah_icon('inbox') ?>Latest messages</h3>
    <?php if ($messages): usort($messages, function ($a, $b) { return $b['time'] <=> $a['time']; }); $latest = array_slice($messages, 0, 4); ?>
    <ul class="mini-msgs">
      <?php foreach ($latest as $m): ?>
      <li class="<?= empty($m['read']) ? 'is-unread' : '' ?>">
        <b><?= e($m['name']) ?></b>
        <span class="tag"><?= e($m['topic']) ?></span>
        <p><?= e(mb_strimwidth($m['message'], 0, 70, '…')) ?></p>
        <time><?= e(booyah_relative_date($m['time'])) ?></time>
      </li>
      <?php endforeach; ?>
    </ul>
    <a class="btn btn--ghost btn--sm" href="/raj/messages.php">Open inbox <?= booyah_icon('arrow') ?></a>
    <?php else: ?>
    <p class="acard__empty">No messages yet. Contact form submissions and launch notifications will appear here.</p>
    <?php endif; ?>
  </section>
</div>

<section class="acard">
  <h3><?= booyah_icon('info') ?>How publishing works here</h3>
  <p class="acard__note">This is a self-hosted PHP site: every change you save is written to the <code>data/</code> folder on your server and goes <b>live instantly for all visitors</b> — no rebuild, no deploy step. To keep data safe, take a backup copy of <code>data/</code> from time to time (it contains your settings, tournaments, messages and uploads).</p>
</section>
<?php booyah_admin_end(); ?>
