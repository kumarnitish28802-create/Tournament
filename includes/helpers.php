<?php
/**
 * Booyah Esports — Helper functions
 */

/** HTML-escape (safe echo) */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Auto-detect the public base URL (scheme + host). */
function booyah_base_url()
{
    $configured = trim((string) booyah_setting('baseUrl', ''));
    if ($configured !== '') {
        return rtrim($configured, '/');
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    return ($https ? 'https' : 'http') . '://' . $host;
}

/** Resolve a settings image override to a URL (falls back to bundled art). */
function booyah_image($key, $fallback, $index = null)
{
    $img = booyah_setting('images.' . $key, '');
    if ($key === 'shots' && is_array($img)) {
        $val = isset($img[$index]) ? trim((string) $img[$index]) : '';
    } else {
        $val = trim((string) $img);
    }
    return $val !== '' ? $val : $fallback;
}

/** Social URL formatter — returns null when not configured (nothing fake). */
function booyah_social_url($name)
{
    $raw = trim((string) booyah_setting('socials.' . $name, ''));
    if ($raw === '') {
        return null;
    }
    if (strpos($raw, 'http://') === 0 || strpos($raw, 'https://') === 0) {
        return $raw;
    }
    $raw = ltrim($raw, '@');
    switch ($name) {
        case 'instagram': return 'https://instagram.com/' . $raw;
        case 'telegram':  return 'https://t.me/' . $raw;
        case 'youtube':   return 'https://youtube.com/@' . $raw;
        case 'discord':   return $raw; // full invite expected
        case 'whatsapp':  return 'https://wa.me/' . preg_replace('/\D/', '', $raw);
    }
    return $raw;
}

function booyah_format_bytes($bytes)
{
    $units = array('B', 'KB', 'MB', 'GB');
    $i = 0;
    $val = (float) $bytes;
    while ($val >= 1024 && $i < count($units) - 1) {
        $val /= 1024;
        $i++;
    }
    return round($val, 1) . ' ' . $units[$i];
}

function booyah_format_date($ts, $withTime = true)
{
    $t = is_numeric($ts) ? (int) $ts : strtotime((string) $ts);
    if (!$t) {
        return '';
    }
    return date($withTime ? 'd M Y, h:i A' : 'd M Y', $t);
}

function booyah_relative_date($ts)
{
    $t = is_numeric($ts) ? (int) $ts : strtotime((string) $ts);
    if (!$t) {
        return '';
    }
    $diff = time() - $t;
    if ($diff < 60)      return 'just now';
    if ($diff < 3600)    return floor($diff / 60) . ' min ago';
    if ($diff < 86400)   return floor($diff / 3600) . ' hr ago';
    if ($diff < 604800)  return floor($diff / 86400) . ' days ago';
    return date('d M Y', $t);
}

function booyah_id($prefix = 'id')
{
    return $prefix . '_' . date('ymd') . substr(bin2hex(random_bytes(4)), 0, 6);
}

/** CSRF token helpers */
function booyah_csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(20));
    }
    return $_SESSION['csrf'];
}

