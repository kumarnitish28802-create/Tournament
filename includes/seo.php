<?php
/**
 * Booyah Esports — SEO / AEO / GEO head builder
 * Meta tags, Open Graph, Twitter cards, canonical, JSON-LD.
 */

function booyah_page_head($opts)
{
    $base   = booyah_base_url();
    $s      = booyah_settings();

    $title       = isset($opts['title']) ? $opts['title'] : $s['seo']['title'];
    $description = isset($opts['description']) ? $opts['description'] : $s['seo']['description'];
    $canonical   = isset($opts['canonical']) ? $opts['canonical'] : $base . '/';
    $ogType      = isset($opts['ogType']) ? $opts['ogType'] : 'website';
    $noindex     = !empty($opts['noindex']);
    $jsonld      = isset($opts['jsonld']) && is_array($opts['jsonld']) ? $opts['jsonld'] : array();
    $ogImage     = strpos($opts['ogImage'] ?? '', 'http') === 0 ? $opts['ogImage'] : $base . ($opts['ogImage'] ?? '/assets/img/og-image.png');
    $bodyClass   = isset($opts['bodyClass']) ? $opts['bodyClass'] : '';
    $activeNav   = isset($opts['active']) ? $opts['active'] : '';

    $keywords = trim((string) $s['seo']['keywords']);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<?php if ($keywords !== ''): ?><meta name="keywords" content="<?= e($keywords) ?>">
<?php endif; ?>
<meta name="author" content="<?= e($s['siteName']) ?>">
<meta name="robots" content="<?= $noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1' ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="theme-color" content="#070b16">
<meta name="geo.region" content="IN">
<meta name="geo.placename" content="India">

<link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/img/icon-32.png">
<link rel="apple-touch-icon" href="/assets/img/icon-180.png">
<link rel="manifest" href="/manifest.webmanifest">

<meta property="og:type" content="<?= e($ogType) ?>">
<meta property="og:site_name" content="<?= e($s['siteName']) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="en_IN">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($description) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;700;800;900&amp;family=Rajdhani:wght@500;600;700&amp;family=Inter:wght@300;400;500;600;700&amp;display=swap">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;700;800;900&amp;family=Rajdhani:wght@500;600;700&amp;family=Inter:wght@300;400;500;600;700&amp;display=swap">
<link rel="stylesheet" href="/assets/css/style.css?v=1.0.0">
<?php foreach ($jsonld as $ld): ?>
<script type="application/ld+json"><?= $ld ?></script>
<?php endforeach; ?>
</head>
<body<?= $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : '' ?>>
<a class="skip-link" href="#main">Skip to content</a>
<?php booyah_sprite(); ?>
<?php
}

/** Shared inline SVG sprite for <use> references. */
function booyah_sprite()
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;
    $names = array('trophy','zap','shield','users','download','android','gamepad','chart','bell','headset','coins','mail','settings','layout','inbox','image','grid','plus','edit','trash','eye','check','x','arrow','info','clock','star','logout','external','user','mic','flag','warning','refresh');
    $brands = array('instagram','telegram','youtube','discord','whatsapp','googleplay');
    echo '<svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">';
    foreach ($names as $name) {
        echo '<symbol id="i-' . $name . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'
            . booyah_icon_path($name) . '</symbol>';
    }
    foreach ($brands as $name) {
        echo '<symbol id="i-' . $name . '" viewBox="0 0 24 24" fill="currentColor" stroke="none">'
            . booyah_brand_icon_path($name) . '</symbol>';
    }
    echo '</svg>';
}
