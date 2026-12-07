<?php
require __DIR__ . '/../includes/bootstrap.php';
$id  = (int)($_GET['id'] ?? 0);
$row = $id ? db_one('SELECT * FROM testimonials WHERE id=?', [$id]) : [];
if ($id && !$row) { flash('error', 'Testimonial not found.'); redirect('testimonials/'); }
$row = $row ?: [];
$pageTitle = $id ? 'Edit testimonial' : 'Add testimonial'; $active = 'testimonials';
$errors = [];

if (is_post()) {
    csrf_check();
    $name = post('name'); $loc = post('location'); $msg = post('message');
    $rating = min(5, max(1, (int)post('rating', '5'))); $sort = (int)post('sort_order', '0');
    $status = post('status') === 'inactive' ? 'inactive' : 'active';
    if ($name === '') $errors['name'] = 'Name is required.';
    if ($msg === '')  $errors['message'] = 'Message is required.';
    if (mb_strlen($name) > 120 || mb_strlen($loc) > 120) $errors['name'] = 'Name/location max 120 characters.';
    if (!$errors) {
        try {
            $photo = upload_image('photo', 'testimonials', $row['photo'] ?? null);
            if (!empty($_POST['remove_photo']) && !empty($row['photo']) && $photo === $row['photo']) { delete_file($photo); $photo = null; }
            $v = [$name, $loc ?: null, $msg, $rating, $photo, $status, $sort];
            if ($id) db_exec('UPDATE testimonials SET name=?,location=?,message=?,rating=?,photo=?,status=?,sort_order=? WHERE id=?', [...$v, $id]);
            else     db_exec('INSERT INTO testimonials (name,location,message,rating,photo,status,sort_order) VALUES (?,?,?,?,?,?,?)', $v);
            flash('success', $id ? 'Testimonial updated.' : 'Testimonial added.');
            redirect('testimonials/');
        } catch (RuntimeException $ex) { $errors['photo'] = $ex->getMessage(); }
    }
}
include __DIR__ . '/../includes/header.php';
$rt = (int)($_POST['rating'] ?? $row['rating'] ?? 5);
?>
<div class="card" style="max-width:760px">
<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="form-grid">
    <div><label>Name *</label><input type="text" name="name" maxlength="120" value="<?= old($row, 'name') ?>" required>
      <?php if (isset($errors['name'])): ?><div class="err"><?= e($errors['name']) ?></div><?php endif; ?></div>
    <div><label>Location</label><input type="text" name="location" maxlength="120" value="<?= old($row, 'location') ?>" placeholder="City, Country"></div>
    <div class="full"><label>Message *</label><textarea name="message" rows="5" required><?= old($row, 'message') ?></textarea>
      <?php if (isset($errors['message'])): ?><div class="err"><?= e($errors['message']) ?></div><?php endif; ?></div>
    <div><label>Rating</label><select name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"<?= selected($rt, $i) ?>><?= $i ?> star<?= $i > 1 ? 's' : '' ?></option><?php endfor; ?></select></div>
    <div><label>Display order</label><input type="number" name="sort_order" value="<?= old($row, 'sort_order', 0) ?>"></div>
    <div><label>Status</label><select name="status"><?php $s = $_POST['status'] ?? $row['status'] ?? 'active'; ?>
      <option value="active"<?= selected($s, 'active') ?>>Active</option><option value="inactive"<?= selected($s, 'inactive') ?>>Inactive</option></select></div>
    <div><label>Photo</label>
      <div class="img-field"><img id="prev" class="img-prev" src="<?= e(img_url($row['photo'] ?? '')) ?>" alt="" style="<?= empty($row['photo']) ? 'display:none' : '' ?>">
      <input type="file" name="photo" accept="image/*" data-preview="#prev"></div>
      <?php if (!empty($row['photo'])): ?><label class="check"><input type="checkbox" name="remove_photo" value="1"> Remove current photo</label><?php endif; ?>
      <?php if (isset($errors['photo'])): ?><div class="err"><?= e($errors['photo']) ?></div><?php endif; ?></div>
  </div>
  <div class="form-foot"><button class="btn"><i class="bi bi-check2"></i> <?= $id ? 'Update' : 'Save' ?></button><a class="btn btn-ghost" href="<?= url('testimonials/') ?>">Cancel</a></div>
</form></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
