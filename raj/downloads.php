<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/admin-ui.php';
booyah_require_admin();

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!booyah_csrf_valid()) {
        booyah_flash('err', 'Security check failed — please try again.');
        header('Location: /raj/downloads.php');
        exit;
    }

    /* Upload APK */
    if (isset($_POST['do_upload']) && !empty($_FILES['apk']['name'])) {
        $f = $_FILES['apk'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $err = 'Upload failed (code ' . (int) $f['error'] . '). Your server may have a size limit — use External URL mode for large APKs.';
        } elseif ((int) $f['size'] > 300 * 1024 * 1024) {
            $err = 'File too large (max 300 MB). Use External URL mode instead.';
        } else {
            $old = booyah_setting('download.fileName');
            if ($old && is_file(BOOYAH_UPLOADS . '/' . basename($old))) {
                @unlink(BOOYAH_UPLOADS . '/' . basename($old));
            }
            $fname = 'apk_' . date('Ymd') . '_' . bin2hex(random_bytes(4)) . '.apk';
            if (move_uploaded_file($f['tmp_name'], BOOYAH_UPLOADS . '/' . $fname)) {
                booyah_settings_save(array(
                    'download' => array(
                        'mode'      => 'upload',
                        'fileName'  => $fname,
                        'fileSize'  => booyah_format_bytes((int) $f['size']),
                        'version'   => trim((string) $_POST['d_version']) ?: booyah_setting('download.version'),
                        'minAndroid'=> trim((string) $_POST['d_minAndroid']) ?: booyah_setting('download.minAndroid'),
                    ),
                ));
                booyah_flash('ok', 'APK uploaded — download button is live on the site.');
                header('Location: /raj/downloads.php');
                exit;
            }
            $err = 'Could not save the uploaded file — check folder permissions on data/uploads.';
        }
    }

    /* Settings / external link */
    if (isset($_POST['do_save'])) {
        $mode = ($_POST['d_mode'] ?? 'none') === 'external' ? 'external' : (($_POST['d_mode'] ?? '') === 'upload' && booyah_setting('download.fileName') ? 'upload' : 'none');
        $extUrl = trim((string) $_POST['d_externalUrl']);
        if ($mode === 'external' && !filter_var($extUrl, FILTER_VALIDATE_URL)) {
            $err = 'External download link must be a valid URL (https://…).';
        } else {
            booyah_settings_save(array(
                'download' => array(
                    'mode'         => $mode,
                    'externalUrl'  => $extUrl,
                    'version'      => trim((string) $_POST['d_version']) ?: '1.0.0',
                    'minAndroid'   => trim((string) $_POST['d_minAndroid']) ?: '8.0',
                    'playStoreUrl' => trim((string) $_POST['d_playStoreUrl']),
                ),
            ));
            booyah_flash('ok', 'Download settings saved and published.');
            header('Location: /raj/downloads.php');
            exit;
        }
    }

    /* Reset download counter */
    if (isset($_POST['do_reset_counter'])) {
        booyah_settings_save(array('stats' => array('downloads' => 0)));
        booyah_flash('ok', 'Download counter reset to 0.');
        header('Location: /raj/downloads.php');
        exit;
    }
}

$s = booyah_settings();
$dl = $s['download'];
booyah_admin_frame('downloads', 'App & APK', 'Configure how visitors get the app — upload or external link');
?>
<?php if ($err): ?><div class="notice notice--err"><?= booyah_icon('warning') ?><span><?= e($err) ?></span></div><?php endif; ?>

<section class="acard">
  <h3><?= booyah_icon('settings') ?>Download configuration</h3>
  <form method="post" action="">
    <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
    <label class="fld"><span>Download mode</span>
      <select class="ctl" name="d_mode">
        <option value="none"<?= $dl['mode'] === 'none' ? ' selected' : '' ?>>None — show "APK coming soon"</option>
        <option value="upload"<?= $dl['mode'] === 'upload' ? ' selected' : '' ?>>Uploaded APK file<?= $dl['fileName'] ? ' (current: ' . e($dl['fileName']) . ')' : ' (no file yet)' ?></option>
        <option value="external"<?= $dl['mode'] === 'external' ? ' selected' : '' ?>>External link (Google Drive, Telegram, CDN…)</option>
      </select>
    </label>
    <div class="grid2">
      <label class="fld"><span>App version</span><input class="ctl" type="text" name="d_version" maxlength="20" value="<?= e($dl['version']) ?>"></label>
      <label class="fld"><span>Minimum Android</span><input class="ctl" type="text" name="d_minAndroid" maxlength="10" value="<?= e($dl['minAndroid']) ?>"></label>
    </div>
    <label class="fld"><span>External APK URL (only in external mode)</span><input class="ctl" type="url" name="d_externalUrl" value="<?= e($dl['externalUrl']) ?>" placeholder="https://…"></label>
    <label class="fld"><span>Google Play listing URL (optional — shows a Play Store button)</span><input class="ctl" type="url" name="d_playStoreUrl" value="<?= e($dl['playStoreUrl']) ?>" placeholder="https://play.google.com/store/apps/details?id=…"></label>
    <button class="btn btn--primary" name="do_save" value="1" type="submit"><?= booyah_icon('check') ?><span>Save Configuration</span></button>
  </form>
</section>

<section class="acard">
  <h3><?= booyah_icon('upload') ?>Upload APK (direct hosting)</h3>
  <form method="post" action="" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
    <input type="hidden" name="do_upload" value="1">
    <?php if ($dl['mode'] === 'upload' && $dl['fileName']): ?>
    <div class="apkfile">
      <?= booyah_icon('android') ?>
      <div><b><?= e($dl['fileName']) ?></b><span><?= e($dl['fileSize']) ?> · served as BooyahEsports-v<?= e($dl['version']) ?>.apk</span></div>
    </div>
    <?php endif; ?>
    <label class="fld"><span>APK file (up to 300 MB — server limits may apply)</span><input class="ctl ctl--file" type="file" name="apk" accept=".apk,application/vnd.android.package-archive"></label>
    <button class="btn btn--primary" type="submit"><?= booyah_icon('upload') ?><span>Upload &amp; Go Live</span></button>
    <p class="acard__note"><?= booyah_icon('info') ?> Shared hosting often caps uploads at 2–64 MB. For big APKs use <b>External link</b> mode (Google Drive / Telegram / your CDN) — the button works exactly the same.</p>
  </form>
</section>

<section class="acard">
  <h3><?= booyah_icon('chart') ?>Download counter</h3>
  <p class="acard__note">Real count: <b><?= number_format((int) $s['stats']['downloads']) ?></b> APK deliveries served by this site (every click on the download button is counted once the file is actually delivered).</p>
  <form method="post" action="" data-confirm="Reset the download counter to zero?">
    <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
    <button class="btn btn--danger btn--sm" name="do_reset_counter" value="1" type="submit"><?= booyah_icon('refresh') ?><span>Reset counter</span></button>
  </form>
</section>
<?php booyah_admin_end(); ?>
