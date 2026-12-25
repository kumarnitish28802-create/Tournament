<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/admin-ui.php';
booyah_require_admin();

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_REQUEST['id']) ? preg_replace('/[^a-z0-9_\-]/i', '', $_REQUEST['id']) : '';

$games = booyah_setting('games', array());
$modes = array('Solo', 'Duo', 'Squad', 'Team vs Team', 'Custom');
$statuses = array('upcoming' => 'Upcoming', 'live' => 'Live Now', 'completed' => 'Completed', 'cancelled' => 'Cancelled');

function booyah_find_tournament($id)
{
    foreach (booyah_store_read('tournaments', array()) as $t) {
        if ($t['id'] === $id) return $t;
    }
    return null;
}

/* ---------- POST: save / delete ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!booyah_csrf_valid()) {
        booyah_flash('err', 'Security check failed — please try again.');
        header('Location: /raj/tournaments.php');
        exit;
    }

    if (isset($_POST['do_delete'])) {
        booyah_store_update('tournaments', function ($list) use ($id) {
            return array_values(array_filter($list, function ($t) use ($id) { return $t['id'] !== $id; }));
        });
        booyah_flash('ok', 'Tournament deleted.');
        header('Location: /raj/tournaments.php');
        exit;
    }

    $title = trim((string) $_POST['t_title']);
    if ($title === '') {
        booyah_flash('err', 'Tournament title is required.');
        header('Location: /raj/tournaments.php?action=' . ($id ? 'edit&id=' . $id : 'new'));
        exit;
    }

    $startRaw = trim((string) $_POST['t_start']);
    $startTs = $startRaw !== '' ? strtotime($startRaw) : time();
    if (!$startTs) $startTs = time();

    $t = array(
        'id'        => $id !== '' ? $id : booyah_id('t'),
        'title'     => $title,
        'game'      => trim((string) $_POST['t_game']) ?: $games[0] ?? 'Custom',
        'mode'      => trim((string) $_POST['t_mode']),
        'map'       => trim((string) $_POST['t_map']),
        'entryType' => ($_POST['t_entryType'] ?? 'free') === 'paid' ? 'paid' : 'free',
        'entryFee'  => trim((string) $_POST['t_entryFee']),
        'prize'     => trim((string) $_POST['t_prize']),
        'perKill'   => trim((string) $_POST['t_perKill']),
        'start'     => $startTs,
        'slots'     => max(0, (int) $_POST['t_slots']),
        'filled'    => max(0, (int) $_POST['t_filled']),
        'status'    => array_key_exists($_POST['t_status'] ?? '', $statuses) ? $_POST['t_status'] : 'upcoming',
        'rules'     => trim((string) $_POST['t_rules']),
        'createdAt' => time(),
    );

    booyah_store_update('tournaments', function ($list) use ($t, $id) {
        if ($id !== '') {
            foreach ($list as $i => $existing) {
                if ($existing['id'] === $id) {
                    $t['createdAt'] = $existing['createdAt'];
                    $list[$i] = $t;
                    return $list;
                }
            }
        }
        $list[] = $t;
        return $list;
    });

    booyah_flash('ok', 'Tournament saved — it is live on the site now.');
    header('Location: /raj/tournaments.php');
    exit;
}

/* ---------- Render: edit / new / list ---------- */
$editing = ($action === 'edit' && $id);
$t = $editing ? booyah_find_tournament($id) : null;
if ($action === 'edit' && !$t) {
    booyah_flash('err', 'Tournament not found.');
    header('Location: /raj/tournaments.php');
    exit;
}
$isForm = $action === 'new' || $editing;

