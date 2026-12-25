<?php
/**
 * Booyah Esports — Binary asset emitter
 * PNG artwork (og image, app icons) ships as base64 inside
 * includes/binary-assets-*.php so the whole project stays plain text
 * (easy to host / push anywhere). On first run the real files are
 * written into assets/img/ automatically.
 */

function booyah_binary_assets()
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $cache = array();
    foreach (glob(__DIR__ . '/binary-assets-*.php') as $file) {
        $part = include $file;
        if (is_array($part)) {
            $cache = array_merge($cache, $part);
        }
    }
    return $cache;
}

function booyah_emit_binary_assets($force = false)
{
    $assets = booyah_binary_assets();
    $marker = BOOYAH_DATA . '/.assets-emitted';
    if (!$force && is_file($marker)) {
        return;
    }
    $dir = BOOYAH_ROOT . '/assets/img';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    foreach ($assets as $name => $b64) {
        $target = $dir . '/' . $name;
        if ($force || !is_file($target) || filesize($target) === 0) {
            $bin = base64_decode($b64, true);
            if ($bin !== false && strlen($bin) > 0) {
                @file_put_contents($target, $bin);
            }
        }
    }
    @mkdir(BOOYAH_DATA, 0755, true);
    @file_put_contents($marker, (string) time());
}
