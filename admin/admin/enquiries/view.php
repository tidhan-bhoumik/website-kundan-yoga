<?php
require __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Enquiry'; $active = 'enquiries';
$statuses = ['new', 'contacted', 'closed'];
$id = (int)($_GET['id'] ?? 0);
$r = db_one('SELECT * FROM enquiries WHERE id=?', [$id]);
if (!$r) { flash('error', 'Enquiry not found.'); redirect('enquiries/'); }

if (is_post()) {
    csrf_check();
    if (($_POST['action'] ?? '') === 'delete') { db_exec('DELETE FROM enquiries WHERE id=?', [$id]); flash('success', 'Enquiry deleted.'); redirect('enquiries/'); }
    if (in_array($_POST['status'] ?? '', $statuses, true)) { db_exec('UPDATE enquiries SET status=? WHERE id=?', [$_POST['status'], $id]); flash('success', 'Status updated.'); }
    redirect('enquiries/view.php?id=' . $id);
}
$digits = preg_replace('/\D+/', '', (string)$r['phone']);
include __DIR__ . '/../includes/header.php';
?>
<div class="page-head"><a class="btn btn-ghost btn-sm" href="<?= url('enquiries/') ?>"><i class="bi bi-arrow-left"></i> Back</a></div>
<div class="grid two" style="grid-template-columns:1.5fr 1fr;align-items:start">
  <div class="card">
    <h2><?= e($r['name'] ?: 'Unknown') ?> <?= badge($r['status']) ?></h2>
    <dl class="kv">
      <dt>Phone</dt><dd><?= e($r['phone'] ?: '—') ?></dd>
      <dt>Email</dt><dd><?= e($r['email'] ?: '—') ?></dd>
      <dt>Interested in</dt><dd><?= e($r['interest'] ?: '—') ?></dd>
      <dt>Received</dt><dd><?= fmt_date($r['created_at'], 'd M Y, h:i A') ?></dd>
    </dl>
    <h2 style="margin-top:20px">Message</h2>
    <div class="msg-box"><?= e($r['message'] ?: 'No message.') ?></div>
  </div>
  <div>
    <div class="card"><h2>Reach out</h2><div style="display:grid;gap:10px">
      <?php if ($digits): ?><a class="btn" href="tel:<?= e($r['phone']) ?>"><i class="bi bi-telephone"></i> Call</a>
      <a class="btn btn-ghost" target="_blank" href="https://wa.me/<?= e($digits) ?>"><i class="bi bi-whatsapp"></i> WhatsApp</a><?php endif; ?>
      <?php if ($r['email']): ?><a class="btn btn-ghost" href="mailto:<?= e($r['email']) ?>"><i class="bi bi-envelope"></i> Email</a><?php endif; ?>
    </div></div>
    <div class="card"><h2>Update status</h2>
      <form method="post"><?= csrf_field() ?>
        <select name="status"><?php foreach ($statuses as $s): ?><option value="<?= $s ?>"<?= selected($r['status'], $s) ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
        <div class="form-foot" style="margin-top:14px;padding-top:0;border:0"><button class="btn">Save</button></div>
      </form>
      <form method="post" data-confirm="Delete this enquiry permanently?" style="margin-top:6px"><?= csrf_field() ?><input type="hidden" name="action" value="delete">
        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Delete enquiry</button></form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
