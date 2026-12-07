<?php require_once __DIR__ . '/config.php';
$pageTitle = $pageTitle ?? 'Kundan Yoga';
$pageDesc  = $pageDesc  ?? 'Practical, authentic yoga for modern life. Online classes, teacher training, wellness programs and donations for good work.';
$cur = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$nav = ['' => 'Home', 'about' => 'About', 'programs' => 'Programs', 'teacher-training' => 'Teacher Training',
        'blog' => 'Blog','gallery' => 'Gallery', 'donate' => 'Donations', 'contact' => 'Contact'];
?><!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Kundan Yoga</title>
<meta name="description" content="<?= e($pageDesc) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<style>
/* Header. Move this into css/style.css later if you prefer. */
.hd{position:sticky;top:0;z-index:100;background:rgba(255,255,255,.94);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);border-bottom:1px solid #e6edfa;transition:box-shadow .25s}
.hd.scrolled{box-shadow:0 8px 24px rgba(20,50,110,.12)}
.hd-bar{display:flex;align-items:center;justify-content:space-between;gap:20px;min-height:104px;transition:min-height .25s}
.hd.scrolled .hd-bar{min-height:80px}
.hd-logo{display:flex;align-items:center;flex:none}
.hd-logo img{height:84px;width:auto;display:block;transition:height .25s}
.hd.scrolled .hd-logo img{height:62px}
.hd-nav{display:flex;align-items:center;gap:4px}
.hd-nav a.lk{position:relative;padding:10px 14px;border-radius:999px;font-weight:600;font-size:.93rem;color:#1b2a4a;text-decoration:none;white-space:nowrap;transition:background .2s,color .2s}
.hd-nav a.lk:hover{background:#eef4ff;color:#1e5bd8}
.hd-nav a.lk.on{background:#e3edff;color:#1e5bd8}
.hd-cta{margin-left:10px;display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:999px;background:linear-gradient(135deg,#1e5bd8,#3d7bff);color:#fff;font-weight:700;font-size:.92rem;text-decoration:none;white-space:nowrap;box-shadow:0 8px 20px rgba(30,91,216,.28);transition:transform .2s,box-shadow .2s}
.hd-cta:hover{transform:translateY(-2px);box-shadow:0 12px 24px rgba(30,91,216,.34)}
.hd-burger{display:none;width:46px;height:46px;border:0;border-radius:12px;background:#eef4ff;cursor:pointer;position:relative;flex:none}
.hd-burger span{position:absolute;left:12px;right:12px;height:2.5px;border-radius:2px;background:#1e5bd8;transition:transform .25s,opacity .2s,top .25s}
.hd-burger span:nth-child(1){top:15px}
.hd-burger span:nth-child(2){top:22px}
.hd-burger span:nth-child(3){top:29px}
.hd-burger.open span:nth-child(1){top:22px;transform:rotate(45deg)}
.hd-burger.open span:nth-child(2){opacity:0}
.hd-burger.open span:nth-child(3){top:22px;transform:rotate(-45deg)}

@media(max-width:1020px){
  .hd-bar{min-height:84px}
  .hd-logo img{height:64px}
  .hd.scrolled .hd-bar{min-height:70px}
  .hd.scrolled .hd-logo img{height:52px}
  .hd-burger{display:block}
  .hd-nav{position:absolute;left:0;right:0;top:100%;flex-direction:column;align-items:stretch;gap:4px;padding:14px 18px 20px;background:#fff;border-bottom:1px solid #e6edfa;box-shadow:0 18px 30px rgba(20,50,110,.12);max-height:0;overflow:hidden;opacity:0;visibility:hidden;padding-top:0;padding-bottom:0;transition:max-height .3s ease,opacity .25s,padding .3s,visibility .3s}
  .hd-nav.open{max-height:90vh;opacity:1;visibility:visible;padding-top:14px;padding-bottom:20px;overflow-y:auto}
  .hd-nav a.lk{padding:13px 16px;border-radius:12px;font-size:1rem}
  .hd-cta{margin:10px 0 0;justify-content:center;padding:14px}
}
</style>
</head><body>
<header class="hd" id="hd"><div class="wrap hd-bar">
  <a class="hd-logo" href="<?= url() ?>"><img src="<?= asset('/img/Kundan.png') ?>" alt="Kundan Yoga" height="84"></a>
  <button class="hd-burger" id="hdBurger" type="button" aria-label="Menu" aria-expanded="false" aria-controls="hdNav"><span></span><span></span><span></span></button>
  <nav class="hd-nav" id="hdNav">
    <?php foreach ($nav as $slug => $label): ?>
      <a class="lk <?= $cur === $slug || ($slug === 'blog' && strpos($cur, 'blog') === 0) ? 'on' : '' ?>" href="<?= url($slug) ?>"><?= $label ?></a>
    <?php endforeach; ?>
    <a class="hd-cta" href="<?= url('contact') ?>">Book a Class</a>
  </nav>
</div></header>
<script>
(function () {
  var hd = document.getElementById('hd'), b = document.getElementById('hdBurger'), n = document.getElementById('hdNav');
  function close() { n.classList.remove('open'); b.classList.remove('open'); b.setAttribute('aria-expanded', 'false'); }
  b.addEventListener('click', function () {
    var o = n.classList.toggle('open');
    b.classList.toggle('open', o);
    b.setAttribute('aria-expanded', o ? 'true' : 'false');
  });
  n.addEventListener('click', function (e) { if (e.target.closest('a')) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
  window.addEventListener('resize', function () { if (window.innerWidth > 1020) close(); });
  function sc() { hd.classList.toggle('scrolled', window.scrollY > 10); }
  window.addEventListener('scroll', sc, { passive: true }); sc();
})();
</script>
<main>