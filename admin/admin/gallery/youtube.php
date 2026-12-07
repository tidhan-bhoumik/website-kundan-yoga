<?php
require __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'YouTube Videos'; $active = 'youtube';
$self = 'gallery/youtube.php';

/* Table is created automatically on first visit (same SQL is in youtube_videos.sql) */
$createSql = "CREATE TABLE IF NOT EXISTS youtube_videos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  youtube_url VARCHAR(500) NOT NULL,
  youtube_id VARCHAR(20) NOT NULL,
  thumbnail VARCHAR(255) DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
try { db_exec($createSql); } catch (Throwable $t) { /* no CREATE permission - handled below */ }
$tableOk = false;
try { $tableOk = (bool)db_val("SHOW TABLES LIKE 'youtube_videos'"); } catch (Throwable $t) {}
if (!$tableOk) {
    include __DIR__ . '/../includes/header.php';
    echo '<div class="card"><h2>Table missing</h2><p>Could not create table <b>youtube_videos</b>. Open phpMyAdmin, select your database, go to the <b>SQL</b> tab, run the query below, then refresh this page.</p><pre style="white-space:pre-wrap;background:#f4f6fb;padding:12px;border-radius:8px">' . e($createSql) . '</pre></div>';
    include __DIR__ . '/../includes/footer.php';
    exit;
}

/* Get the 11-character video ID from any common YouTube link */
function youtube_id(string $url): ?string {
    $url = trim($url);
    if (preg_match('~^[A-Za-z0-9_-]{11}$~', $url)) return $url;
    if (!preg_match('~^https?://~i', $url)) $url = 'https://' . $url;
    $p = parse_url($url);
    if (!$p || empty($p['host'])) return null;
    $host = strtolower(preg_replace('~^(www|m)\.~', '', $p['host']));
    $path = $p['path'] ?? '';
    $id = null;
    if ($host === 'youtu.be') {
        $id = trim($path, '/');
    } elseif (in_array($host, ['youtube.com', 'music.youtube.com', 'youtube-nocookie.com'], true)) {
        if (preg_match('~^/(embed|shorts|live|v)/([^/?&#]+)~', $path, $m)) $id = $m[2];
        else { parse_str($p['query'] ?? '', $qs); $id = $qs['v'] ?? null; }
    }
    return ($id && preg_match('~^[A-Za-z0-9_-]{11}$~', $id)) ? $id : null;
}

$errors = [];
$editId = (int)($_GET['edit'] ?? 0);

if (is_post()) {
    csrf_check();
    $act = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);

    if ($act === 'delete') {
        $r = db_one('SELECT thumbnail FROM youtube_videos WHERE id=?', [$id]);
        if ($r) { delete_file($r['thumbnail']); db_exec('DELETE FROM youtube_videos WHERE id=?', [$id]); flash('success', 'Video deleted.'); }
        redirect($self);
    }

    if ($act === 'save') {
        $editId = $id;
        $row = $id ? db_one('SELECT * FROM youtube_videos WHERE id=?', [$id]) : null;
        $url = post('youtube_url'); $yid = youtube_id($url);
        if ($url === '') $errors['url'] = 'YouTube link is required.';
        elseif (!$yid)   $errors['url'] = 'This does not look like a valid YouTube link.';

        if (!$errors) {
            try {
                $thumb = upload_image('thumbnail', 'youtube', $row['thumbnail'] ?? null);
                if (!empty($_POST['remove_thumb']) && $thumb && $thumb === ($row['thumbnail'] ?? null)) { delete_file($thumb); $thumb = null; }
                if ($id && $row) db_exec('UPDATE youtube_videos SET youtube_url=?, youtube_id=?, thumbnail=? WHERE id=?', [$url, $yid, $thumb, $id]);
                else             db_exec('INSERT INTO youtube_videos (youtube_url, youtube_id, thumbnail) VALUES (?,?,?)', [$url, $yid, $thumb]);
                flash('success', $id ? 'Video updated.' : 'Video added.');
                redirect($self);
            } catch (RuntimeException $ex) { $errors['thumb'] = $ex->getMessage(); }
        }
    }
}

$row  = $editId ? db_one('SELECT * FROM youtube_videos WHERE id=?', [$editId]) : null;
if ($editId && !$row) $editId = 0;
$row  = $row ?: [];
$rows = db_all('SELECT * FROM youtube_videos ORDER BY id DESC');
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2><?= $editId ? 'Edit video' : 'Add YouTube video' ?></h2>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= (int)$editId ?>">
    <div class="form-grid">
      <div class="full">
        <label>YouTube link *</label>
        <input type="text" name="youtube_url" maxlength="500" placeholder="https://www.youtube.com/watch?v=xxxxxxxxxxx" value="<?= old($row, 'youtube_url') ?>" required>
        <?php if (isset($errors['url'])): ?><div class="err"><?= e($errors['url']) ?></div><?php endif; ?>
        <div class="hint"><span>Works with watch, youtu.be, shorts, live and embed links</span></div>
      </div>
      <div class="full">
        <label>Thumbnail <small>(optional)</small></label>
        <div class="img-field">
          <img id="prev" class="img-prev" src="<?= e(img_url($row['thumbnail'] ?? '')) ?>" alt="" style="<?= empty($row['thumbnail']) ? 'display:none' : '' ?>">
          <input type="file" name="thumbnail" accept="image/*" data-preview="#prev">
        </div>
        <?php if (!empty($row['thumbnail'])): ?><label class="check"><input type="checkbox" name="remove_thumb" value="1"> Remove uploaded thumbnail</label><?php endif; ?>
        <?php if (isset($errors['thumb'])): ?><div class="err"><?= e($errors['thumb']) ?></div><?php endif; ?>
        <div class="hint"><span>JPG, PNG, WEBP · max <?= MAX_UPLOAD_MB ?> MB · if empty, YouTube's own thumbnail is used</span></div>
      </div>
    </div>
    <div class="form-foot" style="margin-top:18px">
      <button class="btn"><i class="bi bi-check2"></i> <?= $editId ? 'Update' : 'Add video' ?></button>
      <?php if ($editId): ?><a class="btn btn-ghost" href="<?= url($self) ?>">Cancel</a><?php endif; ?>
    </div>
  </form>
</div>

<?php if (!$rows): ?>
  <div class="card"><div class="empty"><i class="bi bi-youtube"></i>No videos added yet.</div></div>
<?php else: ?>
<div class="gal">
<?php foreach ($rows as $r):
  $thumb = $r['thumbnail'] ? img_url($r['thumbnail']) : 'https://img.youtube.com/vi/' . $r['youtube_id'] . '/hqdefault.jpg'; ?>
  <div class="gal-item">
    <img src="<?= e($thumb) ?>" alt="" loading="lazy">
    <div class="gal-body">
      <div style="font-size:12.5px;word-break:break-all"><?= e($r['youtube_url']) ?></div>
      <div class="row"><span class="cell-sub"><?= fmt_date($r['created_at']) ?></span>
        <span style="margin-left:auto" class="actions">
          <a class="icon-btn" target="_blank" rel="noopener" title="Open on YouTube" href="https://www.youtube.com/watch?v=<?= e($r['youtube_id']) ?>"><i class="bi bi-youtube"></i></a>
          <a class="icon-btn" title="Edit" href="<?= url($self . '?edit=' . $r['id']) ?>"><i class="bi bi-pencil"></i></a>
          <?= action_form('delete', (int)$r['id'], 'trash', 'Delete', 'danger', 'Delete this video?') ?>
        </span></div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>