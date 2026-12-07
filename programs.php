<?php
$pageTitle = 'Programs';
$pageDesc  = 'Yoga classes, wellness programs, workshops and advanced sessions with Kundan Yoga.';
require 'includes/header.php';
require 'includes/blocks.php';
$slots = rows("SELECT session,time_range FROM class_slots ORDER BY sort_order");
$by = ['morning' => [], 'evening' => []];
foreach ($slots as $s) $by[$s['session']][] = $s['time_range'];
?>
<style>
/* Same ab- styles as the About page, plus pg- styles for this page. Move to your main CSS to share. */
.ab-hero{display:grid;grid-template-columns:1.1fr .9fr;gap:40px;align-items:center}
.ab-hero p{font-size:1.05rem;line-height:1.8;opacity:.92;margin-top:14px}
.ab-eyebrow{display:inline-block;font-size:.8rem;letter-spacing:.12em;text-transform:uppercase;font-weight:600;opacity:.85;margin-bottom:10px}
.ab-img{position:relative;border-radius:20px;overflow:hidden;background:linear-gradient(135deg,#dbe8ff,#eef4ff);box-shadow:0 18px 40px rgba(20,50,110,.18)}
.ab-img img{display:block;width:100%;height:100%;object-fit:cover}
.ab-img.wide{aspect-ratio:16/10}
.ab-img.tall{aspect-ratio:4/5}
.ab-badge{position:absolute;left:16px;bottom:16px;background:#fff;color:#1b2a4a;padding:10px 16px;border-radius:12px;font-size:.85rem;font-weight:600;box-shadow:0 6px 18px rgba(0,0,0,.15)}
.ab-head{text-align:center;max-width:680px;margin:0 auto 36px}
.ab-head p{opacity:.8;line-height:1.7;margin-top:8px}
.ab-split{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center}
.ab-split.rev .ab-img{order:2}
.ab-split h2{margin-bottom:12px}
.ab-split p{line-height:1.8;margin-bottom:12px}
.ab-ticks{list-style:none;padding:0;margin:14px 0 0}
.ab-ticks li{position:relative;padding:8px 0 8px 30px;line-height:1.6}
.ab-ticks li:before{content:"✓";position:absolute;left:0;top:8px;width:20px;height:20px;border-radius:50%;background:#e3edff;color:#1e5bd8;font-size:.75rem;display:flex;align-items:center;justify-content:center;font-weight:700}
.ab-ico{width:48px;height:48px;border-radius:14px;background:#e3edff;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:14px}
.ab-cta{text-align:center;padding:48px 24px;border-radius:24px;background:linear-gradient(135deg,#1e5bd8,#3d7bff);color:#fff}
.ab-cta h2{color:#fff;margin-bottom:10px}
.ab-cta p{opacity:.92;max-width:560px;margin:0 auto 22px;line-height:1.7}
.ab-cta a{display:inline-block;background:#fff;color:#1e5bd8;padding:13px 28px;border-radius:999px;font-weight:700;text-decoration:none}

/* Programs */
.pg-chips{display:flex;flex-wrap:wrap;gap:10px;margin-top:22px}
.pg-chips a{padding:9px 20px;border-radius:999px;background:#fff;color:#1e5bd8;font-weight:600;font-size:.9rem;text-decoration:none;box-shadow:0 4px 12px rgba(0,0,0,.08);transition:transform .2s}
.pg-chips a:hover{transform:translateY(-2px)}
.pg-strip{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:-34px;position:relative;z-index:2}
.pg-strip .item{background:#fff;color:#1b2a4a;border-radius:16px;padding:20px 22px;display:flex;gap:14px;align-items:center;box-shadow:0 12px 30px rgba(20,50,110,.12)}
.pg-strip .item .ab-ico{margin:0;flex:none}
.pg-strip b{display:block;font-size:1rem}
.pg-strip span{font-size:.85rem;opacity:.7}

/* Cards coming from program_cards(): restyled + any price hidden */
.pg-cards{margin-top:34px}
.pg-cards .card{border-radius:18px;overflow:hidden;transition:transform .25s,box-shadow .25s}
.pg-cards .card:hover{transform:translateY(-4px);box-shadow:0 14px 30px rgba(20,50,110,.12)}
.pg-cards img{width:100%;aspect-ratio:16/10;object-fit:cover;display:block}
.pg-cards p{line-height:1.65}
.pg-cards .price,.pg-cards [class*="price"],.pg-cards [class*="fee"],.pg-cards [class*="rate"]{display:none!important}

/* Timetable */
.pg-time{display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:8px}
.pg-time .card{padding:30px;border-top:4px solid #1e5bd8}
.pg-time h3{display:flex;align-items:center;gap:10px;margin-bottom:16px}
.pg-time .slots{display:flex;flex-wrap:wrap;gap:10px}
.pg-time .slots div{background:#e3edff;color:#17407f;padding:10px 18px;border-radius:999px;font-weight:600;font-size:.92rem}
.pg-empty{opacity:.65;font-size:.95rem}
.pg-formats{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:28px}
.pg-formats .card{padding:28px 24px;text-align:center;transition:transform .25s,box-shadow .25s}
.pg-formats .card:hover{transform:translateY(-4px);box-shadow:0 14px 30px rgba(20,50,110,.12)}
.pg-formats .ab-ico{margin:0 auto 14px}
.pg-formats h3{margin-bottom:6px}
.pg-formats p{line-height:1.65;opacity:.85;font-size:.95rem}
.pg-steps{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.pg-steps .card{padding:26px 22px;text-align:center}
.pg-steps .n{width:38px;height:38px;border-radius:50%;background:#1e5bd8;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:700;margin-bottom:12px}
.pg-steps p{font-size:.92rem;line-height:1.6;opacity:.8;margin-top:6px}
@media(max-width:900px){
  .ab-hero,.ab-split,.pg-time,.pg-formats,.pg-steps,.pg-strip{grid-template-columns:1fr}
  .ab-split.rev .ab-img{order:0}
  .pg-strip{margin-top:-20px}
}
</style>

<!-- HERO -->
<section class="page-h"><div class="wrap ab-hero">
  <div>
    <span class="ab-eyebrow">Our Programs</span>
    <h1>Structured Yoga for Every Stage of Practice</h1>
    <p>Whether you are taking your first class or deepening an established practice, there is a program designed to meet you where you are.</p>
    <div class="pg-chips">
      <a href="#wellness">Yoga Wellness</a>
      <a href="#classes">Yoga Classes</a>
      <a href="#workshops">Workshops &amp; Advanced</a>
    </div>
  </div>
  <div class="ab-img wide"><img src="assets/img/IMG_2590.JPG" alt="Yoga programs at Kundan Yoga" loading="eager"></div>
</div></section>

<!-- HIGHLIGHT STRIP -->
<section><div class="wrap"><div class="pg-strip">
  <div class="item"><div class="ab-ico">💻</div><div><b>100% Online</b><span>Practice from home</span></div></div>
  <div class="item"><div class="ab-ico">📅</div><div><b>5 Days a Week</b><span>Saturday &amp; Sunday off</span></div></div>
  <div class="item"><div class="ab-ico">🧘</div><div><b>All Levels</b><span>Beginners to practitioners</span></div></div>
</div></div></section>

<!-- WELLNESS -->
<section class="sec" id="wellness"><div class="wrap">
  <div class="ab-split">
    <div>
      <span class="ab-eyebrow">Yoga Wellness</span>
      <h2>Relax, reset and live mindfully</h2>
      <p>Yoga-based programs supporting relaxation, mindful living and overall wellbeing, designed to fit into the rhythm of everyday life.</p>
      <ul class="ab-ticks">
        <li>Calm the mind and release everyday stress</li>
        <li>Build awareness of breath and body</li>
        <li>Create a sustainable, healthy routine</li>
      </ul>
    </div>
    <div class="ab-img wide"><img src="assets/img/IMG-20250601-WA0021.jpg" alt="Yoga wellness program" loading="lazy"></div>
  </div>
  <div class="pg-cards"><?php program_cards('wellness'); ?></div>
</div></section>

<!-- CLASSES -->
<section class="sec alt" id="classes"><div class="wrap">
  <div class="ab-head">
    <span class="ab-eyebrow">Yoga Classes</span>
    <h2>Learn from home, at a time that suits you</h2>
    <p>Structured online sessions for beginners and practitioners, guided step by step with a focus on correct technique and steady progress.</p>
  </div>

  <div class="pg-time">
    <div class="card">
      <h3>🌅 Morning Session</h3>
      <div class="slots">
        <?php foreach ($by['morning'] as $t): ?><div><?= e($t) ?></div><?php endforeach; ?>
        <?php if (!$by['morning']): ?><p class="pg-empty">Timings will be announced soon.</p><?php endif; ?>
      </div>
    </div>
    <div class="card">
      <h3>🌇 Evening Session</h3>
      <div class="slots">
        <?php foreach ($by['evening'] as $t): ?><div><?= e($t) ?></div><?php endforeach; ?>
        <?php if (!$by['evening']): ?><p class="pg-empty">Timings will be announced soon.</p><?php endif; ?>
      </div>
    </div>
  </div>

  <div class="pg-formats">
    <div class="card"><div class="ab-ico">🧘</div><h3>Drop-in Class</h3><p>Try a single session with no commitment and see how it feels.</p></div>
    <div class="card"><div class="ab-ico">👥</div><h3>Group Sessions</h3><p>Practice regularly with a supportive group and build a consistent routine.</p></div>
    <div class="card"><div class="ab-ico">🎯</div><h3>Personalized One-on-One</h3><p>Individual guidance shaped around your goals, pace and needs.</p></div>
  </div>
</div></section>

<!-- WORKSHOPS -->
<section class="sec" id="workshops"><div class="wrap">
  <div class="ab-split rev">
    <div class="ab-img wide"><img src="assets/img/IMG_20260319_092414723.jpg" alt="Yoga workshop" loading="lazy"></div>
    <div>
      <span class="ab-eyebrow">Workshops &amp; Advanced Sessions</span>
      <h2>Go deeper into your practice</h2>
      <p>Focused sessions for those who want to refine technique, expand their understanding and learn more of the traditional knowledge behind yoga.</p>
    </div>
  </div>
  <div class="pg-cards"><?php program_cards('workshops'); ?></div>
</div></section>

<!-- HOW TO JOIN -->
<section class="sec alt"><div class="wrap">
  <div class="ab-head"><span class="ab-eyebrow">Getting Started</span><h2>Joining is simple</h2></div>
  <div class="pg-steps">
    <div class="card"><div class="n">1</div><h3>Send an enquiry</h3><p>Tell us a little about yourself and what you are looking for.</p></div>
    <div class="card"><div class="n">2</div><h3>Choose your format</h3><p>We help you pick the session timing and class type that fits.</p></div>
    <div class="card"><div class="n">3</div><h3>Start practicing</h3><p>Join your first online session and begin your journey.</p></div>
  </div>
</div></section>

<!-- CTA -->
<section class="sec"><div class="wrap">
  <div class="ab-cta">
    <h2>Ready to begin?</h2>
    <p>Book a session or send us your questions and we will guide you to the right program.</p>
    <a href="#book">Book a Session</a>
  </div>
</div></section>

<?php book_form(); require 'includes/footer.php'; ?>