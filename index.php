<?php
$pageTitle = 'Yoga, Wellness, Education & Research';
require 'includes/header.php';
require 'includes/blocks.php';

/* ====== CHANGE YOUR IMAGES HERE ====== Full link (https://...), a site path (/assets/img/x.jpg) or a file name inside your images folder. */
$heroImg    = '/assets/img/slider.jpg';
$kundanImg  = '/assets/img/slider2.jpg';
$slider3    = '/assets/img/imageslider.jpeg';
$slider4    = '/assets/img/slider4.jpg';
$founderImg = '/assets/img/founder.jpg';
$slider6 = '/assets/img/slider6.jpeg';

/* ====== HERO SLIDES ======
   type = 'image' or 'video' (video can have an optional 'poster'). Add or remove freely.
   Slides change automatically every 5 seconds, with a soft crossfade. */
$heroSlides = [
      ['type' => 'image', 'src' => $slider3, 'alt' => 'slider6'],
  ['type' => 'image', 'src' => $slider6,    'alt' => 'Kundan Yoga'],
  ['type' => 'image', 'src' => $heroImg,    'alt' => 'Kundan Yoga session'],
  ['type' => 'image', 'src' => $slider4,    'alt' => 'Kundan Yoga class'],
  ['type' => 'image', 'src' => $founderImg, 'alt' => 'Yogacharya Kundan'],
  
];

/* ====== EXPLORE CARDS ======
   [title, text, link, image, icon]  (change any image path here) */
$explore = [
  ['Yoga Classes',     'Structured morning and evening sessions for beginners and practitioners.',           'programs#classes',  'assets/img/yoga.jpeg',     '🧘'],
  ['Teacher Training', 'Learn yoga. Understand yoga. Teach yoga. A 200 hour certificate program.',           'teacher-training',  '/assets/img/teacher.jpeg', '🎓'],
  ['Yoga Wellness',    'Prenatal &amp; postnatal and therapeutic yoga for relaxation and wellbeing.',        'programs#wellness', '/assets/img/welness.jpeg', '🌿'],
  ['Workshops',        'Focused workshops and advanced sessions to deepen your practice and understanding.', 'programs#workshops','/assets/img/DSC_0930.JPG', '📚'],
  ['Gallery',          'A look at our classes, programs and community moments.',                             'gallery',           '/assets/img/IMG_2590.JPG', '📷'],
  ['Donations',        'Support plantation drives, food for children in need and other good work.',          'donate',            '/assets/img/donate.png',   '🙏'],
];

/* ====== HELPERS ====== */
function pic($p) {
  $p = trim((string)$p);
  if (preg_match('~^(https?:)?//~', $p)) return $p;
  $p = str_replace(' ', '%20', $p);   /* file names with spaces */
  if ($p !== '' && ($p[0] === '/' || strpos($p, 'assets/') === 0)) return url(ltrim($p, '/'));
  return asset('images/' . ltrim($p, '/'));
}

/* Uploads are served from /admin/uploads/... on the live server. */
if (!function_exists('img_url')) {
  function img_url($p, $folder = 'blogs') {
    $p = trim((string)$p);
    if ($p === '') return '';
    if (preg_match('~^(https?:)?//~', $p)) return $p;
    $p = preg_replace('~^(\.\./|\./)+~', '', ltrim($p, '/'));
    $p = preg_replace('~^admin/~', '', $p);
    if (strpos($p, 'uploads/') !== 0) $p = 'uploads/' . $folder . '/' . $p;
    return url('admin/' . $p);
  }
}

/* First non-empty value from a list of possible column names. */
function pick($row, $keys) {
  foreach ($keys as $k) if (isset($row[$k]) && trim((string)$row[$k]) !== '') return trim((string)$row[$k]);
  return '';
}

/* ====== TESTIMONIALS (column names are matched flexibly) ====== */
$testimonials = array_values(array_filter(rows("SELECT * FROM testimonials"), function ($r) {
  foreach (['status', 'is_active', 'active', 'published'] as $k) {
    if (array_key_exists($k, $r)) return in_array(strtolower((string)$r[$k]), ['1', 'active', 'published', 'approved', 'yes', 'on'], true);
  }
  return true;
}));
usort($testimonials, function ($a, $b) { return (int)($b['id'] ?? 0) <=> (int)($a['id'] ?? 0); });

