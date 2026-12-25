<?php
/**
 * Booyah Esports — Site chrome & reusable components
 */

function booyah_logo_lockup($small = false)
{
    $logo = booyah_image('logo', '/assets/img/logo.svg');
    $name = booyah_setting('siteName');
    $short = booyah_setting('shortName');
    ?>
<a class="brand<?= $small ? ' brand--sm' : '' ?>" href="/" aria-label="<?= e($name) ?> — home">
  <img class="brand__mark" src="<?= e($logo) ?>" alt="" width="44" height="44">
  <span class="brand__word"><b><?= e(strtoupper($short)) ?></b><i>ESPORTS</i></span>
</a>
    <?php
}

function booyah_site_header($active = '')
{
    $s = booyah_settings();
    $dlReady = $s['download']['mode'] !== 'none';
    $nav = array(
        'home'        => array('/', 'Home'),
        'tournaments' => array('/tournaments.php', 'Tournaments'),
        'download'    => array('/download.php', 'Download'),
        'faq'         => array('/#faq', 'FAQ'),
        'contact'     => array('/contact.php', 'Support'),
    );
    ?>
<header class="hdr" id="hdr">
  <div class="wrap hdr__in">
    <?php booyah_logo_lockup(); ?>
    <nav class="nav" aria-label="Primary">
      <?php foreach ($nav as $key => $item): ?>
      <a class="nav__lnk<?= $active === $key ? ' is-active' : '' ?>" href="<?= e($item[0]) ?>"><?= e($item[1]) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="hdr__cta">
      <?php if ($dlReady): ?>
      <a class="btn btn--primary btn--sm" href="/download.php"><?= booyah_icon('download') ?><span>Get App</span></a>
      <?php endif; ?>
      <button class="burger" id="burger" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
<div class="drawer" id="drawer" aria-hidden="true">
  <nav aria-label="Mobile">
    <?php foreach ($nav as $key => $item): ?>
    <a href="<?= e($item[0]) ?>" class="drawer__lnk<?= $active === $key ? ' is-active' : '' ?>"><?= e($item[1]) ?></a>
    <?php endforeach; ?>
    <a class="btn btn--primary drawer__cta" href="/download.php"><?= booyah_icon('download') ?><span>Download App</span></a>
  </nav>
</div>
    <?php
}

function booyah_site_footer()
{
    $s = booyah_settings();
    $year = date('Y');
    $socials = array();
    foreach (array('instagram', 'telegram', 'youtube', 'discord', 'whatsapp') as $net) {
        $u = booyah_social_url($net);
        if ($u) {
            $socials[] = array($net, $u);
        }
    }
    ?>
<footer class="ftr">
  <div class="wrap">
    <div class="ftr__grid">
      <div class="ftr__brand">
        <?php booyah_logo_lockup(true); ?>
        <?php if (trim((string) $s['tagline']) !== ''): ?><p class="ftr__tag"><?= e($s['tagline']) ?></p><?php endif; ?>
        <p><?= e($s['about']) ?></p>
        <?php if ($socials): ?>
        <div class="ftr__soc">
          <?php foreach ($socials as $so): ?>
          <a class="soc" href="<?= e($so[1]) ?>" target="_blank" rel="noopener" aria-label="<?= e($so[0]) ?>"><?= booyah_icon($so[0]) ?></a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
      <nav class="ftr__col" aria-label="Product">
        <h4>Product</h4>
        <a href="/download.php"><?= booyah_icon('arrow') ?>Download App</a>
        <a href="/tournaments.php"><?= booyah_icon('arrow') ?>Tournaments</a>
        <a href="/#how"><?= booyah_icon('arrow') ?>How It Works</a>
        <a href="/#faq"><?= booyah_icon('arrow') ?>FAQ</a>
      </nav>
      <nav class="ftr__col" aria-label="Company">
        <h4>Company</h4>
        <a href="/contact.php"><?= booyah_icon('arrow') ?>Support</a>
        <a href="/privacy.php"><?= booyah_icon('arrow') ?>Privacy Policy</a>
        <a href="/terms.php"><?= booyah_icon('arrow') ?>Terms of Use</a>
        <a href="mailto:<?= e($s['contactEmail']) ?>"><?= booyah_icon('arrow') ?><?= e($s['contactEmail']) ?></a>
      </nav>
    </div>
    <div class="ftr__bottom">
      <span>&copy; <?= $year ?> <?= e($s['siteName']) ?>. All rights reserved.</span>
      <span class="ftr__ver">App v<?= e($s['download']['version']) ?></span>
    </div>
  </div>
</footer>
<script src="/assets/js/main.js?v=1.0.0" defer></script>
</body>
</html>
    <?php
}

