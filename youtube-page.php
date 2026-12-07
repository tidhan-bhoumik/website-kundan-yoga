<?php
$pageTitle = 'YouTube Videos';
$pageDesc  = 'Watch Kundan Yoga sessions, practice videos and yoga guidance on YouTube. Practice anytime, from anywhere.';
require 'includes/header.php';
require 'includes/blocks.php';

/* ====== SETTINGS ====== */
/* Your YouTube CHANNEL link, e.g. 'https://www.youtube.com/@yourchannel'.
   While it is empty, the channel button is hidden. */
$ytChannel = '';

/* Videos per page (pagination appears automatically when there are more) */
$perPage = 12;

/* ====== DATA ====== */
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$total = 0;
$ytVideos = [];
try {
  $cnt   = rows("SELECT COUNT(*) AS c FROM youtube_videos");
  $total = $cnt ? (int)$cnt[0]['c'] : 0;
  $pages = max(1, (int)ceil($total / $perPage));
  if ($page > $pages) $page = $pages;
  $offset = ($page - 1) * $perPage;
  $ytVideos = rows("SELECT id, youtube_id, youtube_url FROM youtube_videos ORDER BY id DESC LIMIT " . (int)$perPage . " OFFSET " . (int)$offset);
} catch (Throwable $t) {
  $ytVideos = []; $total = 0; $pages = 1;
}

$base = url('youtube-videos');
?>

