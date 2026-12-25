<?php
require_once __DIR__ . '/includes/bootstrap.php';
booyah_gate_check();

$s = booyah_settings();
$base = booyah_base_url();

/* Real tournament data only — nothing invented */
$all = booyah_store_read('tournaments', array());
usort($all, function ($a, $b) { return $a['start'] <=> $b['start']; });
$featured = array_filter($all, function ($t) { return in_array($t['status'], array('upcoming', 'live'), true); });
$featured = array_slice(array_values($featured), 0, 3);

/* Announcements ticker (real entries from admin, else neutral brand strip) */
$ann = booyah_store_read('announcements', array());
usort($ann, function ($a, $b) { return $b['time'] <=> $a['time']; });
$ann = array_slice($ann, 0, 5);

$faqs = array(
    array('q' => 'What is the Booyah Esports app?', 'a' => 'Booyah Esports is a mobile esports platform for organized tournaments. You download the app, register with your in-game ID, join tournament slots, receive room details in the app and follow live results and leaderboards.'),
    array('q' => 'Is the app free to download?', 'a' => 'Yes. The Booyah Esports app is free to download. Some tournaments may have an entry fee — it is always shown clearly on the tournament card before you join.'),
    array('q' => 'How do I join a tournament?', 'a' => 'Open the app, pick a tournament that matches your game and mode, tap Join and confirm your slot. Room ID and password are shared inside the app before the match starts.'),
    array('q' => 'How do I get my match room details?', 'a' => 'Room ID, password and match schedule are published inside the app for every registered player before start time. You also get a notification so you never miss a match.'),
    array('q' => 'When are results and prizes announced?', 'a' => 'Results are published after each match is verified by the admins. The exact prize distribution timeline for each tournament is written in its rules inside the app.'),
    array('q' => 'Which devices are supported?', 'a' => 'The app currently supports Android ' . e($s['download']['minAndroid']) . ' and above. iOS and more platforms are on the roadmap.'),
);

$shots = array();
foreach ($s['images']['shots'] as $i => $shot) {
    $shots[] = $shot !== '' ? $shot : '/assets/img/shot-' . ($i + 1) . '.svg';
}

ob_start(); ?>

<!-- ============ HERO ============ -->
<section class="hero" id="top">
  <div class="hero__bg" aria-hidden="true">
    <span class="orb orb--1"></span><span class="orb orb--2"></span><span class="orb orb--3"></span>
    <div class="hero__grid"></div>
    <div class="dots">
      <?php for ($i = 0; $i < 14; $i++): ?><i style="--i:<?= $i ?>"></i><?php endfor; ?>
    </div>
  </div>
  <div class="wrap hero__in">
    <div class="hero__copy">
      <span class="hero__badge reveal"><i class="pulse"></i><?= e($s['heroBadge']) ?></span>
      <h1 class="hero__title reveal" data-d="1">
        <?= e($s['heroTitle1']) ?><br>
        <?= e($s['heroTitle2']) ?><br>
        <span class="grad"><?= e($s['heroAccent']) ?></span>
      </h1>
      <p class="hero__sub reveal" data-d="2"><?= e($s['heroSubtitle']) ?></p>
      <div class="hero__cta reveal" data-d="3">
        <a class="btn btn--primary" href="/download.php"><?= booyah_icon('download') ?><span>Download App</span></a>
        <a class="btn btn--ghost" href="/tournaments.php"><?= booyah_icon('trophy') ?><span>View Tournaments</span></a>
      </div>
      <div class="hero__trust reveal" data-d="4">
        <span class="chip"><?= booyah_icon('shield') ?>Fair Play Verified</span>
        <span class="chip"><?= booyah_icon('zap') ?>Instant Registration</span>
        <span class="chip"><?= booyah_icon('chart') ?>Live Leaderboards</span>
        <span class="chip"><?= booyah_icon('headset') ?>24x7 Support</span>
      </div>
    </div>
    <div class="hero__visual reveal" data-d="2">
      <div class="phone">
        <div class="phone__notch"></div>
        <div class="phone__screen">
          <img src="<?= e(booyah_image('heroApp', '/assets/img/app-hero.svg')) ?>" alt="Booyah Esports app — tournament lobby preview" width="720" height="1560" fetchpriority="high">
        </div>
        <div class="float-chip fc-1"><?= booyah_icon('trophy') ?><span><small>Mode</small>Tournament</span></div>
        <div class="float-chip fc-2"><?= booyah_icon('coins') ?><span><small>Prize</small>Announced</span></div>
        <div class="float-chip fc-3"><?= booyah_icon('users') ?><span><small>Squad</small>Slots Open</span></div>
      </div>
    </div>
  </div>
  <a class="hero__scroll" href="#features" aria-label="Scroll down"><i></i></a>
