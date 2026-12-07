<?php
$pageTitle = 'Yoga Teacher Training';
$pageDesc  = 'Learn yoga. Understand yoga. Teach yoga. Structured online teacher training with Kundan Yoga.';
require 'includes/header.php';
require 'includes/blocks.php';
?>
<style>
/* Same ab- styles as the About and Programs pages, plus tt- styles for this page. Move to your main CSS to share. */
.ab-hero{display:grid;grid-template-columns:1.1fr .9fr;gap:40px;align-items:center}
.ab-hero p{font-size:1.05rem;line-height:1.8;opacity:.92;margin-top:14px}
.ab-eyebrow{display:inline-block;font-size:.8rem;letter-spacing:.12em;text-transform:uppercase;font-weight:600;opacity:.85;margin-bottom:10px}
.ab-img{position:relative;border-radius:20px;overflow:hidden;background:linear-gradient(135deg,#dbe8ff,#eef4ff);box-shadow:0 18px 40px rgba(20,50,110,.18)}
.ab-img img{display:block;width:100%;height:100%;object-fit:cover}
.ab-img.wide{aspect-ratio:16/10}
.ab-img.tall{aspect-ratio:4/5}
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

/* Teacher Training */
.tt-motto{display:flex;flex-wrap:wrap;gap:10px;margin-top:22px}
.tt-motto span{padding:9px 20px;border-radius:999px;background:#fff;color:#1e5bd8;font-weight:700;font-size:.9rem;box-shadow:0 4px 12px rgba(0,0,0,.08)}
.tt-three{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.tt-three .card{padding:30px 26px;text-align:center;border-top:4px solid #1e5bd8;transition:transform .25s,box-shadow .25s}
.tt-three .card:hover{transform:translateY(-4px);box-shadow:0 14px 30px rgba(20,50,110,.12)}
.tt-three .ab-ico{margin:0 auto 14px}
.tt-three h3{margin-bottom:8px}
.tt-three p{line-height:1.65;opacity:.85;font-size:.95rem}

/* Cards from program_cards(): restyled + any price hidden */
.tt-cards{margin-top:10px}
.tt-cards .card{border-radius:18px;overflow:hidden;transition:transform .25s,box-shadow .25s}
.tt-cards .card:hover{transform:translateY(-4px);box-shadow:0 14px 30px rgba(20,50,110,.12)}
.tt-cards img{width:100%;aspect-ratio:16/10;object-fit:cover;display:block}
.tt-cards p{line-height:1.65}
.tt-cards .price,.tt-cards [class*="price"],.tt-cards [class*="fee"],.tt-cards [class*="rate"]{display:none!important}

/* Areas of study */
.tt-areas{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.tt-areas .it{background:#fff;color:#1b2a4a;border-radius:16px;padding:20px 18px;display:flex;align-items:center;gap:12px;font-weight:600;box-shadow:0 8px 22px rgba(20,50,110,.08);transition:transform .2s}
.tt-areas .it:hover{transform:translateY(-3px)}
.tt-areas .no{flex:none;width:34px;height:34px;border-radius:10px;background:#e3edff;color:#1e5bd8;display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:700}
.tt-note{text-align:center;opacity:.75;margin-top:22px;font-size:.95rem}

/* Journey */
.tt-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.tt-steps .card{padding:26px 20px;text-align:center}
.tt-steps .n{width:38px;height:38px;border-radius:50%;background:#1e5bd8;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:700;margin-bottom:12px}
.tt-steps h3{font-size:1.05rem;margin-bottom:6px}
.tt-steps p{font-size:.9rem;line-height:1.6;opacity:.8}

@media(max-width:900px){
  .ab-hero,.ab-split,.tt-three{grid-template-columns:1fr}
  .ab-split.rev .ab-img{order:0}
  .tt-areas,.tt-steps{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:480px){.tt-areas,.tt-steps{grid-template-columns:1fr}}
</style>

<!-- HERO -->
<section class="page-h"><div class="wrap ab-hero">
  <div>
    <span class="ab-eyebrow">Teacher Training</span>
    <h1>Yoga Teacher Training</h1>
    <p>Structured online teacher training that builds your own practice, deepens your understanding and prepares you to teach yoga responsibly.</p>
    <div class="tt-motto"><span>Learn Yoga</span><span>Understand Yoga</span><span>Teach Yoga</span></div>
  </div>
  <div class="ab-img wide"><img src="assets/img/teacher.jpeg" alt="Yoga teacher training with Kundan Yoga" loading="eager"></div>
</div></section>

<!-- INTRO -->
<section class="sec"><div class="wrap ab-split">
  <div class="ab-img tall"><img src="assets/img/yoga_retreat.jpeg" alt="Developing a personal yoga practice" loading="lazy"></div>
  <div>
    <span class="ab-eyebrow">Where Teaching Begins</span>
    <h2>Teaching yoga begins with your own practice</h2>
    <p>Our programs provide structured learning in yogic practices, teaching methodology and the foundational knowledge required for responsible yoga instruction.</p>
    <ul class="ab-ticks">
      <li>Develop your own practice and understanding first</li>
      <li>Learn teaching methodology step by step</li>
      <li>Build the foundation for responsible instruction</li>
      <li>Study online, with structured guidance</li>
    </ul>
  </div>
</div></section>

<!-- LEARN / UNDERSTAND / TEACH -->
<section class="sec alt"><div class="wrap">
  <div class="ab-head">
    <span class="ab-eyebrow">Our Approach</span>
    <h2>Three stages of becoming a yoga teacher</h2>
  </div>
  <div class="tt-three">
    <div class="card"><div class="ab-ico">🧘</div><h3>Learn Yoga</h3><p>Build a steady personal practice through asana, pranayama and meditation.</p></div>
    <div class="card"><div class="ab-ico">📖</div><h3>Understand Yoga</h3><p>Study the philosophy, anatomy and principles that give each practice its purpose.</p></div>
    <div class="card"><div class="ab-ico">🎓</div><h3>Teach Yoga</h3><p>Learn how to guide others clearly and safely, and practice teaching with feedback.</p></div>
  </div>
</div></section>

<!-- CERTIFICATE PROGRAMS -->
<section class="sec"><div class="wrap">
  <div class="ab-head">
    <span class="ab-eyebrow">Certificate Programs</span>
    <h2>Programs designed to build a strong foundation</h2>
    <p>Designed for students who want to develop foundational knowledge and practice.</p>
  </div>
  <div class="tt-cards"><?php program_cards('teacher_training'); ?></div>
</div></section>

<!-- AREAS OF STUDY -->
<section class="sec alt"><div class="wrap">
  <div class="ab-head">
    <span class="ab-eyebrow">Curriculum</span>
    <h2>Areas of study may include</h2>
  </div>
  <div class="tt-areas">
    <?php foreach (['Introduction to yoga','Basic asanas','Pranayama','Meditation','Yoga philosophy','Anatomy and physiology','Teaching fundamentals','Practice teaching'] as $i => $a): ?>
      <div class="it"><span class="no"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><?= e($a) ?></div>
    <?php endforeach; ?>
  </div>
</div></section>

<!-- JOURNEY -->
<section class="sec"><div class="wrap">
  <div class="ab-head"><span class="ab-eyebrow">Getting Started</span><h2>Your journey with us</h2></div>
  <div class="tt-steps">
    <div class="card"><div class="n">1</div><h3>Enquire</h3><p>Share your background and what you hope to achieve.</p></div>
    <div class="card"><div class="n">2</div><h3>Choose a program</h3><p>We help you select the certificate program that fits you.</p></div>
    <div class="card"><div class="n">3</div><h3>Learn online</h3><p>Follow structured sessions in practice, theory and methodology.</p></div>
    <div class="card"><div class="n">4</div><h3>Practice teaching</h3><p>Apply what you have learned and grow in confidence.</p></div>
  </div>
</div></section>

<!-- CTA -->
<section class="sec alt"><div class="wrap">
  <div class="ab-cta">
    <h2>Ready to begin your teaching journey?</h2>
    <p>Send us an enquiry and we will guide you to the right program.</p>
    <a href="#book">Enquire Now</a>
  </div>
</div></section>

<?php book_form(); require 'includes/footer.php'; ?>