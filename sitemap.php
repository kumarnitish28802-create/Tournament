<?php
/**
 * Dynamic XML sitemap — real pages + real tournament anchors.
 */
require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/xml; charset=UTF-8');
$base = booyah_base_url();
$today = date('Y-m-d');

$urls = array(
    array('loc' => $base . '/', 'priority' => '1.0', 'freq' => 'daily'),
    array('loc' => $base . '/download.php', 'priority' => '0.9', 'freq' => 'weekly'),
    array('loc' => $base . '/tournaments.php', 'priority' => '0.9', 'freq' => 'daily'),
    array('loc' => $base . '/contact.php', 'priority' => '0.6', 'freq' => 'monthly'),
    array('loc' => $base . '/privacy.php', 'priority' => '0.3', 'freq' => 'yearly'),
    array('loc' => $base . '/terms.php', 'priority' => '0.3', 'freq' => 'yearly'),
);

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url><loc>" . htmlspecialchars($u['loc']) . "</loc><lastmod>{$today}</lastmod><changefreq>{$u['freq']}</changefreq><priority>{$u['priority']}</priority></url>\n";
}
echo '</urlset>' . "\n";
