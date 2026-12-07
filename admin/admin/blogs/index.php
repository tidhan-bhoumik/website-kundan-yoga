<?php
require __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Blogs'; $active = 'blogs';

if (is_post()) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete') {
        $row = db_one('SELECT image FROM blogs WHERE id=?', [$id]);
        if ($row) { delete_file($row['image']); db_exec('DELETE FROM blogs WHERE id=?', [$id]); flash('success', 'Blog post deleted.'); }
    } elseif (($_POST['action'] ?? '') === 'toggle') {
        db_exec("UPDATE blogs SET status=IF(status='published','draft','published') WHERE id=?", [$id]);
        flash('success', 'Status updated.');
    }
    redirect('blogs/');
}

$q = trim($_GET['q'] ?? ''); $st = $_GET['status'] ?? ''; $cat = $_GET['category'] ?? '';
$where = ['1=1']; $params = [];
if ($q !== '')  { $where[] = '(title LIKE ? OR excerpt LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
if (in_array($st, ['draft', 'published'], true)) { $where[] = 'status=?'; $params[] = $st; }
if ($cat !== '') { $where[] = 'category=?'; $params[] = $cat; }
$W = implode(' AND ', $where);

$pg   = paginate((int)db_val("SELECT COUNT(*) FROM blogs WHERE $W", $params));
$rows = db_all("SELECT id,title,slug,category,image,status,created_at FROM blogs WHERE $W ORDER BY id DESC LIMIT {$pg['per']} OFFSET {$pg['offset']}", $params);
$cats = db_all("SELECT DISTINCT category FROM blogs WHERE category IS NOT NULL AND category<>'' ORDER BY category");

include __DIR__ . '/../includes/header.php';
?>
<div class="page-head">
  <div><p><?= $pg['total'] ?> post<?= $pg['total'] == 1 ? '' : 's' ?> found</p></div>
  <a class="btn" href="<?= url('blogs/form.php') ?>"><i class="bi bi-plus-lg"></i> New post</a>
</div>
<div class="card">
  <form class="toolbar" method="get">
    <input type="search" name="q" placeholder="Search title…" value="<?= e($q) ?>">
    <select name="status"><option value="">All status</option>
      <option value="published"<?= selected($st, 'published') ?>>Published</option><option value="draft"<?= selected($st, 'draft') ?>>Draft</option></select>
    <select name="category"><option value="">All categories</option>
      <?php foreach ($cats as $c): ?><option<?= selected($cat, $c['category']) ?>><?= e($c['category']) ?></option><?php endforeach; ?></select>
    <button class="btn btn-ghost">Filter</button>
    <?php if ($q || $st || $cat): ?><a href="<?= url('blogs/') ?>" class="btn btn-ghost">Reset</a><?php endif; ?>
  </form>
  <?php if (!$rows): ?><div class="empty"><i class="bi bi-journal-richtext"></i>No blog posts found.</div><?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th></th><th>Title</th><th>Category</th><th>Status</th><th>Date</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php if ($r['image']): ?><img class="thumb" src="<?= e(img_url($r['image'])) ?>" alt=""><?php else: ?><div class="thumb"></div><?php endif; ?></td>
        <td><a class="cell-title" href="<?= url('blogs/form.php?id=' . $r['id']) ?>"><?= e($r['title']) ?></a><span class="cell-sub">/<?= e($r['slug']) ?></span></td>
        <td><?= e($r['category'] ?: '—') ?></td>
        <td><?= badge($r['status']) ?></td>
        <td><?= fmt_date($r['created_at']) ?></td>
        <td><div class="actions">
          <?php if ($r['status'] === 'published'): ?><a class="icon-btn" target="_blank" title="View" href="<?= e(PUBLIC_URL . str_replace('{slug}', $r['slug'], BLOG_URL_PATTERN)) ?>"><i class="bi bi-eye"></i></a><?php endif; ?>
          <a class="icon-btn" title="Edit" href="<?= url('blogs/form.php?id=' . $r['id']) ?>"><i class="bi bi-pencil"></i></a>
          <?= action_form('toggle', (int)$r['id'], $r['status'] === 'published' ? 'toggle-on' : 'toggle-off', $r['status'] === 'published' ? 'Move to draft' : 'Publish') ?>
          <?= action_form('delete', (int)$r['id'], 'trash', 'Delete', 'danger', 'Delete this blog post permanently?') ?>
        </div></td>
      </tr>
    <?php endforeach; ?></tbody></table></div>
  <?= pager($pg) ?>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
