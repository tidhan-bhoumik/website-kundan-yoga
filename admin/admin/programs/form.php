<?php
require __DIR__ . '/../includes/bootstrap.php';
$cats = ['teacher_training' => 'Teacher Training', 'wellness' => 'Wellness', 'classes' => 'Classes', 'workshops' => 'Workshops'];
$id  = (int)($_GET['id'] ?? 0);
$row = $id ? db_one('SELECT * FROM programs WHERE id=?', [$id]) : [];
if ($id && !$row) { flash('error', 'Program not found.'); redirect('programs/'); }
$row = $row ?: ['category' => $_GET['category'] ?? 'teacher_training'];
$pageTitle = $id ? 'Edit program' : 'Add program'; $active = 'programs';
$errors = [];

if (is_post()) {
    csrf_check();
    $category = post('category'); $title = post('title'); $desc = post('description');
    $fees = post('fees'); $dur = post('duration'); $hl = post('highlights'); $mode = post('mode') ?: 'Online';
    $status = post('status') === 'inactive' ? 'inactive' : 'active'; $sort = (int)post('sort_order', '0');
    if (!isset($cats[$category])) $errors['category'] = 'Choose a valid category.';
    if ($title === '') $errors['title'] = 'Title is required.';
    if (mb_strlen($title) > 160) $errors['title'] = 'Title max 160 characters.';
    if (mb_strlen($hl) > 255) $errors['highlights'] = 'Highlights max 255 characters.';
    if (mb_strlen($fees) > 40 || mb_strlen($dur) > 60 || mb_strlen($mode) > 30) $errors['fees'] = 'Fees (40), duration (60) or mode (30) is too long.';
    if (!$errors) {
        $v = [$category, $title, $desc ?: null, $fees ?: null, $dur ?: null, $hl ?: null, $mode, $status, $sort];
        if ($id) db_exec('UPDATE programs SET category=?,title=?,description=?,fees=?,duration=?,highlights=?,mode=?,status=?,sort_order=? WHERE id=?', [...$v, $id]);
        else     db_exec('INSERT INTO programs (category,title,description,fees,duration,highlights,mode,status,sort_order) VALUES (?,?,?,?,?,?,?,?,?)', $v);
        flash('success', $id ? 'Program updated.' : 'Program added.');
        redirect('programs/');
    }
}
include __DIR__ . '/../includes/header.php';
$cc = $_POST['category'] ?? $row['category']; $ss = $_POST['status'] ?? $row['status'] ?? 'active';
?>
<div class="card" style="max-width:820px"><form method="post">
  <?= csrf_field() ?>
  <div class="form-grid">
    <div><label>Category *</label><select name="category"><?php foreach ($cats as $k => $l): ?><option value="<?= $k ?>"<?= selected($cc, $k) ?>><?= $l ?></option><?php endforeach; ?></select></div>
    <div><label>Mode</label><input type="text" name="mode" maxlength="30" value="<?= old($row, 'mode', 'Online') ?>" placeholder="Online / Offline / Hybrid"></div>
    <div class="full"><label>Title *</label><input type="text" name="title" maxlength="160" value="<?= old($row, 'title') ?>" required>
      <?php if (isset($errors['title'])): ?><div class="err"><?= e($errors['title']) ?></div><?php endif; ?></div>
    <div class="full"><label>Description</label><textarea name="description" rows="4"><?= old($row, 'description') ?></textarea></div>
    <div><label>Fees</label><input type="text" name="fees" maxlength="40" value="<?= old($row, 'fees') ?>" placeholder="$250">
      <?php if (isset($errors['fees'])): ?><div class="err"><?= e($errors['fees']) ?></div><?php endif; ?></div>
    <div><label>Duration</label><input type="text" name="duration" maxlength="60" value="<?= old($row, 'duration') ?>" placeholder="3 Months"></div>
    <div class="full"><label>Highlights</label><input type="text" name="highlights" maxlength="255" value="<?= old($row, 'highlights') ?>">
      <?php if (isset($errors['highlights'])): ?><div class="err"><?= e($errors['highlights']) ?></div><?php endif; ?></div>
    <div><label>Display order</label><input type="number" name="sort_order" value="<?= old($row, 'sort_order', 0) ?>"></div>
    <div><label>Status</label><select name="status"><option value="active"<?= selected($ss, 'active') ?>>Active</option><option value="inactive"<?= selected($ss, 'inactive') ?>>Inactive</option></select></div>
  </div>
  <div class="form-foot"><button class="btn"><i class="bi bi-check2"></i> <?= $id ? 'Update' : 'Save' ?></button><a class="btn btn-ghost" href="<?= url('programs/') ?>">Cancel</a></div>
</form></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
