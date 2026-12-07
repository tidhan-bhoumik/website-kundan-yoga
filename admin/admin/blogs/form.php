<?php
require __DIR__ . '/../includes/bootstrap.php';
$id  = (int)($_GET['id'] ?? 0);
$row = $id ? db_one('SELECT * FROM blogs WHERE id=?', [$id]) : [];
if ($id && !$row) { flash('error', 'Post not found.'); redirect('blogs/'); }
$row = $row ?: [];
$pageTitle = $id ? 'Edit blog post' : 'New blog post'; $active = 'blogs'; $useEditor = true;
$errors = [];

if (is_post()) {
    csrf_check();
    $title = post('title'); $slug = slugify(post('slug') ?: $title);
    $excerpt = post('excerpt'); $category = post('category');
    $metaT = post('meta_title'); $metaD = post('meta_description');
    $status = in_array(post('status'), ['draft', 'published'], true) ? post('status') : 'draft';
    $content = $_POST['content'] ?? '';

    if ($title === '') $errors['title'] = 'Title is required.';
    if (mb_strlen($title) > 200) $errors['title'] = 'Title is too long (max 200).';
    if (mb_strlen($excerpt) > 300) $errors['excerpt'] = 'Excerpt max 300 characters.';
    if (mb_strlen($metaT) > 200) $errors['meta_title'] = 'Max 200 characters.';
    if (mb_strlen($metaD) > 300) $errors['meta_description'] = 'Max 300 characters.';

    if (!$errors) {
        try {
            $slug  = unique_slug('blogs', $slug, $id);
            $image = upload_image('image', 'blogs', $row['image'] ?? null);
            if (!empty($_POST['remove_image']) && !empty($row['image']) && $image === $row['image']) { delete_file($image); $image = null; }
            $vals = [$title, $slug, $excerpt ?: null, $content, $image, $category ?: null, $metaT ?: null, $metaD ?: null, $status];
            if ($id) { db_exec('UPDATE blogs SET title=?,slug=?,excerpt=?,content=?,image=?,category=?,meta_title=?,meta_description=?,status=? WHERE id=?', [...$vals, $id]); }
            else     { db_exec('INSERT INTO blogs (title,slug,excerpt,content,image,category,meta_title,meta_description,status) VALUES (?,?,?,?,?,?,?,?,?)', $vals); }
            flash('success', $id ? 'Blog post updated.' : 'Blog post created.');
            redirect('blogs/');
        } catch (RuntimeException $ex) { $errors['image'] = $ex->getMessage(); }
    }
}
$cats = db_all("SELECT DISTINCT category FROM blogs WHERE category IS NOT NULL AND category<>'' ORDER BY category");
$cur  = $row['status'] ?? 'published';
include __DIR__ . '/../includes/header.php';
?>
<form method="post" enctype="multipart/form-data">
<?= csrf_field() ?>
<div class="grid two" style="grid-template-columns:2fr 1fr;align-items:start">
  <div class="card">
    <h2>Post content</h2>
    <div class="form-grid">
      <div class="full"><label>Title *</label><input type="text" name="title" data-slug-source maxlength="200" value="<?= old($row, 'title') ?>" required>
        <?php if (isset($errors['title'])): ?><div class="err"><?= e($errors['title']) ?></div><?php endif; ?></div>
      <div class="full"><label>URL slug <small>(auto from title)</small></label><input type="text" name="slug" data-slug-target maxlength="220" value="<?= old($row, 'slug') ?>"></div>
      <div class="full"><label>Short excerpt</label><textarea name="excerpt" rows="3" maxlength="300" data-count="300" style="min-height:80px"><?= old($row, 'excerpt') ?></textarea>
        <div class="hint"><span>Shown on blog cards</span><span data-count-for="excerpt"></span></div>
        <?php if (isset($errors['excerpt'])): ?><div class="err"><?= e($errors['excerpt']) ?></div><?php endif; ?></div>
      <div class="full"><label>Content</label>
        <div id="editor"></div>
        <textarea name="content" id="content" hidden><?= e($_POST['content'] ?? $row['content'] ?? '') ?></textarea></div>
    </div>
  </div>

  <div>
    <div class="card">
      <h2>Publish</h2>
      <label>Status</label>
      <select name="status"><option value="published"<?= selected($cur, 'published') ?>>Published</option><option value="draft"<?= selected($cur, 'draft') ?>>Draft</option></select>
      <label style="margin-top:14px">Category</label>
      <input type="text" name="category" list="cats" maxlength="80" value="<?= old($row, 'category') ?>" placeholder="e.g. Yoga Basics">
      <datalist id="cats"><?php foreach ($cats as $c): ?><option value="<?= e($c['category']) ?>"><?php endforeach; ?></datalist>
      <div class="form-foot" style="margin-top:18px"><button class="btn"><i class="bi bi-check2"></i> <?= $id ? 'Update' : 'Save' ?></button><a class="btn btn-ghost" href="<?= url('blogs/') ?>">Cancel</a></div>
    </div>
    <div class="card">
      <h2>Featured image</h2>
      <div class="img-field">
        <img id="prev" class="img-prev" src="<?= e(img_url($row['image'] ?? '')) ?>" alt="" style="<?= empty($row['image']) ? 'display:none' : '' ?>">
        <input type="file" name="image" accept="image/*" data-preview="#prev">
      </div>
      <?php if (!empty($row['image'])): ?><label class="check"><input type="checkbox" name="remove_image" value="1"> Remove current image</label><?php endif; ?>
      <?php if (isset($errors['image'])): ?><div class="err"><?= e($errors['image']) ?></div><?php endif; ?>
      <div class="hint">JPG, PNG, WEBP · max <?= MAX_UPLOAD_MB ?> MB</div>
    </div>
    <div class="card">
      <h2>SEO</h2>
      <label>Meta title</label><input type="text" name="meta_title" maxlength="200" value="<?= old($row, 'meta_title') ?>">
      <label style="margin-top:14px">Meta description</label><textarea name="meta_description" rows="3" maxlength="300" data-count="300" style="min-height:80px"><?= old($row, 'meta_description') ?></textarea>
      <div class="hint"><span></span><span data-count-for="meta_description"></span></div>
    </div>
  </div>
</div>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