</section>

<!-- ============ TICKER ============ -->
<div class="ticker" aria-hidden="true">
  <div class="ticker__track">
    <?php
    $items = array();
    foreach ($ann as $a) { $items[] = $a['title']; }
    foreach ($s['games'] as $g) { $items[] = $g . ' Tournaments'; }
    $items[] = 'Register Inside the App';
    $items[] = 'Fair Play Verified';
    for ($r = 0; $r < 2; $r++):
        foreach ($items as $it): ?>
    <span class="ticker__item"><?= booyah_icon('zap') ?><?= e($it) ?></span>
    <?php endforeach; endfor; ?>
  </div>
</div>

<!-- ============ FEATURES ============ -->
<section class="sec" id="features">
  <div class="wrap">
    <div class="sec__head">
      <span class="eyebrow reveal"><?= booyah_icon('zap') ?>Why Booyah Esports</span>
      <h2 class="sec__title reveal" data-d="1">Built like a <span class="grad">pro arena</span></h2>
      <p class="sec__sub reveal" data-d="2">Everything a competitive player needs — nothing that slows you down.</p>
    </div>
    <div class="feat-grid">
      <?php
      $feats = array(
        array('trophy', 'Organized Tournaments', 'Structured events with clear rules, schedules and verified results — from daily matches to championship finals.'),
        array('zap', 'Instant Registration', 'Pick your slot and join in seconds. Room ID and password land inside the app before start time.'),
        array('chart', 'Live Results & Ranks', 'Follow standings as they update and track your progress on the city and national leaderboards.'),
        array('shield', 'Anti-Cheat Fair Play', 'Every match is screened for hacks and teaming. Winners win clean — and stay verified.'),
        array('users', 'Squad Management', 'Build your roster, invite friends and manage your team profile for every tournament you enter.'),
        array('bell', 'Match Notifications', 'Slot confirmations, room details and result alerts — you never miss a match again.'),
        array('coins', 'Transparent Prizes', 'Prize pool, entry fee and per-kill rewards are written on every tournament card. No surprises.'),
        array('headset', '24x7 Player Support', 'Real humans on the other side. Match issues, payments or account help — handled fast.'),
      );
      foreach ($feats as $i => $f): ?>
      <article class="feat reveal" data-d="<?= ($i % 4) + 1 ?>">
        <div class="feat__ic"><?= booyah_icon($f[0]) ?></div>
        <h3><?= e($f[1]) ?></h3>
        <p><?= e($f[2]) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ HOW IT WORKS ============ -->
<section class="sec sec--alt" id="how">
  <div class="wrap">
    <div class="sec__head">
      <span class="eyebrow reveal"><?= booyah_icon('gamepad') ?>How It Works</span>
      <h2 class="sec__title reveal" data-d="1">From download to <span class="grad">leaderboard</span></h2>
    </div>
    <ol class="steps">
      <?php
      $steps = array(
        array('download', 'Download the App', 'Get the official Booyah Esports APK below — free and lightweight.'),
        array('user', 'Create Your Profile', 'Sign up with your mobile number and add your in-game IDs.'),
        array('trophy', 'Join a Tournament', 'Choose your game and mode, confirm your slot and get room details.'),
        array('star', 'Compete & Win', 'Play your match, follow live results and climb the leaderboard.'),
      );
      foreach ($steps as $i => $st): ?>
      <li class="step reveal" data-d="<?= $i + 1 ?>">
        <span class="step__num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <span class="step__ic"><?= booyah_icon($st[0]) ?></span>
        <h3><?= e($st[1]) ?></h3>
        <p><?= e($st[2]) ?></p>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ============ TOURNAMENTS ============ -->
<section class="sec" id="tournaments">
  <div class="wrap">
    <div class="sec__head sec__head--split">
      <div>
        <span class="eyebrow reveal"><?= booyah_icon('trophy') ?>Tournaments</span>
        <h2 class="sec__title reveal" data-d="1">Current &amp; <span class="grad">upcoming events</span></h2>
      </div>
      <a class="btn btn--ghost btn--sm reveal" href="/tournaments.php" data-d="2">All Tournaments <?= booyah_icon('arrow') ?></a>
    </div>
    <?php if ($featured): ?>
    <div class="tgrid">
      <?php foreach ($featured as $t) { booyah_tournament_card($t, true); } ?>
    </div>
    <?php else: ?>
    <div class="empty reveal">
      <div class="empty__art"><?= booyah_icon('trophy') ?></div>
      <h3>No tournaments announced yet</h3>
      <p>Registration opens as soon as the first events go live. Download the app and turn on notifications — you will be the first to know.</p>
      <a class="btn btn--primary btn--sm" href="/download.php"><?= booyah_icon('download') ?><span>Download App</span></a>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ============ APP SHOWCASE ============ -->
