<?php
require __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Gallery'; $active = 'gallery';

if (is_post()) {
    csrf_check();
    $act = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($act === 'upload') {
        $title = post('title'); $status = post('status') === 'inactive' ? 'inactive' : 'active';
        $files = $_FILES['images'] ?? null; $ok = 0; $bad = [];
        if ($files && is_array($files['name'])) {
            $next = (int)db_val('SELECT COALESCE(MAX(sort_order),0) FROM gallery');
            foreach ($files['name'] as $i => $n) {
                if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                $f = ['name' => $n, 'type' => $files['type'][$i], 'tmp_name' => $files['tmp_name'][$i], 'error' => $files['error'][$i], 'size' => $files['size'][$i]];
                try {
                    $path = save_uploaded_image($f, 'gallery');
                    db_exec('INSERT INTO gallery (title,image,status,sort_order) VALUES (?,?,?,?)', [$title ?: null, $path, $status, ++$next]);
                    $ok++;
                } catch (RuntimeException $ex) { $bad[] = $n . ': ' . $ex->getMessage(); }
            }
        }
        if ($ok) flash('success', "$ok image" . ($ok > 1 ? 's' : '') . ' uploaded.');
        if ($bad) flash('error', implode(' | ', $bad));
        if (!$ok && !$bad) flash('error', 'Please choose at least one image.');
    } elseif ($act === 'save') {
        db_exec('UPDATE gallery SET title=?, sort_order=? WHERE id=?', [post('title') ?: null, (int)post('sort_order', '0'), $id]);
        flash('success', 'Image updated.');
    } elseif ($act === 'toggle') {
        db_exec("UPDATE gallery SET status=IF(status='active','inactive','active') WHERE id=?", [$id]);
        flash('success', 'Status updated.');
    } elseif ($act === 'delete') {
        $r = db_one('SELECT image FROM gallery WHERE id=?', [$id]);
        if ($r) { delete_file($r['image']); db_exec('DELETE FROM gallery WHERE id=?', [$id]); flash('success', 'Image deleted.'); }
    }
    redirect('gallery/');
}
$rows = db_all('SELECT * FROM gallery ORDER BY sort_order ASC, id DESC');
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2>Upload images</h2>
  <form method="post" enctype="multipart/form-data" class="toolbar" style="margin:0">
    <?= csrf_field() ?><input type="hidden" name="action" value="upload">
    <input type="file" name="images[]" accept="image/*" multiple required style="min-width:240px">
    <input type="text" name="title" placeholder="Title (optional, applied to all)" maxlength="160">
    <select name="status"><option value="active">Active</option><option value="inactive">Inactive</option></select>
    <button class="btn"><i class="bi bi-upload"></i> Upload</button>
  </form>
  <div class="hint" style="justify-content:flex-start">You can select many images at once · JPG, PNG, WEBP · max <?= MAX_UPLOAD_MB ?> MB each</div>
</div>
<?php if (!$rows): ?><div class="card"><div class="empty"><i class="bi bi-images"></i>No images yet.</div></div><?php else: ?>
<div class="gal">
<?php foreach ($rows as $r): ?>
  <div class="gal-item">
    <img src="<?= e(img_url($r['image'])) ?>" alt="<?= e($r['title']) ?>" loading="lazy" style="<?= $r['status'] === 'inactive' ? 'opacity:.45' : '' ?>">
    <div class="gal-body">
      <form method="post" style="display:flex;gap:6px"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <input type="text" name="title" value="<?= e($r['title']) ?>" placeholder="Title" maxlength="160">
        <input type="number" name="sort_order" value="<?= (int)$r['sort_order'] ?>" style="width:66px" title="Order">
        <button class="icon-btn" name="action" value="save" title="Save"><i class="bi bi-check2"></i></button></form>
      <div class="row"><?= badge($r['status']) ?><span style="margin-left:auto" class="actions">
        <?= action_form('toggle', (int)$r['id'], $r['status'] === 'active' ? 'eye' : 'eye-slash', 'Show / hide') ?>
        <?= action_form('delete', (int)$r['id'], 'trash', 'Delete', 'danger', 'Delete this image permanently?') ?></span></div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
