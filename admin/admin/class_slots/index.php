<?php
require __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Class Timings'; $active = 'class_slots';
$sessions = ['morning' => ['Morning batches', 'sunrise'], 'evening' => ['Evening batches', 'sunset']];

if (is_post()) {
    csrf_check();
    $act = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    $session = $_POST['session'] ?? ''; $time = post('time_range'); $sort = (int)post('sort_order', '0');
    if ($act === 'delete') { db_exec('DELETE FROM class_slots WHERE id=?', [$id]); flash('success', 'Slot deleted.'); }
    elseif (in_array($act, ['add', 'save'], true)) {
        if (!isset($sessions[$session]) || $time === '' || mb_strlen($time) > 40) flash('error', 'Enter a valid time range (max 40 characters).');
        elseif ($act === 'add') { db_exec('INSERT INTO class_slots (session,time_range,sort_order) VALUES (?,?,?)', [$session, $time, $sort]); flash('success', 'Slot added.'); }
        else { db_exec('UPDATE class_slots SET session=?,time_range=?,sort_order=? WHERE id=?', [$session, $time, $sort, $id]); flash('success', 'Slot updated.'); }
    }
    redirect('class_slots/');
}
$all = db_all('SELECT * FROM class_slots ORDER BY sort_order, id');
include __DIR__ . '/../includes/header.php';
?>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(360px,1fr));align-items:start">
<?php foreach ($sessions as $key => [$label, $icon]): ?>
  <div class="card">
    <h2><i class="bi bi-<?= $icon ?>" style="color:var(--primary)"></i> <?= $label ?></h2>
    <?php $list = array_filter($all, fn($s) => $s['session'] === $key); ?>
    <?php if (!$list): ?><p class="cell-sub">No slots yet.</p><?php endif; ?>
    <?php foreach ($list as $s): ?>
      <form method="post" style="display:flex;gap:8px;margin-bottom:10px;align-items:center">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $s['id'] ?>"><input type="hidden" name="session" value="<?= $key ?>">
        <input type="text" name="time_range" maxlength="40" value="<?= e($s['time_range']) ?>" required>
        <input type="number" name="sort_order" value="<?= (int)$s['sort_order'] ?>" style="width:74px" title="Order">
        <button class="icon-btn" name="action" value="save" title="Save"><i class="bi bi-check2"></i></button>
        <button class="icon-btn danger" name="action" value="delete" title="Delete" onclick="return confirm('Delete this time slot?')"><i class="bi bi-trash"></i></button>
      </form>
    <?php endforeach; ?>
    <form method="post" style="display:flex;gap:8px;margin-top:16px;padding-top:16px;border-top:1px dashed var(--line)">
      <?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="session" value="<?= $key ?>">
      <input type="text" name="time_range" maxlength="40" placeholder="e.g. 5:30-6:20 AM" required>
      <input type="number" name="sort_order" value="<?= count($list) + 1 ?>" style="width:74px" title="Order">
      <button class="btn btn-sm"><i class="bi bi-plus-lg"></i> Add</button>
    </form>
  </div>
<?php endforeach; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
