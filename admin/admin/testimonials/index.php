<?php
require __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Testimonials'; $active = 'testimonials';

if (is_post()) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete') {
        $r = db_one('SELECT photo FROM testimonials WHERE id=?', [$id]);
        if ($r) { delete_file($r['photo']); db_exec('DELETE FROM testimonials WHERE id=?', [$id]); flash('success', 'Testimonial deleted.'); }
    } elseif (($_POST['action'] ?? '') === 'toggle') {
        db_exec("UPDATE testimonials SET status=IF(status='active','inactive','active') WHERE id=?", [$id]);
        flash('success', 'Status updated.');
    }
    redirect('testimonials/');
}
$rows = db_all('SELECT * FROM testimonials ORDER BY sort_order ASC, id DESC');
include __DIR__ . '/../includes/header.php';
?>
<div class="page-head"><div><p>Shown on the website in the order below (lower number first).</p></div>
  <a class="btn" href="<?= url('testimonials/form.php') ?>"><i class="bi bi-plus-lg"></i> Add testimonial</a></div>
<div class="card">
<?php if (!$rows): ?><div class="empty"><i class="bi bi-stars"></i>No testimonials yet.</div><?php else: ?>
<div class="table-wrap"><table>
  <thead><tr><th></th><th>Name</th><th>Message</th><th>Rating</th><th>Order</th><th>Status</th><th></th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?php if ($r['photo']): ?><img class="thumb round" src="<?= e(img_url($r['photo'])) ?>" alt=""><?php else: ?><div class="thumb round"></div><?php endif; ?></td>
      <td><a class="cell-title" href="<?= url('testimonials/form.php?id=' . $r['id']) ?>"><?= e($r['name']) ?></a><span class="cell-sub"><?= e($r['location']) ?></span></td>
      <td style="max-width:360px"><?= e(mb_strimwidth($r['message'], 0, 110, '…')) ?></td>
      <td><?= stars((int)$r['rating']) ?></td>
      <td><?= (int)$r['sort_order'] ?></td>
      <td><?= badge($r['status']) ?></td>
      <td><div class="actions">
        <a class="icon-btn" title="Edit" href="<?= url('testimonials/form.php?id=' . $r['id']) ?>"><i class="bi bi-pencil"></i></a>
        <?= action_form('toggle', (int)$r['id'], $r['status'] === 'active' ? 'toggle-on' : 'toggle-off', 'Toggle status') ?>
        <?= action_form('delete', (int)$r['id'], 'trash', 'Delete', 'danger', 'Delete this testimonial?') ?>
      </div></td>
    </tr>
  <?php endforeach; ?></tbody></table></div>
<?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
