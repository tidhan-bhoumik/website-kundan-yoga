<?php
$pageTitle = 'Gallery';
$pageDesc  = 'Moments from Kundan Yoga classes, workshops and retreats.';
require 'includes/header.php';

$shuffle = false;   // true = har baar images random order mein dikhengi

if (!function_exists('img_src')) {
    function img_src($p) {
        $p = trim((string)$p);
        if ($p === '') return '';
        if (preg_match('#^(https?:)?//#i', $p)) return $p;
        return '/admin/' . ltrim($p, '/');
    }
}

$order = $shuffle ? 'RAND()' : 'sort_order, id DESC';
$g = rows("SELECT title, image FROM gallery WHERE status='active' ORDER BY $order");
?>
<style>
/* Masonry: har image apni natural height/size mein */
.kg-masonry{column-count:3;column-gap:18px}
.kg-item{break-inside:avoid;margin:0 0 18px;border-radius:14px;overflow:hidden;position:relative;cursor:zoom-in;background:#eef2f9}
.kg-item img{width:100%;height:auto;display:block;transition:transform .45s ease}
.kg-item:hover img{transform:scale(1.04)}
.kg-item figcaption{position:absolute;left:0;right:0;bottom:0;padding:26px 14px 12px;color:#fff;font-size:14px;font-weight:600;background:linear-gradient(transparent,rgba(10,20,45,.7));opacity:0;transition:.3s}
.kg-item:hover figcaption{opacity:1}
@media(max-width:900px){.kg-masonry{column-count:2}}
@media(max-width:520px){.kg-masonry{column-count:1}}

/* Lightbox */
.kg-lb{position:fixed;inset:0;background:rgba(8,14,32,.94);z-index:9999;display:none;align-items:center;justify-content:center;flex-direction:column;padding:20px}
.kg-lb.open{display:flex}
.kg-stage{position:relative;max-width:92vw;max-height:80vh;display:flex}
.kg-stage img{max-width:92vw;max-height:80vh;width:auto;height:auto;border-radius:10px;box-shadow:0 20px 60px rgba(0,0,0,.5);user-select:none;-webkit-user-drag:none}
.kg-cap{color:#dbe3f5;margin-top:14px;text-align:center;font-size:15px;min-height:22px}
.kg-count{position:absolute;top:18px;left:22px;color:#b9c5e3;font-size:14px}
.kg-btn{position:absolute;border:0;background:rgba(255,255,255,.12);color:#fff;width:48px;height:48px;border-radius:50%;font-size:26px;cursor:pointer;display:grid;place-items:center;transition:.2s}
.kg-btn:hover{background:rgba(255,255,255,.28)}
.kg-prev{left:20px;top:50%;transform:translateY(-50%)}
.kg-next{right:20px;top:50%;transform:translateY(-50%)}
.kg-close{top:16px;right:20px}
@media(max-width:600px){.kg-prev,.kg-next{top:auto;bottom:24px;transform:none}.kg-prev{left:24px}.kg-next{right:24px}}
</style>

<section class="page-h">
  <div class="wrap"><h1>Gallery</h1></div>
</section>

<section class="sec">
  <div class="wrap">
    <?php if (!$g): ?>
      <div class="empty">Photos will be added soon.</div>
    <?php else: ?>
      <div class="kg-masonry" id="kgGrid">
        <?php foreach ($g as $i => $x): ?>
          <figure class="kg-item" data-i="<?= $i ?>" data-src="<?= e(img_src($x['image'])) ?>" data-title="<?= e($x['title']) ?>">
            <img src="<?= e(img_src($x['image'])) ?>" alt="<?= e($x['title']) ?>" loading="lazy">
            <?php if (!empty($x['title'])): ?><figcaption><?= e($x['title']) ?></figcaption><?php endif; ?>
          </figure>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<div class="kg-lb" id="kgLb" aria-modal="true" role="dialog">
  <span class="kg-count" id="kgCount"></span>
  <button class="kg-btn kg-close" id="kgClose" aria-label="Close">&times;</button>
  <button class="kg-btn kg-prev" id="kgPrev" aria-label="Previous">&#8249;</button>
  <div class="kg-stage"><img id="kgImg" alt=""></div>
  <button class="kg-btn kg-next" id="kgNext" aria-label="Next">&#8250;</button>
  <div class="kg-cap" id="kgCap"></div>
</div>

<script>
(function () {
  var items = Array.prototype.slice.call(document.querySelectorAll('.kg-item'));
  if (!items.length) return;
  var lb = document.getElementById('kgLb'), img = document.getElementById('kgImg'),
      cap = document.getElementById('kgCap'), cnt = document.getElementById('kgCount');
  var cur = 0;

  function show(i) {
    cur = (i + items.length) % items.length;
    var it = items[cur];
    img.src = it.dataset.src;
    img.alt = it.dataset.title || '';
    cap.textContent = it.dataset.title || '';
    cnt.textContent = (cur + 1) + ' / ' + items.length;
    // agli aur pichli image pehle se load kar lo
    [cur + 1, cur - 1].forEach(function (n) {
      var p = items[(n + items.length) % items.length]; (new Image()).src = p.dataset.src;
    });
  }
  function open(i) { show(i); lb.classList.add('open'); document.body.style.overflow = 'hidden'; }
  function close() { lb.classList.remove('open'); document.body.style.overflow = ''; img.src = ''; }

  items.forEach(function (it, i) { it.addEventListener('click', function () { open(i); }); });
  document.getElementById('kgPrev').onclick = function (e) { e.stopPropagation(); show(cur - 1); };
  document.getElementById('kgNext').onclick = function (e) { e.stopPropagation(); show(cur + 1); };
  document.getElementById('kgClose').onclick = close;

  // Image ke left half par click = pichli, right half par click = agli
  img.addEventListener('click', function (e) {
    e.stopPropagation();
    var r = img.getBoundingClientRect();
    show((e.clientX - r.left) < r.width / 2 ? cur - 1 : cur + 1);
  });
  img.addEventListener('mousemove', function (e) {
    var r = img.getBoundingClientRect();
    img.style.cursor = (e.clientX - r.left) < r.width / 2 ? 'w-resize' : 'e-resize';
  });
  // Image ke bahar (dark area) click = band
  lb.addEventListener('click', function (e) { if (e.target === lb || e.target.classList.contains('kg-stage') || e.target === cap) close(); });

  // Keyboard
  document.addEventListener('keydown', function (e) {
    if (!lb.classList.contains('open')) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowLeft') show(cur - 1);
    else if (e.key === 'ArrowRight') show(cur + 1);
  });

  // Mobile swipe
  var sx = null;
  lb.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
  lb.addEventListener('touchend', function (e) {
    if (sx === null) return;
    var dx = e.changedTouches[0].clientX - sx; sx = null;
    if (Math.abs(dx) > 50) show(dx < 0 ? cur + 1 : cur - 1);
  });
})();
</script>

<?php require 'includes/footer.php'; ?>