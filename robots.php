<?php
/**
 * Dynamic robots.txt — works on any domain automatically.
 * .htaccess rewrites /robots.txt to this file.
 */
require_once __DIR__ . '/includes/bootstrap.php';
header('Content-Type: text/plain; charset=UTF-8');
$base = booyah_base_url();

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /raj/\n";
echo "Disallow: /data/\n";
echo "Disallow: /includes/\n\n";
echo "# AI / answer-engine crawlers welcome (GEO)\n";
foreach (array('GPTBot', 'ClaudeBot', 'PerplexityBot', 'Google-Extended', 'CCBot') as $bot) {
    echo "User-agent: {$bot}\nAllow: /\n\n";
}
echo "Sitemap: {$base}/sitemap.php\n";
