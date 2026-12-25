<?php
require_once __DIR__ . '/includes/bootstrap.php';
booyah_gate_check();

$s = booyah_settings();
$base = booyah_base_url();
$dl = $s['download'];
$ready = $dl['mode'] !== 'none';

/* Release notes come from real announcements (type = release) */
$ann = booyah_store_read('announcements', array());
$releases = array_filter($ann, function ($a) { return $a['type'] === 'release'; });
usort($releases, function ($a, $b) { return $b['time'] <=> $a['time']; });

ob_start(); ?>
<section class="pagehead">
  <div class="hero__bg" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span><div class="hero__grid"></div></div>
  <div class="wrap">
    <span class="eyebrow reveal"><?= booyah_icon('android') ?>Official Download</span>
    <h1 class="sec__title reveal" data-d="1">Booyah Esports <span class="grad">for Android</span></h1>
    <p class="sec__sub reveal" data-d="2">The official app — tournaments, room details, live results and leaderboards in one place.</p>
    <div class="hero__trust reveal" data-d="3">
      <span class="chip"><?= booyah_icon('check') ?>Version <?= e($dl['version']) ?></span>
      <span class="chip"><?= booyah_icon('android') ?>Android <?= e($dl['minAndroid']) ?>+</span>
      <?php if ($dl['fileSize']): ?><span class="chip"><?= booyah_icon('download') ?><?= e($dl['fileSize']) ?></span><?php endif; ?>
      <?php if ((int) $s['stats']['downloads'] > 0): ?><span class="chip"><?= booyah_icon('chart') ?><?= number_format((int) $s['stats']['downloads']) ?> downloads</span><?php endif; ?>
    </div>
  </div>
</section>

<section class="sec dlpage">
  <div class="wrap dlpage__grid">
    <div class="reveal">
      <div class="dlbox">
        <div class="dlbox__icon"><?= booyah_icon('android') ?></div>
        <h2>Booyah Esports <small>v<?= e($dl['version']) ?></small></h2>
        <?php if ($dl['mode'] === 'upload'): ?>
        <a class="btn btn--primary btn--lg dl-btn" href="/dl.php" data-dl><?= booyah_icon('download') ?><span>Download APK</span></a>
        <?php elseif ($dl['mode'] === 'external'): ?>
        <a class="btn btn--primary btn--lg dl-btn" href="<?= e($dl['externalUrl']) ?>" target="_blank" rel="noopener"><?= booyah_icon('download') ?><span>Download APK</span></a>
        <?php else: ?>
        <div class="dlbox__soon">
          <span class="pill pill--up"><i></i>APK coming soon</span>
          <p>The APK is not published yet. Check back shortly or follow our social channels for the release announcement.</p>
        </div>
        <?php endif; ?>
        <?php if ($dl['playStoreUrl']): ?>
        <a class="store" href="<?= e($dl['playStoreUrl']) ?>" target="_blank" rel="noopener">
          <?= booyah_icon('googleplay') ?><span><small>Get it on</small><b>Google Play</b></span>
        </a>
        <?php endif; ?>
        <?php if ($dl['mode'] === 'upload'): ?>
        <p class="dlbox__note"><?= booyah_icon('shield') ?> Official APK served directly from this website.</p>
        <?php elseif ($dl['mode'] === 'external'): ?>
        <p class="dlbox__note"><?= booyah_icon('external') ?> Official external download link.</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="reveal" data-d="2">
      <div class="panel">
        <h3><?= booyah_icon('android') ?> Install steps</h3>
        <ol class="stepsmini">
          <li>Tap <b>Download APK</b> above.</li>
          <li>If your phone asks, allow <b>Install unknown apps</b> for your browser (Settings → Security).</li>
          <li>Open the downloaded APK and tap <b>Install</b>.</li>
          <li>Launch Booyah Esports, register with your mobile number and add your in-game ID.</li>
        </ol>
        <p class="panel__note"><?= booyah_icon('info') ?> Play Protect may show a warning for APKs outside the Play Store — the Booyah Esports APK is safe. Tap <b>Install anyway</b> if prompted.</p>
      </div>
      <div class="panel">
        <h3><?= booyah_icon('settings') ?> Requirements</h3>
        <ul class="spec">
          <li><span>OS</span><b>Android <?= e($dl['minAndroid']) ?> or newer</b></li>
          <li><span>RAM</span><b>3 GB or more recommended</b></li>
          <li><span>Network</span><b>Stable internet for live matches</b></li>
          <li><span>Storage</span><b><?= $dl['fileSize'] ? e($dl['fileSize']) : '~120 MB' ?> free space</b></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php if ($releases): ?>
<section class="sec sec--alt">
  <div class="wrap wrap--narrow">
    <div class="sec__head">
      <span class="eyebrow reveal"><?= booyah_icon('refresh') ?>Changelog</span>
      <h2 class="sec__title reveal" data-d="1">What's <span class="grad">new</span></h2>
    </div>
    <div class="changelog">
      <?php foreach ($releases as $r): ?>
      <article class="cl reveal">
        <header><b>v<?= e($r['version']) ?></b><time><?= e(booyah_format_date($r['time'], false)) ?></time></header>
        <?php if (!empty($r['title'])): ?><h3><?= e($r['title']) ?></h3><?php endif; ?>
        <ul><li><?= e($r['body']) ?></li></ul>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
$page = ob_get_clean();

$jsonld = array(
    booyah_jsonld_app(),
    booyah_jsonld_breadcrumb(array('Home' => $base . '/', 'Download' => $base . '/download.php')),
);

booyah_page_head(array(
    'title'       => 'Download Booyah Esports App (APK) for Android — Official',
    'description' => 'Download the official Booyah Esports APK for Android. Version ' . $dl['version'] . ', free to install. Join organized esports tournaments with live results and leaderboards.',
    'canonical'   => $base . '/download.php',
    'jsonld'      => $jsonld,
    'active'      => 'download',
));
booyah_site_header('download');
echo $page;
booyah_site_footer();