function booyah_csrf_valid($token = null)
{
    if ($token === null && isset($_POST['csrf'])) {
        $token = $_POST['csrf'];
    }
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

/** Flash messages (success / error) shown once. */
function booyah_flash($type = null, $text = null)
{
    if ($type !== null) {
        $_SESSION['flash'] = array('type' => $type, 'text' => $text);
        return null;
    }
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function booyah_game_class($game)
{
    $map = array(
        'bgmi' => 'g-bgmi', 'battlegrounds' => 'g-bgmi',
        'free fire' => 'g-ff', 'ff' => 'g-ff',
        'call of duty' => 'g-codm', 'cod' => 'g-codm', 'codm' => 'g-codm',
        'valorant' => 'g-val',
    );
    $g = strtolower(trim((string) $game));
    foreach ($map as $needle => $class) {
        if (strpos($g, $needle) !== false) {
            return $class;
        }
    }
    return 'g-other';
}

/** Raw icon paths (for sprite symbols). */
function booyah_icon_path($name)
{
    static $icons = array(
        'trophy'   => '<path d="M8 21h8M12 17v4M7 4h10v4a5 5 0 0 1-10 0V4z"/><path d="M7 5H4a1 1 0 0 0-1 1c0 2.6 2 4.2 4 4.5M17 5h3a1 1 0 0 1 1 1c0 2.6-2 4.2-4 4.5"/>',
        'zap'      => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
        'shield'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 11.5 11.5 14 15.5 9.5"/>',
        'users'    => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
        'android'  => '<path d="M5 10.5 3.5 8a.7.7 0 0 1 1.2-.7l1.6 2.6a9 9 0 0 1 11.4 0L19.3 7.3a.7.7 0 0 1 1.2.7L19 10.5"/><path d="M4.5 10.5h15V17a3 3 0 0 1-3 3h-9a3 3 0 0 1-3-3z"/><circle cx="9" cy="8.6" r=".4" fill="currentColor"/><circle cx="15" cy="8.6" r=".4" fill="currentColor"/><path d="M4.5 13.5H2m19.5 0H24" transform="translate(-1.5)"/>',
        'gamepad'  => '<rect x="2" y="7" width="20" height="11" rx="5.5"/><path d="M7 11v3M5.5 12.5h3"/><circle cx="15.5" cy="11" r=".6" fill="currentColor"/><circle cx="18" cy="13.5" r=".6" fill="currentColor"/>',
        'chart'    => '<path d="M3 17l5-5 4 3 8-9"/><path d="M15 6h5v5"/>',
        'bell'     => '<path d="M18 8a6 6 0 1 0-12 0c0 7-3 8-3 8h18s-3-1-3-8"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/>',
        'headset'  => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="14" width="4" height="6" rx="1.5"/><rect x="17" y="14" width="4" height="6" rx="1.5"/><path d="M21 17v1a3 3 0 0 1-3 3h-4"/>',
        'coins'    => '<circle cx="8" cy="8" r="6"/><path d="M9.5 6.5h-3a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-3"/><path d="M8 3.5v11"/><circle cx="17.5" cy="15.5" r="4.5"/><path d="M17.5 13.5v4M15.7 15.5h3.6"/>',
        'lock'     => '<rect x="4" y="11" width="16" height="10" rx="3"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
        'mail'     => '<rect x="2" y="4" width="20" height="16" rx="3"/><polyline points="22 7 12 13.5 2 7"/>',
        'settings' => '<circle cx="12" cy="12" r="3.2"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M18.7 5.3l-2.1 2.1M7.4 16.6l-2.1 2.1"/>',
        'layout'   => '<rect x="3" y="3" width="18" height="18" rx="3"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="9" x2="9" y2="21"/>',
        'inbox'    => '<polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
        'image'    => '<rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="2"/><path d="m3 17 5-5 4 4 3-3 6 6"/>',
        'grid'     => '<rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="8" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/><rect x="13" y="13" width="8" height="8" rx="2"/>',
        'plus'     => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'edit'     => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/>',
        'trash'    => '<polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
        'eye'      => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>',
        'check'    => '<polyline points="20 6 9 17 4 12"/>',
        'x'        => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
        'arrow'    => '<path d="M5 12h14M13 5l7 7-7 7"/>',
        'info'     => '<circle cx="12" cy="12" r="9"/><line x1="12" y1="11" x2="12" y2="16"/><circle cx="12" cy="8" r=".6" fill="currentColor"/>',
        'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
        'star'     => '<polygon points="12 2 15.1 8.6 22 9.6 17 14.4 18.2 21.4 12 18 5.8 21.4 7 14.4 2 9.6 8.9 8.6"/>',
        'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'external' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
        'user'     => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'mic'      => '<rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10a7 7 0 0 0 14 0"/><line x1="12" y1="17" x2="12" y2="21"/>',
        'flag'     => '<path d="M4 22V4s1.5-1.5 5-1.5S13 5 16.5 5 20 3.5 20 3.5V14s-1.5 1.5-5 1.5S11 13 7.5 13 4 14.5 4 14.5"/>',
        'warning'  => '<path d="M12 3 2.5 20h19L12 3z"/><line x1="12" y1="10" x2="12" y2="14"/><circle cx="12" cy="17" r=".6" fill="currentColor"/>',
        'refresh'  => '<path d="M21 12a9 9 0 1 1-2.6-6.3"/><polyline points="21 3 21 9 15 9"/>',
    );
    $path = isset($icons[$name]) ? $icons[$name] : $icons['info'];
    return $path;
}

/** Brand icons (fill-based). */
function booyah_brand_icon_path($name)
{
    static $brands = array(
        'instagram' => '<path d="M12 2.2c3.2 0 3.6.01 4.85.07 1.17.05 1.8.25 2.23.42.56.22.96.48 1.38.9.42.42.68.82.9 1.38.17.42.37 1.06.42 2.23.06 1.26.07 1.64.07 4.85s-.01 3.6-.07 4.85c-.05 1.17-.25 1.8-.42 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.17-1.06.37-2.23.42-1.26.06-1.64.07-4.85.07s-3.6-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.42a3.8 3.8 0 0 1-1.38-.9 3.8 3.8 0 0 1-.9-1.38c-.17-.42-.37-1.06-.42-2.23C2.21 15.6 2.2 15.2 2.2 12s.01-3.6.07-4.85c.05-1.17.25-1.8.42-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.17 1.06-.37 2.23-.42C8.4 2.21 8.8 2.2 12 2.2m0-2.2C8.74 0 8.33.02 7.05.08 5.78.14 4.9.35 4.14.65c-.79.3-1.46.72-2.13 1.38A5.9 5.9 0 0 0 .63 4.16C.33 4.92.12 5.8.06 7.07.01 8.33 0 8.74 0 12s.02 3.67.08 4.95c.06 1.27.27 2.15.57 2.91.3.79.72 1.46 1.38 2.13a5.9 5.9 0 0 0 2.13 1.38c.76.3 1.64.51 2.91.57C8.33 23.98 8.74 24 12 24s3.67-.02 4.95-.08c1.27-.06 2.15-.27 2.91-.57a5.9 5.9 0 0 0 2.13-1.38 5.9 5.9 0 0 0 1.38-2.13c.3-.76.51-1.64.57-2.91.06-1.28.08-1.69.08-4.95s-.02-3.67-.08-4.95c-.06-1.27-.27-2.15-.57-2.91a5.9 5.9 0 0 0-1.38-2.13A5.9 5.9 0 0 0 19.84.63c-.76-.3-1.64-.51-2.91-.57C15.65.01 15.24 0 12 0zm0 5.84A6.16 6.16 0 1 0 18.16 12 6.16 6.16 0 0 0 12 5.84zm0 10.16A4 4 0 1 1 16 12a4 4 0 0 1-4 4zm7.85-10.4a1.44 1.44 0 1 1-2.88 0 1.44 1.44 0 0 1 2.88 0z"/>',
        'telegram' => '<path d="M12 0A12 12 0 1 0 24 12 12 12 0 0 0 12 0zm5.9 7.23-2.09 9.84c-.16.7-.58.87-1.17.54l-3.22-2.37-1.55 1.5c-.17.17-.32.32-.65.32l.23-3.28 5.98-5.4c.26-.23-.06-.36-.4-.13l-7.4 4.66-3.19-1c-.7-.21-.7-.7.15-1.03l12.47-4.8c.58-.21 1.08.13.84 1.15z"/>',
        'youtube'  => '<path d="M23.5 6.19a3.02 3.02 0 0 0-2.12-2.14C19.5 3.55 12 3.55 12 3.55s-7.5 0-9.38.5A3.02 3.02 0 0 0 .5 6.19C0 8.07 0 12 0 12s0 3.93.5 5.81a3.02 3.02 0 0 0 2.12 2.14c1.87.5 9.38.5 9.38.5s7.5 0 9.38-.5a3.02 3.02 0 0 0 2.12-2.14C24 15.93 24 12 24 12s0-3.93-.5-5.81zM9.55 15.57V8.43L15.82 12l-6.27 3.57z"/>',
        'discord'  => '<path d="M20.32 4.37a19.8 19.8 0 0 0-4.89-1.52.07.07 0 0 0-.08.04c-.21.37-.44.86-.61 1.24a18.3 18.3 0 0 0-5.49 0c-.16-.4-.41-.87-.62-1.24a.08.08 0 0 0-.08-.04A19.74 19.74 0 0 0 3.68 4.37a.07.07 0 0 0-.03.03C.53 9.05-.32 13.58.1 18.06a.08.08 0 0 0 .03.05 19.9 19.9 0 0 0 6 3.03.08.08 0 0 0 .08-.03 14.2 14.2 0 0 0 1.23-1.99.08.08 0 0 0-.04-.11 13.1 13.1 0 0 1-1.87-.89.08.08 0 0 1-.01-.13c.13-.09.25-.19.37-.29a.07.07 0 0 1 .08-.01c3.93 1.79 8.18 1.79 12.06 0a.07.07 0 0 1 .08.01c.12.1.25.2.37.29a.08.08 0 0 1-.01.13c-.6.35-1.22.64-1.87.89a.08.08 0 0 0-.04.1c.36.7.77 1.36 1.22 1.99a.08.08 0 0 0 .08.03 19.84 19.84 0 0 0 6-3.03.08.08 0 0 0 .04-.06c.5-5.18-.84-9.67-3.55-13.66a.06.06 0 0 0-.03-.03zM8.02 15.33c-1.18 0-2.16-1.08-2.16-2.42 0-1.33.96-2.42 2.16-2.42 1.21 0 2.18 1.1 2.16 2.42 0 1.34-.96 2.42-2.16 2.42zm7.97 0c-1.18 0-2.15-1.08-2.15-2.42 0-1.33.95-2.42 2.15-2.42 1.21 0 2.18 1.1 2.16 2.42 0 1.34-.95 2.42-2.16 2.42z"/>',
        'whatsapp' => '<path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.47-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.53.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.48-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.87 1.21 3.07.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.62.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.18-1.42-.08-.12-.28-.2-.57-.34M12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.9-9.88 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.89 9.88m8.41-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9a11.82 11.82 0 0 0-3.48-8.41z"/>',
        'googleplay' => '<path d="M1.57.81A1.85 1.85 0 0 0 1 2.13v19.74c0 .52.2.98.57 1.32l.07.06L12.7 12.2v-.4L1.64.75z"/><path d="M16.24 15.75 12.7 12.2v-.4l3.54-3.55.08.05 4.2 2.39c1.2.68 1.2 1.79 0 2.47l-4.2 2.39z"/><path d="m16.32 15.7-3.62-3.5L1.57 23.19a1.46 1.46 0 0 0 2.05.05l12.7-7.54"/><path d="m16.32 8.3-12.7-7.4A1.46 1.46 0 0 0 1.57.8L12.7 12.2z"/>',
    );
    return isset($brands[$name]) ? $brands[$name] : '';
}
function booyah_icon($name, $class = 'ic')
{
    return '<svg class="' . e($class) . '" aria-hidden="true"><use href="#i-' . e($name) . '"/></svg>';
}
