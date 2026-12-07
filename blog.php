<?php
$pageTitle = 'Blog';
$pageDesc  = 'Articles on yoga, wellness and mindful living from Kundan Yoga.';
require 'includes/header.php';
require 'includes/blocks.php';

/* Builds a working image URL from whatever is stored in the DB.
   Uploads are served from /admin/uploads/... on the live server. */
if (!function_exists('img_url')) {
  function img_url($p) {
    $p = trim((string)$p);
    if ($p === '') return '';
    if (preg_match('~^(https?:)?//~', $p)) return $p;            // full URL
    $p = ltrim($p, '/');
    $p = preg_replace('~^(\.\./|\./)+~', '', $p);                // strip ../ or ./
    $p = preg_replace('~^admin/~', '', $p);                      // avoid double admin/
    if (strpos($p, 'uploads/') !== 0) $p = 'uploads/blogs/' . $p; // bare filename
    return url('admin/' . $p);                                   // /admin/uploads/blogs/file.jpg
  }
}

$b = rows("SELECT title, slug, excerpt, image, category, created_at
           FROM blogs
           WHERE status = 'published'
           ORDER BY created_at DESC");
?>

<section class="page-h">
  <div class="wrap">
    <h1>Blog</h1>
    <p>Yoga, wellness and mindful living.</p>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <?php if (!$b): ?>
      <div class="empty">No articles yet. Please check back soon.</div>
    <?php else: ?>
      <div class="grid g3">
        <?php foreach ($b as $x): ?>
          <a class="card post" href="<?= url('blog/' . $x['slug']) ?>">
            <?php if (!empty($x['image'])): ?>
              <img src="<?= e(img_url($x['image'])) ?>" alt="<?= e($x['title']) ?>" loading="lazy">
            <?php else: ?>
              <div class="thumb"></div>
            <?php endif; ?>

            <div class="meta">
              <?php if (!empty($x['category'])): ?>
                <span><?= e($x['category']) ?></span>
              <?php endif; ?>
              <span><?= date('d M Y', strtotime($x['created_at'])) ?></span>
            </div>

            <h3><?= e($x['title']) ?></h3>
            <p><?= e($x['excerpt']) ?></p>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require 'includes/footer.php'; ?>