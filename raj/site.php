<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/admin-ui.php';
booyah_require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!booyah_csrf_valid()) {
        booyah_flash('err', 'Security check failed — please try again.');
        header('Location: /raj/site.php');
        exit;
    }
    $new = array(
        'siteName'     => trim((string) $_POST['siteName']),
        'shortName'    => trim((string) $_POST['shortName']),
        'tagline'      => trim((string) $_POST['tagline']),
        'baseUrl'      => trim((string) $_POST['baseUrl']),
        'heroBadge'    => trim((string) $_POST['heroBadge']),
        'heroTitle1'   => trim((string) $_POST['heroTitle1']),
        'heroTitle2'   => trim((string) $_POST['heroTitle2']),
        'heroAccent'   => trim((string) $_POST['heroAccent']),
        'heroSubtitle' => trim((string) $_POST['heroSubtitle']),
        'about'        => trim((string) $_POST['about']),
        'contactEmail' => trim((string) $_POST['contactEmail']),
        'supportNote'  => trim((string) $_POST['supportNote']),
        'games'        => array_values(array_filter(array_map('trim', explode(',', (string) $_POST['games'])))),
        'socials'      => array(
            'instagram' => trim((string) $_POST['soc_instagram']),
            'telegram'  => trim((string) $_POST['soc_telegram']),
            'youtube'   => trim((string) $_POST['soc_youtube']),
            'discord'   => trim((string) $_POST['soc_discord']),
            'whatsapp'  => trim((string) $_POST['soc_whatsapp']),
        ),
        'seo'          => array(
            'title'       => trim((string) $_POST['seoTitle']),
            'description' => trim((string) $_POST['seoDescription']),
            'keywords'    => trim((string) $_POST['seoKeywords']),
        ),
    );
    if ($new['siteName'] === '') $new['siteName'] = 'Booyah Esports';
    if ($new['shortName'] === '') $new['shortName'] = 'Booyah';
    if ($new['seoTitle'] === '') unset($new['seo']); // keep existing when emptied

    booyah_settings_save($new);
    booyah_flash('ok', 'Site content saved and published instantly.');
    header('Location: /raj/site.php');
    exit;
}

$s = booyah_settings();
booyah_admin_frame('site', 'Site Content', 'Hero copy, about, games list, contact & socials, SEO defaults');
?>
<form method="post" action="">
  <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">

  <section class="acard">
    <h3><?= booyah_icon('grid') ?>Brand</h3>
    <div class="grid2">
      <label class="fld"><span>Site name</span><input class="ctl" type="text" name="siteName" maxlength="60" value="<?= e($s['siteName']) ?>"></label>
      <label class="fld"><span>Short name (logo wordmark)</span><input class="ctl" type="text" name="shortName" maxlength="20" value="<?= e($s['shortName']) ?>"></label>
    </div>
    <label class="fld"><span>Tagline</span><input class="ctl" type="text" name="tagline" maxlength="160" value="<?= e($s['tagline']) ?>"></label>
    <label class="fld"><span>Base URL (leave empty for auto-detect — set only behind proxy/CDN)</span><input class="ctl" type="url" name="baseUrl" placeholder="https://yourdomain.com" value="<?= e($s['baseUrl']) ?>"></label>
  </section>

  <section class="acard">
    <h3><?= booyah_icon('zap') ?>Hero section</h3>
    <div class="grid2">
      <label class="fld"><span>Badge</span><input class="ctl" type="text" name="heroBadge" maxlength="80" value="<?= e($s['heroBadge']) ?>"></label>
      <label class="fld"><span>Accent word (gradient)</span><input class="ctl" type="text" name="heroAccent" maxlength="24" value="<?= e($s['heroAccent']) ?>"></label>
      <label class="fld"><span>Title line 1</span><input class="ctl" type="text" name="heroTitle1" maxlength="40" value="<?= e($s['heroTitle1']) ?>"></label>
      <label class="fld"><span>Title line 2</span><input class="ctl" type="text" name="heroTitle2" maxlength="40" value="<?= e($s['heroTitle2']) ?>"></label>
    </div>
    <label class="fld"><span>Hero subtitle</span><textarea class="ctl" name="heroSubtitle" rows="3" maxlength="400"><?= e($s['heroSubtitle']) ?></textarea></label>
    <label class="fld"><span>About text (footer + Organization schema)</span><textarea class="ctl" name="about" rows="4" maxlength="600"><?= e($s['about']) ?></textarea></label>
  </section>

  <section class="acard">
    <h3><?= booyah_icon('gamepad') ?>Supported games</h3>
    <label class="fld"><span>Comma separated list (shown in ticker, filters and FAQ)</span><input class="ctl" type="text" name="games" value="<?= e(implode(', ', $s['games'])) ?>"></label>
  </section>

  <section class="acard">
    <h3><?= booyah_icon('mail') ?>Contact &amp; socials</h3>
    <div class="grid2">
      <label class="fld"><span>Support email</span><input class="ctl" type="email" name="contactEmail" value="<?= e($s['contactEmail']) ?>"></label>
      <label class="fld"><span>Support note (response time promise)</span><input class="ctl" type="text" name="supportNote" maxlength="120" value="<?= e($s['supportNote']) ?>"></label>
    </div>
    <div class="grid3">
      <label class="fld"><span>Instagram (username or URL)</span><input class="ctl" type="text" name="soc_instagram" value="<?= e($s['socials']['instagram']) ?>" placeholder="@booyahesports"></label>
      <label class="fld"><span>Telegram</span><input class="ctl" type="text" name="soc_telegram" value="<?= e($s['socials']['telegram']) ?>" placeholder="@booyahesports"></label>
      <label class="fld"><span>YouTube</span><input class="ctl" type="text" name="soc_youtube" value="<?= e($s['socials']['youtube']) ?>" placeholder="@booyahesports"></label>
      <label class="fld"><span>Discord (full invite URL)</span><input class="ctl" type="text" name="soc_discord" value="<?= e($s['socials']['discord']) ?>" placeholder="https://discord.gg/…"></label>
      <label class="fld"><span>WhatsApp (91XXXXXXXXXX)</span><input class="ctl" type="text" name="soc_whatsapp" value="<?= e($s['socials']['whatsapp']) ?>" placeholder="919876543210"></label>
    </div>
    <p class="acard__note"><?= booyah_icon('info') ?> Empty social fields stay hidden on the site — nothing fake is ever shown.</p>
  </section>

  <section class="acard">
    <h3><?= booyah_icon('layout') ?>SEO defaults (used when a page has none)</h3>
    <label class="fld"><span>Default title</span><input class="ctl" type="text" name="seoTitle" maxlength="70" value="<?= e($s['seo']['title']) ?>"></label>
    <label class="fld"><span>Default description</span><textarea class="ctl" name="seoDescription" rows="2" maxlength="180"><?= e($s['seo']['description']) ?></textarea></label>
    <label class="fld"><span>Keywords</span><input class="ctl" type="text" name="seoKeywords" maxlength="200" value="<?= e($s['seo']['keywords']) ?>"></label>
  </section>

  <div class="row-btns">
    <button class="btn btn--primary btn--lg" type="submit"><?= booyah_icon('check') ?><span>Save &amp; Publish Instantly</span></button>
    <a class="btn btn--ghost" href="/" target="_blank" rel="noopener"><?= booyah_icon('external') ?><span>Preview Site</span></a>
  </div>
</form>
<?php booyah_admin_end(); ?>
