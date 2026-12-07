<?php
require_once 'includes/config.php';

/* Builds a working image URL from whatever is stored in the DB.
   Uploads are served from /admin/uploads/... on the live server. */
if (!function_exists('img_url')) {
  function img_url($p) {
    $p = trim((string)$p);
    if ($p === '') return '';
    if (preg_match('~^(https?:)?//~', $p)) return $p;             // full URL
    $p = ltrim($p, '/');
    $p = preg_replace('~^(\.\./|\./)+~', '', $p);                 // strip ../ or ./
    $p = preg_replace('~^admin/~', '', $p);                       // avoid double admin/
    if (strpos($p, 'uploads/') !== 0) $p = 'uploads/blogs/' . $p; // bare filename
    return url('admin/' . $p);                                    // /admin/uploads/blogs/file.jpg
  }
}

$r = rows("SELECT * FROM blogs WHERE slug=? AND status='published' LIMIT 1", 's', [$_GET['slug'] ?? '']);

if (!$r) {
  http_response_code(404);
  $pageTitle = 'Article not found';
  require 'includes/header.php'; ?>
  <section class="sec"><div class="wrap center">
    <h1>Article not found</h1>
    <p style="margin:12px 0 20px">This article may have been moved or removed.</p>
    <a class="btn" href="<?= url('blog') ?>">Back to blog</a>
  </div></section>
  <?php require 'includes/footer.php';
  exit;
}

$p = $r[0];
$pageTitle = $p['meta_title'] ?: $p['title'];
$pageDesc  = $p['meta_description'] ?: $p['excerpt'];
require 'includes/header.php'; ?>

<section class="page-h">
  <div class="wrap article">
    <div class="meta">
      <?php if ($p['category']): ?><span><?= e($p['category']) ?></span><?php endif; ?>
      <span><?= date('d M Y', strtotime($p['created_at'])) ?></span>
    </div>
    <h1><?= e($p['title']) ?></h1>
  </div>
</section>

<section class="sec">
  <div class="wrap article">
    <?php if ($p['image']): ?>
      <img src="<?= e(img_url($p['image'])) ?>" alt="<?= e($p['title']) ?>" style="border-radius:14px;margin-bottom:20px">
    <?php endif; ?>

    <?= $p['content'] /* trusted: written by admin */ ?>

    <p style="margin-top:28px"><a class="btn ghost" href="<?= url('blog') ?>">All articles</a></p>
  </div>
</section>

<?php require 'includes/footer.php'; ?>