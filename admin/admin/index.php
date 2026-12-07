<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Dashboard'; $active = 'dashboard';

$c = [
  ['Enquiries (new)', db_val("SELECT COUNT(*) FROM enquiries WHERE status='new'"), 'chat-left-text', 'enquiries/?status=new'],
  ['Total enquiries', db_val('SELECT COUNT(*) FROM enquiries'), 'inbox', 'enquiries/'],
  ['Published blogs', db_val("SELECT COUNT(*) FROM blogs WHERE status='published'"), 'journal-richtext', 'blogs/'],
  ['Active programs', db_val("SELECT COUNT(*) FROM programs WHERE status='active'"), 'flower1', 'programs/'],
  ['Testimonials', db_val("SELECT COUNT(*) FROM testimonials WHERE status='active'"), 'stars', 'testimonials/'],
  ['Gallery images', db_val("SELECT COUNT(*) FROM gallery WHERE status='active'"), 'images', 'gallery/'],
  
];
$recent = db_all('SELECT id,name,phone,interest,status,created_at FROM enquiries ORDER BY id DESC LIMIT 6');
$blogs  = db_all('SELECT id,title,status,created_at FROM blogs ORDER BY id DESC LIMIT 5');

include __DIR__ . '/includes/header.php';
?>
<div class="grid stats">
<?php foreach ($c as [$label, $n, $icon, $href]): ?>
  <a class="stat" href="<?= url($href) ?>"><div class="ic"><i class="bi bi-<?= $icon ?>"></i></div><div><b><?= (int)$n ?></b><span><?= e($label) ?></span></div></a>
<?php endforeach; ?>
</div>

<div class="grid two">
  <div class="card">
    <div class="page-head" style="margin-bottom:6px"><h2 style="margin:0">Latest enquiries</h2><a href="<?= url('enquiries/') ?>" class="btn btn-ghost btn-sm">View all</a></div>
    <?php if (!$recent): ?><div class="empty"><i class="bi bi-inbox"></i>No enquiries yet.</div><?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>Name</th><th>Interest</th><th>Status</th><th>Date</th></tr></thead><tbody>
      <?php foreach ($recent as $r): ?>
        <tr><td><a class="cell-title" href="<?= url('enquiries/view.php?id=' . $r['id']) ?>"><?= e($r['name'] ?: 'Unknown') ?></a><span class="cell-sub"><?= e($r['phone']) ?></span></td>
        <td><?= e($r['interest']) ?></td><td><?= badge($r['status']) ?></td><td><?= fmt_date($r['created_at']) ?></td></tr>
      <?php endforeach; ?></tbody></table></div>
    <?php endif; ?>
  </div>

  <div>
    <div class="card">
      <h2>Quick actions</h2>
      <div style="display:grid;gap:10px">
        <a class="btn" href="<?= url('blogs/form.php') ?>"><i class="bi bi-plus-lg"></i> Write a blog post</a>
        <a class="btn btn-ghost" href="<?= url('testimonials/form.php') ?>"><i class="bi bi-plus-lg"></i> Add testimonial</a>
        <a class="btn btn-ghost" href="<?= url('programs/form.php') ?>"><i class="bi bi-plus-lg"></i> Add program</a>
        <a class="btn btn-ghost" href="<?= url('gallery/') ?>"><i class="bi bi-upload"></i> Upload gallery images</a>
        <a class="btn btn-ghost" href="<?= url('youtube/') ?>"><i class="bi bi-upload"></i> Upload gallery images</a>
      </div>
    </div>
    <div class="card">
      <h2>Recent blogs</h2>
      <?php if (!$blogs): ?><p class="cell-sub">No blog posts yet.</p><?php endif; ?>
      <?php foreach ($blogs as $b): ?>
        <div style="display:flex;justify-content:space-between;gap:10px;padding:8px 0;border-bottom:1px solid var(--line)">
          <a href="<?= url('blogs/form.php?id=' . $b['id']) ?>"><?= e($b['title']) ?></a><?= badge($b['status']) ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