/** Shared legal page wrapper (privacy / terms) */
function booyah_legal_page($title, $desc, $canonical, $bodyHtml, $active = '')
{
    booyah_page_head(array(
        'title'       => $title,
        'description' => $desc,
        'canonical'   => $canonical,
        'jsonld'      => array(booyah_jsonld_breadcrumb(array('Home' => booyah_base_url() . '/', 'Legal' => $canonical))),
        'active'      => $active,
    ));
    booyah_site_header($active);
    echo '<main id="main" class="legal">', $bodyHtml, '</main>';
    booyah_site_footer();
}

/** Status pill for tournaments */
function booyah_tournament_pill($status)
{
    $map = array(
        'upcoming'  => array('Upcoming', 'pill--up'),
        'live'      => array('Live Now', 'pill--live'),
        'completed' => array('Completed', 'pill--done'),
        'cancelled' => array('Cancelled', 'pill--off'),
    );
    $st = isset($map[$status]) ? $map[$status] : $map['upcoming'];
    return '<span class="pill ' . $st[1] . '"><i></i>' . $st[0] . '</span>';
}

/** One tournament card (real DB data only) */
function booyah_tournament_card($t, $featured = false)
{
    $free = ($t['entryType'] === 'free');
    $slots = (int) $t['slots'];
    $filled = (int) $t['filled'];
    $pct = $slots > 0 ? min(100, round($filled / $slots * 100)) : 0;
    ?>
<article class="tcard<?= $featured ? ' tcard--feat' : '' ?> reveal" data-id="<?= e($t['id']) ?>">
  <div class="tcard__top <?= booyah_game_class($t['game']) ?>">
    <span class="tcard__game"><?= e($t['game']) ?></span>
    <?= booyah_tournament_pill($t['status']) ?>
  </div>
  <div class="tcard__body">
    <h3 class="tcard__title"><?= e($t['title']) ?></h3>
    <div class="tcard__meta">
      <span class="chip"><?= booyah_icon('gamepad') ?><?= e($t['mode']) ?></span>
      <?php if (!empty($t['map'])): ?><span class="chip"><?= booyah_icon('flag') ?><?= e($t['map']) ?></span><?php endif; ?>
    </div>
    <div class="tcard__row"><span><?= booyah_icon('clock') ?> <?= e(booyah_format_date($t['start'])) ?></span></div>
    <div class="tcard__row tcard__row--prize">
      <span><?= booyah_icon('coins') ?> Prize Pool</span>
      <b><?= !empty($t['prize']) ? e($t['prize']) : 'To be announced' ?></b>
    </div>
    <div class="tcard__row"><span><?= booyah_icon('user') ?> Entry</span><b class="<?= $free ? 'is-free' : '' ?>"><?= $free ? 'Free' : e($t['entryFee']) ?></b></div>
    <?php if ($slots > 0): ?>
    <div class="tcard__slots">
      <div class="tcard__bar"><i style="width:<?= $pct ?>%"></i></div>
      <small><?= $filled ?>/<?= $slots ?> slots filled</small>
    </div>
    <?php endif; ?>
    <button class="btn btn--ghost btn--sm tcard__more" type="button" data-open="<?= e($t['id']) ?>">Details <?= booyah_icon('arrow') ?></button>
  </div>
</article>
    <?php
}