<section class="sec sec--alt" id="app">
  <div class="wrap">
    <div class="sec__head">
      <span class="eyebrow reveal"><?= booyah_icon('image') ?>Inside the App</span>
      <h2 class="sec__title reveal" data-d="1">Your entire <span class="grad">esports career</span>, in your pocket</h2>
    </div>
    <div class="shots">
      <?php foreach ($shots as $i => $shot): ?>
      <figure class="shot reveal" data-d="<?= $i + 1 ?>">
        <div class="phone phone--sm">
          <div class="phone__notch"></div>
          <div class="phone__screen"><img src="<?= e($shot) ?>" alt="Booyah Esports app screenshot <?= $i + 1 ?>" loading="lazy" width="720" height="1560"></div>
        </div>
        <figcaption><?= e(array('Tournament Lobby', 'Match Details', 'Results & Ranks')[$i]) ?></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ DOWNLOAD ============ -->
<section class="sec dl" id="download">
  <div class="wrap dl__in">
    <div class="dl__copy">
      <span class="eyebrow reveal"><?= booyah_icon('android') ?>Get the App</span>
      <h2 class="sec__title sec__title--left reveal" data-d="1">Ready to <span class="grad">drop in?</span></h2>
      <ul class="dl__points reveal" data-d="2">
        <li><?= booyah_icon('check') ?> Free download — Android <?= e($s['download']['minAndroid']) ?>+</li>
        <li><?= booyah_icon('check') ?> Official APK from Booyah Esports</li>
        <li><?= booyah_icon('check') ?> Version <?= e($s['download']['version']) ?></li>
        <?php if ((int) $s['stats']['downloads'] > 0): ?>
        <li><?= booyah_icon('chart') ?> <?= number_format((int) $s['stats']['downloads']) ?> downloads so far</li>
        <?php endif; ?>
      </ul>
      <div class="hero__cta reveal" data-d="3">
        <a class="btn btn--primary" href="/download.php"><?= booyah_icon('download') ?><span>Download Page</span></a>
      </div>
    </div>
    <div class="dl__art reveal" data-d="2">
      <img src="<?= e(booyah_image('heroApp', '/assets/img/app-hero.svg')) ?>" alt="Booyah Esports app art" loading="lazy" width="720" height="1560">
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="sec sec--alt" id="faq">
  <div class="wrap wrap--narrow">
    <div class="sec__head">
      <span class="eyebrow reveal"><?= booyah_icon('info') ?>FAQ</span>
      <h2 class="sec__title reveal" data-d="1">Answers before you <span class="grad">drop in</span></h2>
    </div>
    <div class="faq">
      <?php foreach ($faqs as $i => $f): ?>
      <div class="faq__item reveal" data-d="<?= ($i % 3) + 1 ?>">
        <button class="faq__q" type="button" aria-expanded="false">
          <span><?= e($f['q']) ?></span><span class="faq__x"><?= booyah_icon('plus') ?></span>
        </button>
        <div class="faq__a"><p><?= e($f['a']) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ CTA ============ -->
<section class="sec">
  <div class="wrap">
    <div class="band reveal">
      <h2 class="sec__title">Ready to shout <span class="grad">BOOYAH?</span></h2>
      <p>Download the app, lock your player ID and be match-ready when the first slots open.</p>
      <a class="btn btn--primary" href="/download.php"><?= booyah_icon('download') ?><span>Download the App</span></a>
    </div>
  </div>
</section>

<?php
$page = ob_get_clean();

$jsonld = array(
    booyah_jsonld_organization(),
    booyah_jsonld_website(),
    booyah_jsonld_app(),
    booyah_jsonld_faq($faqs),
);

booyah_page_head(array(
    'title'       => $s['seo']['title'],
    'description' => $s['seo']['description'],
    'canonical'   => $base . '/',
    'jsonld'      => $jsonld,
    'active'      => 'home',
));
booyah_site_header('home');
echo $page;
booyah_site_footer();
