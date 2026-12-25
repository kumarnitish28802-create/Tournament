<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/admin-ui.php';
booyah_require_admin();

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!booyah_csrf_valid()) {
        booyah_flash('err', 'Security check failed — please try again.');
        header('Location: /raj/media.php');
        exit;
    }

    /* Image URL save */
    if (isset($_POST['do_save_urls'])) {
        booyah_settings_save(array('images' => array(
            'logo'    => trim((string) $_POST['img_logo']),
            'heroApp' => trim((string) $_POST['img_hero']),
            'shots'   => array(
                trim((string) $_POST['img_shot1']),
                trim((string) $_POST['img_shot2']),
                trim((string) $_POST['img_shot3']),
            ),
            'og'      => trim((string) $_POST['img_og']),
        )));
        booyah_flash('ok', 'Image URLs saved and published.');
        header('Location: /raj/media.php');
        exit;
    }

    /* Upload an image to a slot */
    if (isset($_POST['do_upload'])) {
        $slot = preg_replace('/[^a-z0-9_]/', '', (string) $_POST['slot']);
        $allowed = array('logo', 'heroApp', 'shot1', 'shot2', 'shot3', 'og');
        if (!in_array($slot, $allowed, true)) {
            $err = 'Unknown slot.';
        } elseif (empty($_FILES['img']['name']) || $_FILES['img']['error'] !== UPLOAD_ERR_OK) {
            $err = 'Upload failed — choose an image file first (server limits may apply).';
        } else {
            $info = @getimagesize($_FILES['img']['tmp_name']);
            if ($info === false) {
                $err = 'That file is not a valid image (png / jpg / webp / gif).';
            } else {
                $ext = image_type_to_extension($info[2], false);
                if ($ext === 'bmp') { $ext = ''; }
                $fname = 'img_' . $slot . '_' . bin2hex(random_bytes(4)) . '.' . ($ext ?: 'png');
                if (move_uploaded_file($_FILES['img']['tmp_name'], BOOYAH_UPLOADS . '/' . $fname)) {
                    $url = '/media.php?file=' . $fname;
                    if ($slot === 'shot1' || $slot === 'shot2' || $slot === 'shot3') {
                        $shots = booyah_setting('images.shots', array('', '', ''));
                        $idx = (int) substr($slot, 4) - 1;
                        $shots[$idx] = $url;
                        booyah_settings_save(array('images' => array('shots' => $shots)));
                    } else {
                        booyah_settings_save(array('images' => array($slot => $url)));
                    }
                    booyah_flash('ok', 'Image uploaded and applied — live on the site now.');
                    header('Location: /raj/media.php');
                    exit;
                }
                $err = 'Could not save the file — check folder permissions on data/uploads.';
            }
        }
    }
}

$s = booyah_settings();
$img = $s['images'];

$slots = array(
    array('logo', 'img_logo', 'Logo mark', 'Square — 512×512 recommended. Header, footer, login & gate pages.', booyah_image('logo', '/assets/img/logo.svg'), $img['logo']),
    array('heroApp', 'img_hero', 'Hero app art', 'Phone screen art — 720×1560 (9:19.5). Shown inside the hero phone.', booyah_image('heroApp', '/assets/img/app-hero.svg'), $img['heroApp']),
    array('shot1', 'img_shot1', 'Screenshot 1 — Tournament Lobby', '720×1560.', booyah_image('shots', '/assets/img/shot-1.svg', 0), $img['shots'][0]),
    array('shot2', 'img_shot2', 'Screenshot 2 — Match Details', '720×1560.', booyah_image('shots', '/assets/img/shot-2.svg', 1), $img['shots'][1]),
    array('shot3', 'img_shot3', 'Screenshot 3 — Results & Ranks', '720×1560.', booyah_image('shots', '/assets/img/shot-3.svg', 2), $img['shots'][2]),
    array('og', 'img_og', 'Social share image (og)', '1200×630 PNG — WhatsApp / Telegram / Twitter link preview.', booyah_image('og', '/assets/img/og-image.png'), $img['og']),
);

booyah_admin_frame('media', 'Media', 'Replace the bundled artwork with your own — instantly');
?>
<?php if ($err): ?><div class="notice notice--err"><?= booyah_icon('warning') ?><span><?= e($err) ?></span></div><?php endif; ?>

<section class="acard">
  <h3><?= booyah_icon('image') ?>Upload to a slot</h3>
  <p class="acard__note"><?= booyah_icon('info') ?> Pick a file and press the slot's upload button — the image is applied immediately and goes live. Empty slot = bundled branded artwork.</p>
  <div class="media-grid">
    <?php foreach ($slots as $sl): list($key, $urlField, $label, $hint, $cur, $curVal) = $sl; ?>
    <div class="slot">
      <div class="slot__prev"><img src="<?= e($cur) ?>" alt="<?= e($label) ?> current"></div>
      <b><?= e($label) ?></b>
      <small><?= e($hint) ?></small>
      <form method="post" action="" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
        <input type="hidden" name="do_upload" value="1">
        <input type="hidden" name="slot" value="<?= e($key) ?>">
        <input class="ctl ctl--file" type="file" name="img" accept="image/*" required>
        <button class="btn btn--ghost btn--sm" type="submit"><?= booyah_icon('upload') ?><span>Upload</span></button>
      </form>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="acard">
  <h3><?= booyah_icon('edit') ?>…or set image URLs manually</h3>
  <form method="post" action="">
    <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
    <input type="hidden" name="do_save_urls" value="1">
    <div class="grid2">
      <?php foreach ($slots as $sl): list($key, $urlField, $label, $hint, $cur, $curVal) = $sl; ?>
      <label class="fld"><span><?= e($label) ?> URL</span><input class="ctl" type="text" name="<?= e($urlField) ?>" value="<?= e($curVal) ?>"></label>
      <?php endforeach; ?>
    </div>
    <button class="btn btn--primary" type="submit"><?= booyah_icon('check') ?><span>Save URLs</span></button>
  </form>
  <p class="acard__note"><?= booyah_icon('info') ?> Uploaded files live in <code>data/uploads/</code> and are served via <code>/media.php?file=…</code>. Uploaded paths are filled into these fields automatically after upload.</p>
</section>
<?php booyah_admin_end(); ?>
