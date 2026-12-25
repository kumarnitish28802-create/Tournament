<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/admin-ui.php';
booyah_require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!booyah_csrf_valid()) {
        booyah_flash('err', 'Security check failed — please try again.');
        header('Location: /raj/announcements.php');
        exit;
    }
    if (isset($_POST['do_delete'])) {
        $id = preg_replace('/[^a-z0-9_\-]/i', '', (string) $_POST['id']);
        booyah_store_update('announcements', function ($list) use ($id) {
            return array_values(array_filter($list, function ($a) use ($id) { return $a['id'] !== $id; }));
        });
        booyah_flash('ok', 'Announcement deleted.');
        header('Location: /raj/announcements.php');
        exit;
    }

    $title = trim((string) $_POST['a_title']);
    if ($title === '') {
        booyah_flash('err', 'Title is required.');
        header('Location: /raj/announcements.php');
        exit;
    }
    $a = array(
        'id'      => booyah_id('ann'),
        'type'    => ($_POST['a_type'] ?? 'notice') === 'release' ? 'release' : 'notice',
        'version' => trim((string) $_POST['a_version']),
        'title'   => $title,
        'body'    => trim((string) $_POST['a_body']),
        'time'    => time(),
    );
    booyah_store_update('announcements', function ($list) use ($a) {
        $list[] = $a;
        return $list;
    });
    booyah_flash('ok', 'Announcement published — it appears in the site ticker instantly.');
    header('Location: /raj/announcements.php');
    exit;
}

$list = booyah_store_read('announcements', array());
usort($list, function ($a, $b) { return $b['time'] <=> $a['time']; });

booyah_admin_frame('announcements', 'Announcements', 'Ticker items on the homepage + release notes on the download page');
?>
<section class="acard">
  <h3><?= booyah_icon('plus') ?>New announcement</h3>
  <form method="post" action="">
    <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
    <div class="grid3">
      <label class="fld"><span>Type</span>
        <select class="ctl" name="a_type">
          <option value="notice">Notice (homepage ticker)</option>
          <option value="release">App release note (download page + ticker)</option>
        </select>
      </label>
      <label class="fld"><span>Version (for release notes, e.g. 1.1.0)</span><input class="ctl" type="text" name="a_version" maxlength="20" placeholder="1.1.0"></label>
      <label class="fld"><span>Title *</span><input class="ctl" type="text" name="a_title" maxlength="120" required placeholder="e.g. Squad Wars registrations open!"></label>
    </div>
    <label class="fld"><span>Body (shown on download page for release notes)</span><textarea class="ctl" name="a_body" rows="3" maxlength="500"></textarea></label>
    <button class="btn btn--primary" type="submit"><?= booyah_icon('check') ?><span>Publish Announcement</span></button>
  </form>
</section>

<?php if ($list): ?>
<section class="acard acard--flush">
  <div class="tbl-wrap">
  <table class="tbl">
    <thead><tr><th>Title</th><th>Type</th><th>Version</th><th>When</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($list as $a): ?>
      <tr>
        <td><b><?= e($a['title']) ?></b><?php if ($a['body']): ?><br><small class="muted"><?= e(mb_strimwidth($a['body'], 0, 90, '…')) ?></small><?php endif; ?></td>
        <td><span class="tag"><?= e($a['type']) ?></span></td>
        <td><?= $a['version'] ? e($a['version']) : '—' ?></td>
        <td><?= e(booyah_relative_date($a['time'])) ?></td>
        <td class="tbl__act">
          <form method="post" action="" class="ibtn-form" data-confirm="Delete this announcement?">
            <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= e($a['id']) ?>">
            <input type="hidden" name="do_delete" value="1">
            <button class="ibtn ibtn--danger" type="submit" aria-label="Delete"><?= booyah_icon('trash') ?></button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</section>
<?php else: ?>
<section class="acard"><p class="acard__empty">No announcements yet. The homepage ticker currently shows your games list and brand items.</p></section>
<?php endif; ?>
<?php booyah_admin_end(); ?>
