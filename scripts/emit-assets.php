<?php
/**
 * One-time helper: extract bundled PNG assets (og image, icons)
 * from includes/binary-assets-*.php into assets/img/.
 * Usually not needed — the site does this automatically on first run.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/assets.php';

booyah_emit_binary_assets(true);
echo "Assets extracted to assets/img/\n";
