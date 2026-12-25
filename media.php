<?php
/**
 * Public media server for admin-uploaded images.
 * Serves ONLY whitelisted files from data/uploads with correct headers.
 */
require_once __DIR__ . '/includes/bootstrap.php';

$name = isset($_GET['file']) ? $_GET['file'] : '';
if (!preg_match('/^[a-z0-9_\-]+\.(png|jpg|jpeg|webp|gif|svg)$/i', $name)) {
    http_response_code(400);
    exit('Bad request');
}

$path = BOOYAH_UPLOADS . '/' . $name;
if (!is_file($path)) {
    http_response_code(404);
    header('Content-Type: text/plain');
    exit('Not found');
}

$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
$types = array(
    'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
    'webp' => 'image/webp', 'gif' => 'image/gif', 'svg' => 'image/svg+xml',
);
header('Content-Type: ' . $types[$ext]);
header('Content-Length: ' . filesize($path));
header('Cache-Control: public, max-age=604800');
readfile($path);
