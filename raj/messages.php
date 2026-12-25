<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/admin-ui.php';
booyah_require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!booyah_csrf_valid()) {
        booyah_flash('err', 'Security check failed — please try again.');
        header('Location: /raj/messages.php');
        exit;
    }
    $id = preg_replace('/[^a-z0-9_\-]/i', '', (string) ($_POST['id'] ?? ''));
    if (isset($_POST['do_read'])) {
        booyah_store_update('messages', function ($list) use ($id) {
            foreach ($list as $i => $m) { if ($m['id'] === $id) { $list[$i]['read'] = true; } }
            return $list;
        });
    }
    if (isset($_POST['do_unread'])) {
        booyah_store_update('messages', function ($list) use ($id) {
            foreach ($list as $i => $m) { if ($m['id'] === $id) { $list[$i]['read'] = false; } }
            return $list;
        });
    }
    if (isset($_POST['do_delete'])) {
        booyah_store_update('messages', function ($list) use ($id) {
            return array_values(array_filter($list, function ($m) use ($id) { return $m['id'] !== $id; }));
        });
    }
    header('Location: /raj/messages.php');
    exit;
}

$list = booyah_store_read('messages', array());
usort($list, function ($a, $b) { return $b['time'] <=> $a['time']; });
$unread = count(array_filter($list, function ($m) { return empty($m['read']); }));

booyah_admin_frame('messages', 'Messages', $unread . ' unread of ' . count($list) . ' — contact form + launch notifications');
?>
<?php if ($list): ?>
<?php foreach ($list as $m): ?>
<article class="msg<?= empty($m['read']) ? ' is-unread' : '' ?>" id="m-<?= e($m['id']) ?>">
  <header class="msg__head">
    <div class="msg__who">
      <b><?= e($m['name']) ?></b>
      <a href="mailto:<?= e($m['email']) ?>" class="msg__mail"><?= e($m['email']) ?></a>
      <span class="tag"><?= e($m['topic']) ?></span>
      <?php if (empty($m['read'])): ?><span class="pill pill--live"><i></i>NEW</span><?php endif; ?>
    </div>
    <time><?= e(booyah_format_date($m['time'])) ?></time>
  </header>
  <p class="msg__body"><?= nl2br(e($m['message'])) ?></p>
  <footer class="msg__foot">
    <span class="muted"><?= booyah_icon('info') ?> IP <?= e($m['ip'] ?: 'hidden') ?></span>
    <div class="row-btns row-btns--sm">
      <a class="btn btn--ghost btn--sm" href="mailto:<?= e($m['email']) ?>?subject=Re: <?= e(rawurlencode($m['topic'])) ?>"><?= booyah_icon('mail') ?><span>Reply by email</span></a>
      <form method="post" action="">
        <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= e($m['id']) ?>">
        <button class="btn btn--ghost btn--sm" name="do_read" value="1" type="submit"><?= booyah_icon('check') ?><span>Mark read</span></button>
        <button class="btn btn--ghost btn--sm" name="do_unread" value="1" type="submit"><?= booyah_icon('eye') ?><span>Unread</span></button>
      </form>
      <form method="post" action="" data-confirm="Delete this message permanently?">
        <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= e($m['id']) ?>">
        <button class="btn btn--danger btn--sm" name="do_delete" value="1" type="submit"><?= booyah_icon('trash') ?><span>Delete</span></button>
      </form>
    </div>
  </footer>
</article>
<?php endforeach; ?>
<?php else: ?>
<section class="acard">
  <p class="acard__empty">Inbox is empty. Contact form submissions and "notify me" emails from the Coming Soon page will appear here.</p>
</section>
<?php endif; ?>
<?php booyah_admin_end(); ?>