$blogs = rows("SELECT title,slug,excerpt,image,created_at FROM blogs WHERE status='published' ORDER BY created_at DESC LIMIT 3");
?>

<style>
/* ================= HERO (flat, one piece) ================= */
:root{--hero-bg:#f3f7ff}   /* the photo fades into this color; match it to your theme */
.hero{padding:0;background:var(--hero-bg);overflow:hidden}
.hgrid{display:grid;grid-template-columns:1.05fr 1fr;align-items:stretch;min-height:clamp(500px,76vh,660px)}

/* Photo fills the full hero height; only a short strip on its right edge fades into the background */
.hero-img{position:relative;min-width:0;background:var(--hero-bg)}
.hslider{position:absolute;inset:0;overflow:hidden;background:transparent;
  -webkit-mask-image:linear-gradient(to right,#000 80%,transparent 100%);
          mask-image:linear-gradient(to right,#000 80%,transparent 100%)}

/* Invisible change: pure crossfade, no movement.
   The old photo stays fully visible underneath while the new one fades in on top,
   so the background never shows through and you cannot see "when" it switched. */
.hslide{position:absolute;inset:0;overflow:hidden;opacity:0;z-index:0}
.hslide.under{opacity:1;z-index:1}
.hslide.active{opacity:1;z-index:2;transition:opacity 1.6s ease-in-out}
.hslide.active.init{transition:none}   /* first photo is simply there on page load */
.hslide img,.hslide video{width:100%;height:100%;object-fit:cover;display:block}

/* Arrows + dots together in one small white pill */
.hs-ctl{position:absolute;left:24px;bottom:22px;z-index:3;display:flex;align-items:center;gap:10px;padding:6px 8px;background:rgba(255,255,255,.95);border-radius:999px;box-shadow:0 8px 22px rgba(20,50,110,.18)}
.hs-nav{width:32px;height:32px;border:0;border-radius:50%;cursor:pointer;background:#eef4ff;color:#1F63D8;font-size:12px;transition:background .2s,color .2s}
.hs-nav:hover{background:#1F63D8;color:#fff}
.hs-dots{display:flex;gap:7px;padding:0 4px}
.hs-dots button{width:8px;height:8px;padding:0;border:0;border-radius:50%;cursor:pointer;background:#cdd9f2;transition:width .3s,background .3s}
.hs-dots button.on{background:#1F63D8;width:22px;border-radius:6px}

/* Text side: same background, vertically centered */
.hero-txt{display:flex;flex-direction:column;justify-content:center;align-items:flex-start;padding:56px clamp(24px,5vw,80px) 56px 8px;max-width:680px}
.hero-txt h1{font-size:clamp(28px,3vw,40px);line-height:1.15;margin:10px 0;text-wrap:balance}
.hero-txt .sub{font-size:15px;line-height:1.6;margin:0 0 10px}
.hero-form{display:flex;flex-direction:column;gap:10px;width:100%;max-width:520px;margin:14px 0 0}
.hero-form input{width:100%;padding:11px 14px;font:inherit;border:1px solid #d5dbe5;border-radius:12px;background:#fff;box-sizing:border-box}
.hero-form input:focus{outline:none;border-color:#1F63D8;box-shadow:0 0 0 3px rgba(31,99,216,.15)}
.phone-row{display:flex;gap:10px}
.phone-row input{flex:1;min-width:0}
.phone-row .code{display:flex;align-items:center;padding:0 14px;border:1px solid #d5dbe5;border-radius:12px;background:#fff;font-weight:600}

/* Both buttons in one line */
.hero-acts{display:flex;gap:12px;width:100%;margin-top:2px}
.hero-acts .btn{flex:1;display:inline-flex;align-items:center;justify-content:center;text-align:center;white-space:nowrap;margin:0;padding:13px 14px;border-radius:999px;box-sizing:border-box;cursor:pointer}
.hero-acts button.btn{border:0}

/* ================= SHARED ================= */
.hm-head{text-align:center;max-width:680px;margin:0 auto 36px}
.hm-head p{opacity:.8;line-height:1.7;margin-top:8px}
.hm-ico{width:52px;height:52px;border-radius:15px;background:#e3edff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;margin:0 auto 14px}
.ph.kundan{background:none;overflow:hidden;border-radius:16px;aspect-ratio:4/5;min-height:0}
.ph.kundan img{width:100%;height:100%;object-fit:cover;display:block}

/* ================= EXPLORE CARDS (with images) ================= */
.pcard{display:block;padding:0;overflow:hidden;border-radius:20px;transition:transform .3s,box-shadow .3s}
.pcard:hover{transform:translateY(-6px);box-shadow:0 18px 38px rgba(20,50,110,.16)}
.pcard .top{position:relative;height:auto;aspect-ratio:16/10;overflow:hidden;background:linear-gradient(135deg,#dbe8ff,#eef4ff)}
.pcard .top img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .6s ease}
.pcard:hover .top img{transform:scale(1.07)}
.pcard .top:after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(15,35,80,.3),transparent 55%);pointer-events:none}
.pcard .in{position:relative;padding:36px 22px 24px}
.pcard .in .ico{position:absolute;left:20px;top:-23px;width:46px;height:46px;border-radius:14px;background:#fff;display:flex;align-items:center;justify-content:center;font-size:1.35rem;box-shadow:0 8px 20px rgba(20,50,110,.18)}
.pcard .in h3{margin:0 0 8px}
.pcard .in p{line-height:1.65;opacity:.85;font-size:.95rem;margin:0 0 14px}
.pcard .link{font-weight:700;color:#1F63D8}
.pcard .link:after{content:" \2192";display:inline-block;transition:transform .25s}
.pcard:hover .link:after{transform:translateX(4px)}

/* ================= WHY CHOOSE ================= */
.hm-why{display:grid;grid-template-columns:repeat(4,1fr);gap:22px}
.hm-why .card{padding:30px 22px;text-align:center;transition:transform .25s,box-shadow .25s}
.hm-why .card:hover{transform:translateY(-4px);box-shadow:0 14px 30px rgba(20,50,110,.12)}
.hm-why h3{margin-bottom:6px}
.hm-why p{line-height:1.65;opacity:.85;font-size:.95rem}

/* ================= DONATION BANNER ================= */
.hm-give{display:grid;grid-template-columns:1.2fr .8fr;gap:32px;align-items:center;padding:48px;border-radius:26px;background:linear-gradient(135deg,#1F63D8,#3d7bff);color:#fff;position:relative;overflow:hidden}
.hm-give:before{content:"";position:absolute;right:-70px;top:-70px;width:260px;height:260px;border-radius:50%;background:rgba(255,255,255,.1)}
.hm-give h2{color:#fff;margin:0 0 10px}
.hm-give p{opacity:.92;line-height:1.75;max-width:520px}
.hm-give .tags{display:flex;flex-wrap:wrap;gap:10px;margin:18px 0 24px}
.hm-give .tags span{background:rgba(255,255,255,.18);padding:8px 16px;border-radius:999px;font-weight:600;font-size:.88rem}
.hm-give .go{display:inline-block;background:#fff;color:#1F63D8;padding:13px 28px;border-radius:999px;font-weight:700;text-decoration:none}
.hm-give .side{text-align:center;position:relative;font-size:5.5rem;line-height:1}
.hm-give .side small{display:block;font-size:.95rem;font-weight:600;margin-top:12px;opacity:.9}

/* ================= TESTIMONIAL SLIDER ================= */
.tm{position:relative;--per:3}
.tm-track{display:flex;gap:22px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;padding:8px 4px 22px;scrollbar-width:none;-webkit-overflow-scrolling:touch}
.tm-track::-webkit-scrollbar{display:none}
.tm-card{flex:0 0 calc((100% - (var(--per) - 1) * 22px) / var(--per));scroll-snap-align:start;background:#fff;color:#1b2a4a;border-radius:20px;padding:28px 26px;box-shadow:0 10px 28px rgba(20,50,110,.1);display:flex;flex-direction:column;position:relative;box-sizing:border-box}
.tm-card:before{content:"\201C";position:absolute;right:22px;top:6px;font-size:4.5rem;line-height:1;color:#e3edff;font-family:Georgia,serif}
.tm-stars{color:#f5a623;letter-spacing:2px;margin-bottom:12px;font-size:1.05rem}
.tm-text{line-height:1.75;font-size:.97rem;margin:0 0 20px;display:-webkit-box;-webkit-line-clamp:7;-webkit-box-orient:vertical;overflow:hidden}
.tm-who{display:flex;align-items:center;gap:12px;margin-top:auto}
.tm-av{flex:none;width:46px;height:46px;border-radius:50%;background:#e3edff;color:#1F63D8;font-weight:700;display:flex;align-items:center;justify-content:center;overflow:hidden}
.tm-av img{width:100%;height:100%;object-fit:cover;display:block}
.tm-who b{display:block;font-size:.98rem}
.tm-who span{font-size:.83rem;opacity:.7}
.tm-ctl{display:flex;align-items:center;justify-content:center;gap:16px;margin-top:6px}
.tm-btn{width:42px;height:42px;border-radius:50%;border:1.5px solid #cdd9f2;background:#fff;color:#1F63D8;cursor:pointer;font-size:14px;transition:background .2s,color .2s}
.tm-btn:hover{background:#1F63D8;color:#fff;border-color:#1F63D8}
.tm-dots{display:flex;gap:8px}
.tm-dots button{width:9px;height:9px;padding:0;border:0;border-radius:50%;cursor:pointer;background:#cdd9f2;transition:width .3s,background .3s}
.tm-dots button.on{background:#1F63D8;width:24px;border-radius:6px}

/* ================= RESPONSIVE ================= */
@media (max-width:1024px){
  .grid.g3{grid-template-columns:repeat(2,1fr)}
  .facts{grid-template-columns:repeat(2,1fr)}
  .hm-why{grid-template-columns:repeat(2,1fr)}
  .tm{--per:2}
}
@media (max-width:800px){
  .hgrid,.split,.grid.g2,.kundan-row,.hm-give{grid-template-columns:1fr!important}
  .kundan-row{gap:28px!important}

  /* Hero on mobile: text first, photo below it, fading upward into the same background */
  .hgrid{min-height:0}
  .hero-img{order:2;height:300px}
  .hero-txt{padding:32px 20px 8px;max-width:none}
  .hslider{
    -webkit-mask-image:linear-gradient(to bottom,transparent 0,#000 24%);
            mask-image:linear-gradient(to bottom,transparent 0,#000 24%)}
  .hs-ctl{left:50%;transform:translateX(-50%);bottom:16px}
  .hero h1{font-size:clamp(26px,7.5vw,34px);line-height:1.2}
  .hero-form{max-width:100%}

  .pillars{grid-template-columns:1fr 1fr}
  .ph.kundan{aspect-ratio:4/3}
  .hm-give{padding:32px 24px}
  .hm-give .side{display:none}
}
@media (max-width:700px){ .tm{--per:1} }
@media (max-width:520px){
  .grid.g3,.pillars,.facts,.hm-why{grid-template-columns:1fr}
  .phone-row .code{padding:0 12px}
  .wrap{padding-left:16px;padding-right:16px}
}
@media (max-width:420px){
  .hero-acts{flex-direction:column}
}
@media (prefers-reduced-motion:reduce){
  .hslide.active{transition:none}
  .pcard,.pcard .top img{transition:none}
  .tm-track{scroll-behavior:auto}
}

/* ================= YOUTUBE SECTION ================= */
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
.yt-more{display:flex;justify-content:center;margin-top:34px}
.yt-more .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px}

/* popup player */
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

@media (max-width:1024px){ .yt-grid{grid-template-columns:repeat(2,1fr)} }
@media (max-width:600px){
  .yt-grid{grid-template-columns:1fr;gap:18px}
  .yt-play{width:56px;height:56px;margin:-28px 0 0 -28px}
  .yt-modal{padding:12px}
  .yt-x{top:-46px}
}
@media (prefers-reduced-motion:reduce){ .yt-card,.yt-thumb img,.yt-play{transition:none} .yt-modal.open{animation:none} }
</style>

<!-- ================= HERO ================= -->
<section class="hero"><div class="hgrid">

  <div class="hero-img">
    <div class="hslider" id="heroSlider">
      <?php foreach ($heroSlides as $i => $s): ?>
        <div class="hslide<?= $i === 0 ? ' active init' : '' ?>">
          <?php if ($s['type'] === 'video'): ?>
            <video src="<?= e(pic($s['src'])) ?>" <?= !empty($s['poster']) ? 'poster="' . e(pic($s['poster'])) . '"' : '' ?> muted loop playsinline preload="auto"></video>
          <?php else: ?>
            <img src="<?= e(pic($s['src'])) ?>" alt="<?= e($s['alt'] ?? 'Kundan Yoga') ?>" loading="eager" decoding="async"<?= $i === 0 ? ' fetchpriority="high"' : '' ?>>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php if (count($heroSlides) > 1): ?>
        <div class="hs-ctl">
          <button class="hs-nav prev" type="button" aria-label="Previous slide">&#10094;</button>
          <div class="hs-dots"></div>
          <button class="hs-nav next" type="button" aria-label="Next slide">&#10095;</button>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="hero-txt">
    <span class="chip"><i></i>Online &amp; offline programs</span>
    <h1>Transform your body. Calm your mind. Elevate your life.</h1>
    <p class="sub">A practical and authentic approach to yoga, designed for modern life. Learn with traditional yogic knowledge, mindful practice and structured guidance.</p>
    <form class="hero-form" id="heroForm" method="post" action="<?= url('contact') ?>">
      <input type="text" name="name" placeholder="Enter your name" required>
      <div class="phone-row">
        <span class="code">+91</span>
        <input type="tel" name="phone" placeholder="Phone number" pattern="[0-9]{10}" maxlength="10" required>
      </div>
      <div class="hero-acts">
        <button type="submit" class="btn">Click to Join for FREE</button>
        <a class="btn ghost" href="<?= url('programs') ?>">Explore Our Programs</a>
      </div>
    </form>
  </div>

</div></section>

<!-- ================= FACTS BAND (no prices) ================= -->
<section class="band"><div class="wrap">
  <h2>Practice that fits your week</h2>
  <p>Biggest Online Platform for Yoga in India</p>
  <div class="facts">
    <div><b>5 Days</b>Every week</div>
    <div><b>10K+ People</b>Healed Through Yoga</div>
    <div><b>Online</b>Live from home</div>
    <div><b>200 Hr</b>Teacher training</div>
  </div>
</div></section>

<!-- ================= WELCOME ================= -->
<section class="sec"><div class="wrap split">
  <div>
    <span class="kicker">Welcome to Kundan Yoga</span>
    <h2>Yoga is more than physical exercise</h2>
    <p>It is a journey of awareness, discipline and balance. Kundan Yoga makes the wisdom and practices of yoga accessible, practical and relevant to today's lifestyle, for beginners, regular practitioners, professionals and aspiring teachers.</p>
    <p style="margin-top:20px"><a class="btn ghost" href="<?= url('about') ?>">About Kundan Yoga</a></p>
  </div>
  <div class="pillars">
    <div class="card"><h3>Body</h3><p>Strength, flexibility, mobility and physical awareness.</p></div>
    <div class="card"><h3>Breath</h3><p>Conscious breathing and greater awareness of the breath.</p></div>
    <div class="card"><h3>Mind</h3><p>Concentration, relaxation and mental clarity.</p></div>
    <div class="card"><h3>Lifestyle</h3><p>Bring yogic awareness and discipline into everyday life.</p></div>
  </div>
</div></section>

<!-- ================= WHY CHOOSE ================= -->
<section class="sec alt"><div class="wrap">
  <div class="hm-head">
    <span class="kicker">Why Kundan Yoga</span>
    <h2>Yoga that is authentic and easy to follow</h2>
    <p>Everything we teach is built on traditional knowledge and shaped for the way people live today.</p>
  </div>
  <div class="hm-why">
    <div class="card"><div class="hm-ico">🕉️</div><h3>Authentic Tradition</h3><p>Rooted in traditional yogic knowledge, taught with correct understanding.</p></div>
    <div class="card"><div class="hm-ico">📚</div><h3>Structured Learning</h3><p>Step-by-step programs designed for every stage of practice.</p></div>
    <div class="card"><div class="hm-ico">🌿</div><h3>Practical for Modern Life</h3><p>Simple, sustainable practices that fit into a busy routine.</p></div>
    <div class="card"><div class="hm-ico">💻</div><h3>Guided Online</h3><p>Live morning and evening sessions you can join from home.</p></div>
  </div>
</div></section>

<!-- ================= EXPLORE (with images) ================= -->
<section class="sec"><div class="wrap">
  <div class="center lead"><span class="kicker">Explore Kundan Yoga</span><h2>Choose where to begin</h2></div>
  <div class="grid g3">
    <?php foreach ($explore as $c): ?>
      <a class="card pcard" href="<?= url($c[2]) ?>">
        <div class="top"><img src="<?= e(pic($c[3])) ?>" alt="<?= e(strip_tags($c[0])) ?>" loading="lazy" onerror="this.remove()"></div>
        <div class="in">
          <span class="ico"><?= $c[4] ?></span>
          <h3><?= $c[0] ?></h3>
          <p><?= $c[1] ?></p>
          <span class="link">Learn more</span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</div></section>

<!-- ================= FOUNDER ================= -->
<section class="sec alt"><div class="wrap grid g2 kundan-row" style="align-items:center;gap:56px">
  <div class="ph kundan"><img src="<?= e(pic($founderImg)) ?>" alt="Yogacharya Kundan" loading="lazy"></div>
  <div>
    <span class="kicker">Founder &amp; Yoga Educator</span>
    <h2>Meet Yogacharya Kundan</h2>
    <p>Dedicated to teaching and sharing yoga through classes, workshops, educational programs, wellness initiatives and retreats. His approach emphasizes consistent practice, correct understanding and practical application of yoga in everyday life.</p>
    <div class="card" style="background:var(--bg);border:0;margin:22px 0"><h3>Our teaching philosophy</h3><p>A responsible teacher develops <b style="color:var(--ink)">knowledge, practice, awareness, communication and responsibility.</b></p></div>
    <a class="btn" href="<?= url('about') ?>">Read more about Kundan</a>
  </div>
</div></section>

<!-- ================= WHO CAN JOIN ================= -->
<section class="sec"><div class="wrap split">
  <div><span class="kicker">Who can join?</span><h2>Programs for every stage of practice</h2><p>Specific eligibility requirements depend on the individual program.</p></div>
  <ul class="checks"><?php foreach (['Yoga practitioners','Beginners interested in systematic study','Aspiring yoga teachers','Fitness and wellness professionals','Teachers and educators','Professionals seeking deeper study of yoga'] as $w): ?><li><?= $w ?></li><?php endforeach; ?></ul>
</div></section>

<!-- ================= DONATION BANNER ================= -->
<section class="sec alt"><div class="wrap">
  <div class="hm-give">
    <div>
      <h2>Be a part of good work</h2>
      <p>Your contribution helps us plant trees, feed children in need and support other good work in the community. Every amount makes a difference.</p>
      <div class="tags"><span>🌳 Plantation</span><span>🍲 Food for children</span><span>📚 Education support</span></div>
      <a class="go" href="<?= url('donate') ?>">Donate Now</a>
    </div>
    <div class="side">🙏<small>Give with a simple UPI scan</small></div>
  </div>
</div></section>

<!-- ================= TESTIMONIALS SLIDER ================= -->
<?php if ($testimonials): ?>
<section class="sec"><div class="wrap">
  <div class="hm-head"><span class="kicker">Testimonials</span><h2>What our students say</h2></div>
  <div class="tm" id="tm">
    <div class="tm-track">
      <?php foreach ($testimonials as $t):
        $name = pick($t, ['name', 'client_name', 'author', 'title']);
        $text = pick($t, ['message', 'content', 'testimonial', 'review', 'text', 'comment']);
        $role = pick($t, ['designation', 'role', 'location', 'city', 'subtitle']);
        $img  = pick($t, ['image', 'photo', 'avatar', 'picture']);
        $rate = max(0, min(5, (int)pick($t, ['rating', 'stars'])));
        if ($text === '') continue; ?>
        <article class="tm-card">
          <?php if ($rate): ?><div class="tm-stars" aria-label="<?= $rate ?> out of 5"><?= str_repeat('★', $rate) . str_repeat('☆', 5 - $rate) ?></div><?php endif; ?>
          <p class="tm-text"><?= e($text) ?></p>
          <div class="tm-who">
            <div class="tm-av"><?php if ($img): ?><img src="<?= e(img_url($img, 'testimonials')) ?>" alt="<?= e($name) ?>" loading="lazy"><?php else: ?><?= e(mb_strtoupper(mb_substr($name ?: 'K', 0, 1))) ?><?php endif; ?></div>
            <div><b><?= e($name ?: 'Kundan Yoga Student') ?></b><?php if ($role): ?><span><?= e($role) ?></span><?php endif; ?></div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="tm-ctl">
      <button class="tm-btn prev" type="button" aria-label="Previous">&#10094;</button>
      <div class="tm-dots"></div>
      <button class="tm-btn next" type="button" aria-label="Next">&#10095;</button>
    </div>
  </div>
</div></section>
<?php endif; ?>

<!-- ================= BLOG ================= -->
<section class="sec alt"><div class="wrap">
  <div class="center lead"><span class="kicker">From our blog</span><h2>Read, learn and practice</h2></div>
  <?php if (!$blogs): ?>
    <div class="empty">Articles are coming soon.</div>
  <?php else: ?>
    <div class="grid g3">
      <?php foreach ($blogs as $x): ?>
        <a class="post" href="<?= url('blog/' . $x['slug']) ?>">
          <?php if ($x['image']): ?><img src="<?= e(img_url($x['image'])) ?>" alt="<?= e($x['title']) ?>" loading="lazy"><?php else: ?><div class="thumb"></div><?php endif; ?>
          <h3><?= e($x['title']) ?></h3>
          <p><?= e($x['excerpt']) ?></p>
          <span class="link">Read article</span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div></section>


<?php
/* ============================================================
   YouTube videos section  (shown after the blog section)
   Videos come from the admin panel -> YouTube Videos page.
   Tap a video = it plays in a popup on the page.
   The homepage shows only the latest 3 videos and one button
   that sends visitors to the full YouTube videos page.
   ============================================================ */

/* How many latest videos to show on the homepage */
$ytLimit = 3;

/* Page that lists ALL videos. Change this slug to match your page (e.g. 'videos'). */
$ytAllPage = 'youtube-videos';

$ytVideos = [];
try { $ytVideos = rows("SELECT youtube_id, youtube_url FROM youtube_videos ORDER BY id DESC LIMIT " . (int)$ytLimit); }
catch (Throwable $t) { $ytVideos = []; }

if ($ytVideos):
?>

<section class="sec" id="ytSection"><div class="wrap">
  <div class="hm-head">
    <span class="kicker">Watch &amp; Practice</span>
    <h2>Practice with Kundan Yoga on YouTube</h2>
    <p>Watch our yoga sessions and practice videos anytime, from anywhere. Tap a video to play it right here.</p>
  </div>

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

  <div class="yt-more">
    <a class="btn" href="<?= url('youtube-page') ?>">See more YouTube videos</a>
  </div>
</div></section>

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

<?php book_form(); faq_block(); ?>





<script>
/* ---------- Hero: seamless crossfade, auto-changes every 5 seconds ---------- */
(function () {
  var box = document.getElementById('heroSlider');
  if (!box) return;
  var slides = box.querySelectorAll('.hslide');
  if (slides.length < 2) return;
  var dotsBox = box.querySelector('.hs-dots');
  var cur = 0, timer = null, busy = false, DELAY = 5000, FADE = 1600;

  slides.forEach(function (_, i) {
    var b = document.createElement('button');
    b.type = 'button'; b.setAttribute('aria-label', 'Go to slide ' + (i + 1));
    b.addEventListener('click', function () { go(i, true); });
    dotsBox.appendChild(b);
  });
  var dots = dotsBox.querySelectorAll('button');

  function go(n, manual) {
    n = (n + slides.length) % slides.length;
    if (n === cur || busy) return;
    busy = true;

    var old = slides[cur], nx = slides[n], oldVideo = old.querySelector('video'), nv = nx.querySelector('video');

    slides.forEach(function (s) { s.classList.remove('under'); });
    old.classList.remove('active', 'init');
    old.classList.add('under');            /* old photo stays fully visible underneath */

    void nx.offsetWidth;
    nx.classList.remove('init');
    nx.classList.add('active');            /* new photo fades in on top, nothing else moves */
    cur = n;

    dots.forEach(function (d, i) { d.classList.toggle('on', i === cur); });
    if (nv) { nv.currentTime = 0; nv.play().catch(function () {}); }

    setTimeout(function () {
      old.classList.remove('under');       /* now fully covered, so removing it is invisible */
      if (oldVideo) oldVideo.pause();
      busy = false;
    }, FADE + 80);

    if (manual) restart();
  }
  function restart() { clearInterval(timer); timer = setInterval(function () { go(cur + 1); }, DELAY); }

  box.querySelector('.hs-nav.prev').addEventListener('click', function () { go(cur - 1, true); });
  box.querySelector('.hs-nav.next').addEventListener('click', function () { go(cur + 1, true); });

  var x0 = null;
  box.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
  box.addEventListener('touchend', function (e) {
    if (x0 === null) return;
    var dx = e.changedTouches[0].clientX - x0; x0 = null;
    if (Math.abs(dx) > 40) go(cur + (dx < 0 ? 1 : -1), true);
  });

  var first = slides[0].querySelector('video'); if (first) first.play().catch(function () {});
  dots[0].classList.add('on');

  /* start the timer only after every photo is loaded, so no blank frame ever shows */
  var imgs = box.querySelectorAll('img'), pending = imgs.length;
  function ready() { if (--pending <= 0) restart(); }
  if (!pending) restart();
  imgs.forEach(function (im) {
    if (im.complete) ready();
    else { im.addEventListener('load', ready); im.addEventListener('error', ready); }
  });
})();

/* ---------- Testimonial slider ---------- */
(function () {
  var root = document.getElementById('tm');
  if (!root) return;
  var track = root.querySelector('.tm-track'), cards = track.children, dotsBox = root.querySelector('.tm-dots');
  var timer = null, step = 0, pages = 1, idx = 0;

  function measure() {
    var gap = 22;
    step = cards[0].offsetWidth + gap;
    var per = Math.max(1, Math.round(track.clientWidth / step));
    pages = Math.max(1, cards.length - per + 1);
    dotsBox.innerHTML = '';
    for (var i = 0; i < pages; i++) {
      (function (i) {
        var b = document.createElement('button');
        b.type = 'button'; b.setAttribute('aria-label', 'Go to testimonial ' + (i + 1));
        b.addEventListener('click', function () { to(i, true); });
        dotsBox.appendChild(b);
      })(i);
    }
    mark();
    root.querySelector('.tm-ctl').style.display = pages <= 1 ? 'none' : 'flex';
  }
  function mark() {
    Array.prototype.forEach.call(dotsBox.children, function (d, i) { d.classList.toggle('on', i === idx); });
  }
  function to(i, manual) {
    idx = Math.max(0, Math.min(pages - 1, i));
    track.scrollTo({ left: idx * step, behavior: 'smooth' });
    mark();
    if (manual) restart();
  }
  function restart() {
    clearInterval(timer);
    if (pages > 1) timer = setInterval(function () { to(idx >= pages - 1 ? 0 : idx + 1); }, 5000);
  }

  root.querySelector('.tm-btn.prev').addEventListener('click', function () { to(idx <= 0 ? pages - 1 : idx - 1, true); });
  root.querySelector('.tm-btn.next').addEventListener('click', function () { to(idx >= pages - 1 ? 0 : idx + 1, true); });

  var raf = null;
  track.addEventListener('scroll', function () {
    if (raf) return;
    raf = requestAnimationFrame(function () { raf = null; var i = Math.round(track.scrollLeft / step); if (i !== idx) { idx = Math.min(pages - 1, i); mark(); } });
  }, { passive: true });

  root.addEventListener('mouseenter', function () { clearInterval(timer); });
  root.addEventListener('mouseleave', restart);
  root.addEventListener('touchstart', function () { clearInterval(timer); }, { passive: true });
  window.addEventListener('resize', function () { measure(); to(idx); });

  measure(); restart();
})();
</script>
<?php require 'includes/footer.php'; ?>