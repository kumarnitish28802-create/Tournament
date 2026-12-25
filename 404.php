<?php
require_once __DIR__ . '/includes/bootstrap.php';
booyah_gate_check();
http_response_code(404);
$s = booyah_settings();
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>404 — Page Not Found | Booyah Esports</title>
<meta name="robots" content="noindex, follow">
<meta name="description" content="This page could not be found. Head back to the Booyah Esports arena.">
<link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;800;900&amp;family=Rajdhani:wght@600;700&amp;family=Inter:wght@400;500&amp;display=swap">
<link rel="stylesheet" href="/assets/css/style.css?v=1.0.0">
</head><body class="gate-body">
<?php booyah_sprite(); ?>
<div class="gate"><div class="gate__inner">
  <img class="gate__logo" src="/assets/img/logo.svg" alt="Booyah Esports" width="100" height="100">
  <div class="gate__code">404</div>
  <h1 class="gate__title">Wrong drop zone, player</h1>
  <p class="gate__msg">The page you are looking for got eliminated from the lobby.</p>
  <div class="gate__row">
    <a class="btn btn--primary" href="/"><?= booyah_icon('arrow') ?> Back to Home</a>
    <a class="btn btn--ghost" href="/download.php"><?= booyah_icon('download') ?> Download App</a>
  </div>
</div></div>
</body></html>
