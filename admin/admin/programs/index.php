<?php
require __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Programs'; $active = 'programs';
$cats = ['teacher_training' => 'Teacher Training', 'wellness' => 'Wellness', 'classes' => 'Classes', 'workshops' => 'Workshops'];

if (is_post()) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete') { db_exec('DELETE FROM programs WHERE id=?', [$id]); flash('success', 'Program deleted.'); }
    elseif (($_POST['action'] ?? '') === 'toggle') { db_exec("UPDATE programs SET status=IF(status='active','inactive','active') WHERE id=?", [$id]); flash('success', 'Status updated.'); }
    redirect('programs/' . (!empty($_GET['category']) ? '?category=' . urlencode($_GET['category']) : ''));
}
$cat = $_GET['category'] ?? '';
$counts = array_column(db_all('SELECT category, COUNT(*) n FROM programs GROUP BY category'), 'n', 'category');
$rows = isset($cats[$cat])
    ? db_all('SELECT * FROM programs WHERE category=? ORDER BY sort_order, id', [$cat])
    : db_all('SELECT * FROM programs ORDER BY FIELD(category,"teacher_training","wellness","classes","workshops"), sort_order, id');
include __DIR__ . '/../includes/header.php';
?>
<div class="page-head"><div><p>Courses, wellness programs, classes and workshops shown on the site.</p></div>
  <a class="btn" href="<?= url('programs/form.php' . (isset($cats[$cat]) ? '?category=' . $cat : '')) ?>"><i class="bi bi-plus-lg"></i> Add program</a></div>
<div class="tabs">
  <a class="<?= !isset($cats[$cat]) ? 'on' : '' ?>" href="<?= url('programs/') ?>">All<em><?= array_sum($counts) ?></em></a>
  <?php foreach ($cats as $k => $label): ?><a class="<?= $cat === $k ? 'on' : '' ?>" href="?category=<?= $k ?>"><?= $label ?><em><?= (int)($counts[$k] ?? 0) ?></em></a><?php endforeach; ?>
</div>
<div class="card">
<?php if (!$rows): ?><div class="empty"><i class="bi bi-flower1"></i>No programs here yet.</div><?php else: ?>
<div class="table-wrap"><table>
  <thead><tr><th>Title</th><th>Category</th><th>Fees</th><th>Duration</th><th>Mode</th><th>Order</th><th>Status</th><th></th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><a class="cell-title" href="<?= url('programs/form.php?id=' . $r['id']) ?>"><?= e($r['title']) ?></a><span class="cell-sub"><?= e(mb_strimwidth((string)$r['highlights'], 0, 70, '…')) ?></span></td>
      <td><?= e($cats[$r['category']] ?? $r['category']) ?></td><td><?= e($r['fees']) ?></td><td><?= e($r['duration']) ?></td>
      <td><?= e($r['mode']) ?></td><td><?= (int)$r['sort_order'] ?></td><td><?= badge($r['status']) ?></td>
      <td><div class="actions">
        <a class="icon-btn" title="Edit" href="<?= url('programs/form.php?id=' . $r['id']) ?>"><i class="bi bi-pencil"></i></a>
        <?= action_form('toggle', (int)$r['id'], $r['status'] === 'active' ? 'toggle-on' : 'toggle-off', 'Toggle status') ?>
        <?= action_form('delete', (int)$r['id'], 'trash', 'Delete', 'danger', 'Delete this program?') ?>
      </div></td>
    </tr>
  <?php endforeach; ?></tbody></table></div>
<?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
