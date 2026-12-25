<?php
require_once __DIR__ . '/includes/bootstrap.php';
booyah_gate_check();

$s = booyah_settings();
$base = booyah_base_url();

$all = booyah_store_read('tournaments', array());

/* Filters (GET, whitelisted) */
$fGame = isset($_GET['game']) ? trim($_GET['game']) : '';
$fStatus = isset($_GET['status']) ? trim($_GET['status']) : '';
$games = array();
foreach ($all as $t) { if (!in_array($t['game'], $games, true)) { $games[] = $t['game']; } }
foreach ($s['games'] as $g) { if (!in_array($g, $games, true)) { $games[] = $g; } }

function booyah_filter_tournaments($all, $fGame, $fStatus)
{
    $out = array();
    $now = time();
    foreach ($all as $t) {
        if ($fStatus === '') {
            // default view: hide completed older than 7 days
            if ($t['status'] === 'completed' && ($now - (int) $t['start']) > 604800) continue;
            if ($t['status'] === 'cancelled' && ($now - (int) $t['start']) > 604800) continue;
        } elseif ($t['status'] !== $fStatus) {
            continue;
        }
        if ($fGame !== '' && $t['game'] !== $fGame) continue;
        $out[] = $t;
    }
    usort($out, function ($a, $b) { return $a['start'] <=> $b['start']; });
    return $out;
}
$list = booyah_filter_tournaments($all, $fGame, $fStatus);

ob_start(); ?>
<section class="pagehead">
  <div class="hero__bg" aria-hidden="true"><span class="orb orb--2"></span><span class="orb orb--3"></span><div class="hero__grid"></div></div>
  <div class="wrap">
    <span class="eyebrow reveal"><?= booyah_icon('trophy') ?>Tournaments</span>
    <h1 class="sec__title reveal" data-d="1">The <span class="grad">battle board</span></h1>
    <p class="sec__sub reveal" data-d="2">Every announced event with real slots, rules and schedules. Join from the app.</p>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <div class="filters reveal">
      <div class="filters__row">
        <a class="chip filters__chip<?= $fGame === '' ? ' is-on' : '' ?>" href="/tournaments.php?status=<?= e(rawurlencode($fStatus)) ?>">All Games</a>
        <?php foreach ($games as $g): ?>
        <a class="chip filters__chip<?= $fGame === $g ? ' is-on' : '' ?>" href="/tournaments.php?game=<?= e(rawurlencode($g)) ?>&amp;status=<?= e(rawurlencode($fStatus)) ?>"><?= e($g) ?></a>
        <?php endforeach; ?>
      </div>
      <div class="filters__row">
        <?php foreach (array('' => 'All Status', 'upcoming' => 'Upcoming', 'live' => 'Live', 'completed' => 'Completed') as $k => $label): ?>
        <a class="chip filters__chip<?= $fStatus === $k ? ' is-on' : '' ?>" href="/tournaments.php?game=<?= e(rawurlencode($fGame)) ?>&amp;status=<?= e(rawurlencode($k)) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ($list): ?>
    <div class="tgrid tgrid--full">
      <?php foreach ($list as $t) { booyah_tournament_card($t); } ?>
    </div>
    <?php else: ?>
    <div class="empty reveal">
      <div class="empty__art"><?= booyah_icon('trophy') ?></div>
      <h3>No tournaments here yet</h3>
      <p>Nothing matches this filter right now. New events are announced in the app and on this page — stay tuned.</p>
      <a class="btn btn--primary btn--sm" href="/download.php"><?= booyah_icon('download') ?><span>Download App</span></a>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- Detail modal -->
<div class="modal" id="tmodal" aria-hidden="true">
  <div class="modal__backdrop" data-close></div>
  <div class="modal__card" role="dialog" aria-modal="true" aria-labelledby="tmodal-title">
    <button class="modal__x" type="button" data-close aria-label="Close"><?= booyah_icon('x') ?></button>
    <div id="tmodal-body"><!-- filled by JS --></div>
  </div>
</div>

<script id="tdata" type="application/json"><?= json_encode(array_values(array_map(function ($t) {
    return array(
        'id' => $t['id'], 'title' => $t['title'], 'game' => $t['game'], 'mode' => $t['mode'],
        'map' => $t['map'], 'status' => $t['status'], 'prize' => $t['prize'],
        'entryType' => $t['entryType'], 'entryFee' => $t['entryFee'], 'perKill' => $t['perKill'],
        'slots' => (int) $t['slots'], 'filled' => (int) $t['filled'],
        'start' => booyah_format_date($t['start']), 'startRaw' => date('c', (int) $t['start']),
        'rules' => $t['rules'],
    );
}, $all)));
?></script>

<?php
$page = ob_get_clean();

$jsonld = array(
    booyah_jsonld_breadcrumb(array('Home' => $base . '/', 'Tournaments' => $base . '/tournaments.php')),
);
if (count($list) > 0) {
    $jsonld[] = booyah_jsonld_itemlist('Booyah Esports Tournaments', array_slice($list, 0, 10));
}

booyah_page_head(array(
    'title'       => 'Esports Tournaments — Booyah Esports',
    'description' => 'All announced Booyah Esports tournaments: slots, prize pools, schedules and rules. Register from the app.',
    'canonical'   => $base . '/tournaments.php',
    'jsonld'      => $jsonld,
    'active'      => 'tournaments',
));
booyah_site_header('tournaments');
echo $page;
booyah_site_footer();
