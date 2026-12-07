<?php
$pageTitle = 'Our YouTube Videos';
require 'includes/header.php';
include_once __DIR__ . '/includes/youtube_player.php';   // gives $ytChannel + popup player
$ytChannel = $ytChannel ?? '';

$per = 12;
$total = 0; $videos = [];
try {
  $total  = (int)(rows("SELECT COUNT(*) AS c FROM youtube_videos")[0]['c'] ?? 0);
  $pages  = max(1, (int)ceil($total / $per));
  $page   = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
  $videos = rows("SELECT youtube_id FROM youtube_videos ORDER BY id DESC LIMIT " . (int)$per . " OFFSET " . (int)(($page - 1) * $per));
} catch (Throwable $t) { $total = 0; $videos = []; }
$pages = $pages ?? 1; $page = $page ?? 1;
?>
<style>
.yt-page-head{text-align:center;max-width:700px;margin:0 auto 38px}
.yt-page-head h1{margin:10px 0}
.yt-page-head p{opacity:.8;line-height:1.7}
.yt-pager{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;margin-top:38px}
.yt-pager a,.yt-pager span{min-width:42px;height:42px;padding:0 14px;display:inline-flex;align-items:center;justify-content:center;border-radius:999px;border:1.5px solid #cdd9f2;background:#fff;color:#1F63D8;font-weight:600;text-decoration:none;box-sizing:border-box;transition:background .2s,color .2s}
.yt-pager a:hover{background:#1F63D8;color:#fff;border-color:#1F63D8}
.yt-pager .on{background:#1F63D8;color:#fff;border-color:#1F63D8}
.yt-empty{text-align:center;padding:50px 10px;opacity:.75}
</style>

<section class="sec"><div class="wrap">
  <div class="yt-page-head">
    <span class="kicker">Watch &amp; Practice</span>
    <h1>Our YouTube Videos</h1>
    <p>All our yoga sessions and practice videos in one place. Tap any video to play it right here.</p>
  </div>

  <?php if (!$videos): ?>
    <div class="yt-empty">Videos are coming soon.</div>
  <?php else: ?>
    <div class="yt-grid">
      <?php foreach ($videos as $v): $vid = e($v['youtube_id']); ?>
        <a class="yt-card" href="https://www.youtube.com/watch?v=<?= $vid ?>" target="_blank" rel="noopener" data-id="<?= $vid ?>" aria-label="Play video">
          <div class="yt-thumb">
            <img src="https://img.youtube.com/vi/<?= $vid ?>/hqdefault.jpg" alt="Kundan Yoga video" loading="lazy" decoding="async">
            <span class="yt-play" aria-hidden="true"></span>
            <span class="yt-label">Watch video</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
      <nav class="yt-pager" aria-label="Pages">
        <?php if ($page > 1): ?><a href="?page=<?= $page - 1 ?>">&larr; Prev</a><?php endif; ?>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
          <?php if ($i === $page): ?><span class="on"><?= $i ?></span><?php else: ?><a href="?page=<?= $i ?>"><?= $i ?></a><?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $pages): ?><a href="?page=<?= $page + 1 ?>">Next &rarr;</a><?php endif; ?>
      </nav>
    <?php endif; ?>

    <div class="yt-more">
      <a class="btn" href="<?= e($ytChannel !== '' ? $ytChannel : 'https://www.youtube.com/watch?v=' . $videos[0]['youtube_id']) ?>" target="_blank" rel="noopener">&#9654;&nbsp; <?= $ytChannel !== '' ? 'Visit our YouTube channel' : 'Watch on YouTube' ?></a>
    </div>
  <?php endif; ?>
</div></section>
<?php require 'includes/footer.php'; ?>