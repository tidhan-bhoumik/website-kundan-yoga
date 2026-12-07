<?php
require __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Enquiries'; $active = 'enquiries';
$statuses = ['new', 'contacted', 'closed'];

if (is_post()) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete') { db_exec('DELETE FROM enquiries WHERE id=?', [$id]); flash('success', 'Enquiry deleted.'); }
    elseif (($_POST['action'] ?? '') === 'status' && in_array($_POST['status'] ?? '', $statuses, true)) {
        db_exec('UPDATE enquiries SET status=? WHERE id=?', [$_POST['status'], $id]); flash('success', 'Status updated.');
    }
    header('Location: ' . $_SERVER['REQUEST_URI']); exit;
}

$q = trim($_GET['q'] ?? ''); $st = $_GET['status'] ?? '';
$where = ['1=1']; $params = [];
if ($q !== '') { $where[] = '(name LIKE ? OR phone LIKE ? OR email LIKE ? OR interest LIKE ?)'; array_push($params, "%$q%", "%$q%", "%$q%", "%$q%"); }
if (in_array($st, $statuses, true)) { $where[] = 'status=?'; $params[] = $st; }
$W = implode(' AND ', $where);

/* CSV export of the current filter */
if (isset($_GET['export'])) {
    $all = db_all("SELECT id,name,phone,email,interest,message,status,created_at FROM enquiries WHERE $W ORDER BY id DESC", $params);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="enquiries-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w'); fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID', 'Name', 'Phone', 'Email', 'Interest', 'Message', 'Status', 'Date']);
    foreach ($all as $r) fputcsv($out, $r);
    exit;
}

$counts = array_column(db_all('SELECT status, COUNT(*) n FROM enquiries GROUP BY status'), 'n', 'status');
$pg   = paginate((int)db_val("SELECT COUNT(*) FROM enquiries WHERE $W", $params), 15);
$rows = db_all("SELECT * FROM enquiries WHERE $W ORDER BY id DESC LIMIT {$pg['per']} OFFSET {$pg['offset']}", $params);
include __DIR__ . '/../includes/header.php';
?>
<div class="tabs">
  <a class="<?= !$st ? 'on' : '' ?>" href="<?= url('enquiries/') ?>">All<em><?= array_sum($counts) ?></em></a>
  <?php foreach ($statuses as $s): ?><a class="<?= $st === $s ? 'on' : '' ?>" href="?status=<?= $s ?>"><?= ucfirst($s) ?><em><?= (int)($counts[$s] ?? 0) ?></em></a><?php endforeach; ?>
</div>
<div class="card">
  <form class="toolbar" method="get">
    <input type="hidden" name="status" value="<?= e($st) ?>">
    <input type="search" name="q" placeholder="Search name, phone, email…" value="<?= e($q) ?>">
    <button class="btn btn-ghost">Search</button>
    <a class="btn btn-ghost" style="margin-left:auto" href="?<?= e(http_build_query(['q' => $q, 'status' => $st, 'export' => 1])) ?>"><i class="bi bi-download"></i> Export CSV</a>
  </form>
  <?php if (!$rows): ?><div class="empty"><i class="bi bi-inbox"></i>No enquiries found.</div><?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Name</th><th>Contact</th><th>Interest</th><th>Date</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><a class="cell-title" href="<?= url('enquiries/view.php?id=' . $r['id']) ?>"><?= e($r['name'] ?: 'Unknown') ?></a>
          <span class="cell-sub"><?= e(mb_strimwidth((string)$r['message'], 0, 60, '…')) ?></span></td>
        <td><?= e($r['phone']) ?><span class="cell-sub"><?= e($r['email']) ?></span></td>
        <td><?= e($r['interest'] ?: '—') ?></td>
        <td><?= fmt_date($r['created_at'], 'd M Y, h:i A') ?></td>
        <td><form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="action" value="status">
          <select name="status" onchange="this.form.submit()" style="padding:5px 8px;width:auto">
            <?php foreach ($statuses as $s): ?><option value="<?= $s ?>"<?= selected($r['status'], $s) ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></form></td>
        <td><div class="actions">
          <a class="icon-btn" title="Open" href="<?= url('enquiries/view.php?id=' . $r['id']) ?>"><i class="bi bi-eye"></i></a>
          <?= action_form('delete', (int)$r['id'], 'trash', 'Delete', 'danger', 'Delete this enquiry permanently?') ?>
        </div></td>
      </tr>
    <?php endforeach; ?></tbody></table></div>
  <?= pager($pg) ?>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
