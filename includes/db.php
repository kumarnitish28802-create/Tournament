<?php
/**
 * Booyah Esports — JSON File Storage
 * Simple, dependency-free storage. Every store file is a .php file
 * that begins with an exit guard, so even on misconfigured servers
 * the raw data can never be executed or dumped as plain JSON.
 */

function booyah_store_path($name)
{
    $name = preg_replace('/[^a-z0-9_\-]/', '', strtolower($name));
    return BOOYAH_DATA . '/' . $name . '.json.php';
}

function booyah_store_read($name, $fallback)
{
    $path = booyah_store_path($name);
    if (!is_file($path)) {
        booyah_store_write($name, $fallback);
        return $fallback;
    }
    $raw = (string) file_get_contents($path);
    // Skip the <?php guard line, then parse from the first '[' or '{'
    $pObj = strpos($raw, '{');
    $pArr = strpos($raw, '[');
    if ($pObj === false && $pArr === false) {
        return $fallback;
    }
    if ($pObj === false) { $pos = $pArr; }
    elseif ($pArr === false) { $pos = $pObj; }
    else { $pos = min($pObj, $pArr); }
    $data = json_decode(substr($raw, $pos), true);
    return is_array($data) ? $data : $fallback;
}

function booyah_store_write($name, $data)
{
    if (!is_dir(BOOYAH_DATA)) {
        @mkdir(BOOYAH_DATA, 0755, true);
    }
    $path = booyah_store_path($name);
    $tmp  = $path . '.' . uniqid('', true) . '.tmp';
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return false;
    }
    $payload = "<?php http_response_code(403); exit('Access denied'); ?>\n" . $json;
    if (file_put_contents($tmp, $payload, LOCK_EX) === false) {
        return false;
    }
    return @rename($tmp, $path);
}

/**
 * Atomic read-modify-write. Uses a dedicated lock file so concurrent
 * requests (e.g. simultaneous APK downloads) never lose a counter tick.
 */
function booyah_store_update($name, $callback)
{
    if (!is_dir(BOOYAH_DATA)) {
        @mkdir(BOOYAH_DATA, 0755, true);
    }
    $lock = booyah_store_path($name) . '.lock';
    $fh = fopen($lock, 'c');
    if (!$fh) {
        $data = booyah_store_read($name, array());
        $result = call_user_func($callback, $data);
        if (is_array($result)) {
            $data = $result;
        }
        booyah_store_write($name, $data);
        return $result;
    }
    flock($fh, LOCK_EX);
    $data = booyah_store_read($name, array());
    $result = call_user_func($callback, $data);
    if (is_array($result)) {
        $data = $result; // callback returns the modified copy
    }
    booyah_store_write($name, $data);
    flock($fh, LOCK_UN);
    fclose($fh);
    return $result;
}

/** Recursively merge defaults with stored settings (stored wins). */
function booyah_deep_merge($defaults, $stored)
{
    if (!is_array($defaults)) {
        return $stored;
    }
    $out = $defaults;
    if (is_array($stored)) {
        foreach ($stored as $k => $v) {
            if (array_key_exists($k, $defaults) && is_array($defaults[$k]) && is_array($v)) {
                $out[$k] = booyah_deep_merge($defaults[$k], $v);
            } else {
                $out[$k] = $v;
            }
        }
    }
    return $out;
}