<style>
/* ================= PAGE HEADER ================= */
.yv-hero{background:linear-gradient(135deg,#eef4ff,#f8fbff);border-bottom:1px solid #e6edfa;padding:56px 0 46px;text-align:center;position:relative;overflow:hidden}
.yv-hero:before{content:"";position:absolute;right:-90px;top:-90px;width:300px;height:300px;border-radius:50%;background:rgba(31,99,216,.07)}
.yv-hero:after{content:"";position:absolute;left:-70px;bottom:-110px;width:240px;height:240px;border-radius:50%;background:rgba(31,99,216,.05)}
.yv-hero .wrap{position:relative;z-index:1}
.yv-crumb{display:flex;justify-content:center;gap:8px;font-size:.88rem;font-weight:600;margin-bottom:14px;opacity:.85}
.yv-crumb a{color:#1F63D8;text-decoration:none}
.yv-crumb a:hover{text-decoration:underline}
.yv-hero h1{font-size:clamp(28px,4vw,42px);line-height:1.15;margin:8px 0 12px;text-wrap:balance}
.yv-hero p{max-width:640px;margin:0 auto;line-height:1.7;opacity:.82}
.yv-count{display:inline-flex;align-items:center;gap:8px;margin-top:20px;padding:8px 18px;border-radius:999px;background:#fff;color:#1F63D8;font-weight:700;font-size:.9rem;box-shadow:0 8px 20px rgba(20,50,110,.1)}

/* ================= VIDEO GRID ================= */
.yt-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
.yt-card{display:block;position:relative;border-radius:20px;overflow:hidden;background:#0f2350;box-shadow:0 10px 28px rgba(20,50,110,.12);transition:transform .3s,box-shadow .3s;text-decoration:none;cursor:pointer}
.yt-card:hover{transform:translateY(-6px);box-shadow:0 18px 38px rgba(20,50,110,.2)}
.yt-thumb{position:relative;aspect-ratio:16/9;overflow:hidden}
.yt-thumb img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .6s ease}
.yt-card:hover .yt-thumb img{transform:scale(1.06)}
.yt-thumb:after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(15,35,80,.55),transparent 60%);pointer-events:none}
.yt-play{position:absolute;left:50%;top:50%;z-index:2;width:64px;height:64px;margin:-32px 0 0 -32px;border-radius:50%;background:#1F63D8;box-shadow:0 8px 24px rgba(31,99,216,.45),0 0 0 8px rgba(255,255,255,.22);transition:transform .25s,background .25s}
.yt-play:before{content:"";position:absolute;left:50%;top:50%;margin:-10px 0 0 -6px;border-style:solid;border-width:10px 0 10px 17px;border-color:transparent transparent transparent #fff}
.yt-card:hover .yt-play{transform:scale(1.1);background:#1750b5}
.yt-label{position:absolute;left:16px;bottom:14px;z-index:2;color:#fff;font-weight:600;font-size:.9rem;letter-spacing:.2px}

/* ================= PAGINATION ================= */
.yv-pager{display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:8px;margin-top:42px}
.yv-pager a,.yv-pager span{min-width:42px;height:42px;padding:0 14px;display:inline-flex;align-items:center;justify-content:center;border-radius:999px;font-weight:700;font-size:.92rem;text-decoration:none;box-sizing:border-box}
.yv-pager a{background:#fff;color:#1F63D8;border:1.5px solid #cdd9f2;transition:background .2s,color .2s,border-color .2s}
.yv-pager a:hover{background:#1F63D8;color:#fff;border-color:#1F63D8}
.yv-pager .cur{background:#1F63D8;color:#fff;border:1.5px solid #1F63D8}
.yv-pager .off{background:#f1f4fa;color:#a5b0c8;border:1.5px solid #e6edfa}

/* ================= CHANNEL BUTTON + EMPTY ================= */
.yv-more{display:flex;justify-content:center;margin-top:40px}
.yv-more .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px}
.yv-empty{text-align:center;padding:60px 20px;border-radius:20px;background:#f3f7ff;line-height:1.7}
.yv-empty h3{margin:0 0 8px}

/* ================= POPUP PLAYER ================= */
.yt-modal{position:fixed;inset:0;z-index:99999;display:none;align-items:center;justify-content:center;padding:20px;background:rgba(10,22,52,.82);-webkit-backdrop-filter:blur(4px);backdrop-filter:blur(4px)}
.yt-modal.open{display:flex;animation:ytfade .25s ease}
@keyframes ytfade{from{opacity:0}to{opacity:1}}
.yt-box{position:relative;width:100%;max-width:960px}
.yt-frame{position:relative;aspect-ratio:16/9;background:#000;border-radius:16px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,.5)}
.yt-frame iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
.yt-bar{display:flex;justify-content:center;margin-top:16px}
.yt-bar .btn{display:inline-flex;align-items:center;gap:8px}
.yt-x{position:absolute;right:0;top:-48px;width:40px;height:40px;border:0;border-radius:50%;background:#fff;color:#1F63D8;font-size:20px;line-height:1;cursor:pointer;box-shadow:0 6px 18px rgba(0,0,0,.25);transition:background .2s,color .2s}
.yt-x:hover{background:#1F63D8;color:#fff}
html.yt-lock{overflow:hidden}

/* ================= RESPONSIVE ================= */
@media (max-width:1024px){ .yt-grid{grid-template-columns:repeat(2,1fr)} }
@media (max-width:600px){
  .yv-hero{padding:40px 0 34px}
  .yt-grid{grid-template-columns:1fr;gap:18px}
  .yt-play{width:56px;height:56px;margin:-28px 0 0 -28px}
  .yt-modal{padding:12px}
  .yt-x{top:-46px}
  .yv-pager a,.yv-pager span{min-width:38px;height:38px;padding:0 12px}
}
@media (prefers-reduced-motion:reduce){ .yt-card,.yt-thumb img,.yt-play{transition:none} .yt-modal.open{animation:none} }
</style>

<!-- ================= PAGE HEADER ================= -->
<section class="yv-hero"><div class="wrap">
  <div class="yv-crumb"><a href="<?= url() ?>">Home</a><span>/</span><span>YouTube Videos</span></div>
  <span class="kicker">Watch &amp; Practice</span>
  <h1>Practice with Kundan Yoga on YouTube</h1>
  <p>Watch our yoga sessions and practice videos anytime, from anywhere. Tap a video to play it right here.</p>
  <?php if ($total): ?><div class="yv-count">&#9654; <?= (int)$total ?> video<?= $total === 1 ? '' : 's' ?></div><?php endif; ?>
</div></section>

<!-- ================= ALL VIDEOS ================= -->
<section class="sec" id="ytSection"><div class="wrap">

  <?php if (!$ytVideos): ?>
    <div class="yv-empty">
      <h3>Videos are coming soon</h3>
      <p>We are adding new yoga videos. Please check back shortly.</p>
      <p style="margin-top:18px"><a class="btn" href="<?= url() ?>">Back to Home</a></p>
    </div>
  <?php else: ?>

    <div class="yt-grid">
      <?php foreach ($ytVideos as $v): $vid = e($v['youtube_id']); ?>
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
      <nav class="yv-pager" aria-label="Video pages">
        <?php if ($page > 1): ?>
          <a href="<?= $base . ($page - 1 > 1 ? '?page=' . ($page - 1) : '') ?>" rel="prev">&#10094; Prev</a>
        <?php else: ?>
          <span class="off">&#10094; Prev</span>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $pages; $i++):
          if ($i === 1 || $i === $pages || abs($i - $page) <= 1):
            if ($i === $page): ?>
              <span class="cur" aria-current="page"><?= $i ?></span>
            <?php else: ?>
              <a href="<?= $base . ($i > 1 ? '?page=' . $i : '') ?>"><?= $i ?></a>
            <?php endif;
          elseif ($i === 2 && $page > 3 || $i === $pages - 1 && $page < $pages - 2): ?>
            <span class="off">&hellip;</span>
          <?php endif;
        endfor; ?>

        <?php if ($page < $pages): ?>
          <a href="<?= $base . '?page=' . ($page + 1) ?>" rel="next">Next &#10095;</a>
        <?php else: ?>
          <span class="off">Next &#10095;</span>
        <?php endif; ?>
      </nav>
    <?php endif; ?>

    <?php if ($ytChannel !== ''): ?>
      <div class="yv-more">
        <a class="btn" href="<?= e($ytChannel) ?>" target="_blank" rel="noopener">&#9654;&nbsp; Visit our YouTube channel</a>
      </div>
    <?php endif; ?>

  <?php endif; ?>

</div></section>

<?php if ($ytVideos): ?>
<div class="yt-modal" id="ytModal" role="dialog" aria-modal="true" aria-hidden="true" aria-label="Video player">
  <div class="yt-box">
    <button class="yt-x" type="button" aria-label="Close video">&times;</button>
    <div class="yt-frame"></div>
    <div class="yt-bar"><a class="btn yt-go" href="#" target="_blank" rel="noopener">&#9654;&nbsp; Watch on YouTube</a></div>
  </div>
</div>

<script>
/* ---------- YouTube popup player ---------- */
(function () {
  var sec = document.getElementById('ytSection'), modal = document.getElementById('ytModal');
  if (!sec || !modal) return;
  document.body.appendChild(modal);   /* keeps the popup above everything */
  var frame = modal.querySelector('.yt-frame'), go = modal.querySelector('.yt-go'), closeBtn = modal.querySelector('.yt-x'), last = null;

  function open(id, trigger) {
    last = trigger;
    frame.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) +
      '?autoplay=1&rel=0&modestbranding=1" title="YouTube video player" ' +
      'allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>';
    go.href = 'https://www.youtube.com/watch?v=' + encodeURIComponent(id);
    modal.classList.add('open'); modal.setAttribute('aria-hidden', 'false');
    document.documentElement.classList.add('yt-lock');
    closeBtn.focus();
  }
  function close() {
    modal.classList.remove('open'); modal.setAttribute('aria-hidden', 'true');
    frame.innerHTML = '';              /* removing the player stops the video */
    document.documentElement.classList.remove('yt-lock');
    if (last) last.focus();
  }

  sec.addEventListener('click', function (e) {
    var card = e.target.closest ? e.target.closest('.yt-card') : null;
    if (!card || e.ctrlKey || e.metaKey || e.shiftKey || e.button === 1) return;   /* let "open in new tab" work */
    e.preventDefault();
    open(card.getAttribute('data-id'), card);
  });
  closeBtn.addEventListener('click', close);
  modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });
})();
</script>
<?php endif; ?>

<?php book_form(); ?>

<?php require 'includes/footer.php'; ?>