if ($isForm) {
    $v = $t ?: array(
        'title' => '', 'game' => $games[0] ?? '', 'mode' => 'Squad', 'map' => '',
        'entryType' => 'free', 'entryFee' => '', 'prize' => '', 'perKill' => '',
        'start' => time() + 86400, 'slots' => 100, 'filled' => 0, 'status' => 'upcoming', 'rules' => '',
    );
    booyah_admin_frame('tournaments', $editing ? 'Edit Tournament' : 'New Tournament', 'Real events only — everything you save goes live immediately');
    ?>
<form method="post" action="/raj/tournaments.php<?= $editing ? '?action=edit&id=' . e($id) : '?action=new' ?>">
  <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= e($id) ?>">
  <section class="acard">
    <h3><?= booyah_icon('trophy') ?>Tournament details</h3>
    <label class="fld"><span>Title *</span><input class="ctl" type="text" name="t_title" maxlength="120" required value="<?= e($v['title']) ?>" placeholder="e.g. Squad Wars — Weekend Finale"></label>
    <div class="grid3">
      <label class="fld"><span>Game</span>
        <select class="ctl" name="t_game">
          <?php foreach ($games as $g): ?><option<?= $v['game'] === $g ? ' selected' : '' ?>><?= e($g) ?></option><?php endforeach; ?>
          <?php if ($v['game'] && !in_array($v['game'], $games, true)): ?><option selected><?= e($v['game']) ?></option><?php endif; ?>
        </select>
      </label>
      <label class="fld"><span>Mode</span>
        <select class="ctl" name="t_mode">
          <?php foreach ($modes as $m): ?><option<?= $v['mode'] === $m ? ' selected' : '' ?>><?= e($m) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label class="fld"><span>Map (optional)</span><input class="ctl" type="text" name="t_map" maxlength="40" value="<?= e($v['map']) ?>" placeholder="e.g. Erangel"></label>
    </div>
    <div class="grid3">
      <label class="fld"><span>Entry</span>
        <select class="ctl" name="t_entryType">
          <option value="free"<?= $v['entryType'] === 'free' ? ' selected' : '' ?>>Free</option>
          <option value="paid"<?= $v['entryType'] === 'paid' ? ' selected' : '' ?>>Paid</option>
        </select>
      </label>
      <label class="fld"><span>Entry fee (if paid, e.g. ₹50)</span><input class="ctl" type="text" name="t_entryFee" maxlength="20" value="<?= e($v['entryFee']) ?>"></label>
      <label class="fld"><span>Prize pool (e.g. ₹5,000 or "Per-kill ₹10")</span><input class="ctl" type="text" name="t_prize" maxlength="60" value="<?= e($v['prize']) ?>"></label>
    </div>
    <div class="grid3">
      <label class="fld"><span>Per-kill reward (optional)</span><input class="ctl" type="text" name="t_perKill" maxlength="40" value="<?= e($v['perKill']) ?>" placeholder="e.g. ₹20 / kill"></label>
      <label class="fld"><span>Start date &amp; time *</span><input class="ctl" type="datetime-local" name="t_start" required value="<?= e(date('Y-m-d\TH:i', (int) $v['start'])) ?>"></label>
      <label class="fld"><span>Status</span>
        <select class="ctl" name="t_status">
          <?php foreach ($statuses as $k => $lbl): ?><option value="<?= e($k) ?>"<?= $v['status'] === $k ? ' selected' : '' ?>><?= e($lbl) ?></option><?php endforeach; ?>
        </select>
      </label>
    </div>
    <div class="grid2">
      <label class="fld"><span>Total slots</span><input class="ctl" type="number" name="t_slots" min="0" max="10000" value="<?= (int) $v['slots'] ?>"></label>
      <label class="fld"><span>Slots filled</span><input class="ctl" type="number" name="t_filled" min="0" max="10000" value="<?= (int) $v['filled'] ?>"></label>
    </div>
    <label class="fld"><span>Rules (shown in details popup)</span><textarea class="ctl" name="t_rules" rows="5" maxlength="2000"><?= e($v['rules']) ?></textarea></label>
    <div class="row-btns">
      <button class="btn btn--primary" type="submit"><?= booyah_icon('check') ?><span>Save Tournament</span></button>
      <a class="btn btn--ghost" href="/raj/tournaments.php">Cancel</a>
    </div>
  </section>
</form>
    <?php booyah_admin_end();
    exit;
}

/* ---------- List ---------- */
$list = booyah_store_read('tournaments', array());
usort($list, function ($a, $b) { return $b['start'] <=> $a['start']; });

booyah_admin_frame('tournaments', 'Tournaments', count($list) . ' event(s) — shown on the site exactly as saved');
?>
<div class="row-btns row-btns--top">
  <a class="btn btn--primary" href="/raj/tournaments.php?action=new"><?= booyah_icon('plus') ?><span>New Tournament</span></a>
  <a class="btn btn--ghost" href="/tournaments.php" target="_blank" rel="noopener"><?= booyah_icon('external') ?><span>View public page</span></a>
</div>

<?php if ($list): ?>
<section class="acard acard--flush">
  <div class="tbl-wrap">
  <table class="tbl">
    <thead><tr><th>Title</th><th>Game / Mode</th><th>Start</th><th>Entry</th><th>Slots</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($list as $t): ?>
      <tr>
        <td><b><?= e($t['title']) ?></b></td>
        <td><?= e($t['game']) ?> · <?= e($t['mode']) ?></td>
        <td><?= e(booyah_format_date($t['start'])) ?></td>
        <td><?= $t['entryType'] === 'free' ? '<span class="is-free">Free</span>' : e($t['entryFee']) ?></td>
        <td><?= (int) $t['filled'] ?>/<?= (int) $t['slots'] ?></td>
        <td><?= booyah_tournament_pill($t['status']) ?></td>
        <td class="tbl__act">
          <a class="ibtn" href="/raj/tournaments.php?action=edit&id=<?= e($t['id']) ?>" aria-label="Edit"><?= booyah_icon('edit') ?></a>
          <form method="post" action="/raj/tournaments.php" class="ibtn-form" data-confirm="Delete this tournament permanently?">
            <input type="hidden" name="csrf" value="<?= e(booyah_csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= e($t['id']) ?>">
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
<section class="acard">
  <p class="acard__empty">No tournaments yet. Click <b>New Tournament</b> to publish your first real event — nothing fake is ever shown on the public page.</p>
</section>
<?php endif; ?>
<?php booyah_admin_end(); ?>
