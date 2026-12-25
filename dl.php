<?php
/**
 * Public APK delivery — real counter, real file, honest states.
 */
require_once __DIR__ . '/includes/bootstrap.php';

$s = booyah_settings();
$dl = $s['download'];

if ($dl['mode'] === 'external' && filter_var($dl['externalUrl'], FILTER_VALIDATE_URL)) {
    booyah_store_update('settings', function ($set) {
        if (!isset($set['stats']) || !is_array($set['stats'])) $set['stats'] = array('downloads' => 0);
        $set['stats']['downloads'] = (int) $set['stats']['downloads'] + 1;
        return $set;
    });
    header('Location: ' . $dl['externalUrl']);
    exit;
}

if ($dl['mode'] === 'upload' && $dl['fileName'] !== '') {
    $file = BOOYAH_UPLOADS . '/' . basename($dl['fileName']);
    if (is_file($file)) {
        booyah_store_update('settings', function ($set) {
            if (!isset($set['stats']) || !is_array($set['stats'])) $set['stats'] = array('downloads' => 0);
            $set['stats']['downloads'] = (int) $set['stats']['downloads'] + 1;
            return $set;
        });
        $name = 'BooyahEsports-v' . preg_replace('/[^0-9A-Za-z.\-]/', '', $dl['version']) . '.apk';
        header('Content-Description: File Transfer');
        header('Content-Type: application/vnd.android.package-archive');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . filesize($file));
        header('Cache-Control: no-store');
        readfile($file);
        exit;
    }
}

/* Honest fallback — APK not published yet */
http_response_code(404);
booyah_gate_check();
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>APK not available yet — Booyah Esports</title>
<meta name="robots" content="noindex">
<link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;800&amp;family=Rajdhani:wght@600;700&amp;family=Inter:wght@400;500&amp;display=swap">
<link rel="stylesheet" href="/assets/css/style.css?v=1.0.0">
</head><body class="gate-body">
<?php booyah_sprite(); ?>
<div class="gate"><div class="gate__inner">
  <img class="gate__logo" src="/assets/img/logo.svg" alt="Booyah Esports" width="100" height="100">
  <h1 class="gate__title">APK not published yet</h1>
  <p class="gate__msg">The download link is not live at this moment. Please check back soon.</p>
  <a class="btn btn--ghost" href="/download.php"><?= booyah_icon('arrow') ?> Back to Download Page</a>
</div></div>
</body></html>
