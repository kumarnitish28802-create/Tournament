<?php
/**
 * Booyah Esports — Settings access layer
 */

function booyah_settings($refresh = false)
{
    static $cache = null;
    if ($cache === null || $refresh) {
        $stored = booyah_store_read('settings', array());
        $cache  = booyah_deep_merge(booyah_default_settings(), $stored);
    }
    return $cache;
}

function booyah_settings_save($new)
{
    $current = booyah_store_read('settings', array());
    $merged  = booyah_deep_merge($current, is_array($new) ? $new : array());
    $ok = booyah_store_write('settings', $merged);
    booyah_settings(true); // refresh cache
    return $ok;
}

function booyah_setting($key, $default = null)
{
    $s = booyah_settings();
    if (strpos($key, '.') !== false) {
        $parts = explode('.', $key);
        $cur = $s;
        foreach ($parts as $p) {
            if (is_array($cur) && array_key_exists($p, $cur)) {
                $cur = $cur[$p];
            } else {
                return $default;
            }
        }
        return $cur;
    }
    return array_key_exists($key, $s) ? $s[$key] : $default;
}
