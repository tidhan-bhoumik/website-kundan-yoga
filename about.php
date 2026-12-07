<?php
$pageTitle = 'About Kundan Yoga';
$pageDesc  = 'A journey of yoga, learning and transformation. Our vision, mission and teaching philosophy.';
require 'includes/header.php';
require 'includes/blocks.php';
?>
<style>
/* About page only. If your theme has CSS variables, replace these with them. */
.ab-hero{display:grid;grid-template-columns:1.1fr .9fr;gap:40px;align-items:center}
.ab-hero p{font-size:1.05rem;line-height:1.8;opacity:.92;margin-top:14px}
.ab-eyebrow{display:inline-block;font-size:.8rem;letter-spacing:.12em;text-transform:uppercase;font-weight:600;opacity:.85;margin-bottom:10px}
.ab-img{position:relative;border-radius:20px;overflow:hidden;background:linear-gradient(135deg,#dbe8ff,#eef4ff);box-shadow:0 18px 40px rgba(20,50,110,.18)}
.ab-img img{display:block;width:100%;height:100%;object-fit:cover}
.ab-img.tall{aspect-ratio:4/5}
.ab-img.wide{aspect-ratio:16/10}
.ab-badge{position:absolute;left:16px;bottom:16px;background:#fff;color:#1b2a4a;padding:10px 16px;border-radius:12px;font-size:.85rem;font-weight:600;box-shadow:0 6px 18px rgba(0,0,0,.15)}
.ab-split{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center}
.ab-split.rev .ab-img{order:2}
.ab-split h2{margin-bottom:12px}
.ab-split p{line-height:1.8;margin-bottom:12px}
.ab-ticks{list-style:none;padding:0;margin:14px 0 0}
.ab-ticks li{position:relative;padding:8px 0 8px 30px;line-height:1.6}
.ab-ticks li:before{content:"✓";position:absolute;left:0;top:8px;width:20px;height:20px;border-radius:50%;background:#e3edff;color:#1e5bd8;font-size:.75rem;display:flex;align-items:center;justify-content:center;font-weight:700}
.ab-head{text-align:center;max-width:680px;margin:0 auto 36px}
.ab-head p{opacity:.8;line-height:1.7;margin-top:8px}
.ab-vm{display:grid;grid-template-columns:1fr 1fr;gap:24px}
.ab-vm .card{padding:32px;border-top:4px solid #1e5bd8;transition:transform .25s,box-shadow .25s}
.ab-vm .card:hover{transform:translateY(-4px);box-shadow:0 14px 30px rgba(20,50,110,.12)}
.ab-ico{width:48px;height:48px;border-radius:14px;background:#e3edff;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:14px}
.ab-pillars{display:grid;grid-template-columns:repeat(5,1fr);gap:16px}
.ab-pillars .card{text-align:center;padding:26px 16px}
.ab-pillars .n{width:38px;height:38px;border-radius:50%;background:#1e5bd8;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:700;margin-bottom:12px}
.ab-pillars h3{font-size:1.05rem;margin-bottom:6px}
.ab-pillars p{font-size:.9rem;line-height:1.6;opacity:.8}
.ab-offer{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.ab-offer .card{padding:0;overflow:hidden}
.ab-offer .ab-img{border-radius:0;box-shadow:none;aspect-ratio:16/10}
.ab-offer .body{padding:20px 22px 24px}
.ab-offer h3{margin-bottom:6px}
.ab-offer p{line-height:1.65;opacity:.85;font-size:.95rem}
.ab-quote{text-align:center;max-width:820px;margin:0 auto}
.ab-quote blockquote{font-size:1.45rem;line-height:1.6;font-weight:500;margin:0 0 14px}
.ab-cta{text-align:center;padding:48px 24px;border-radius:24px;background:linear-gradient(135deg,#1e5bd8,#3d7bff);color:#fff}
.ab-cta h2{color:#fff;margin-bottom:10px}
.ab-cta p{opacity:.92;max-width:560px;margin:0 auto 22px;line-height:1.7}
.ab-cta a{display:inline-block;background:#fff;color:#1e5bd8;padding:13px 28px;border-radius:999px;font-weight:700;text-decoration:none}
@media(max-width:900px){
  .ab-hero,.ab-split,.ab-vm{grid-template-columns:1fr}
  .ab-split.rev .ab-img{order:0}
  .ab-pillars{grid-template-columns:repeat(2,1fr)}
  .ab-offer{grid-template-columns:1fr}
  .ab-quote blockquote{font-size:1.2rem}
}
@media(max-width:480px){.ab-pillars{grid-template-columns:1fr}}
</style>

<!-- HERO -->
<section class="page-h"><div class="wrap ab-hero">
  <div>
    <span class="ab-eyebrow">About Kundan Yoga</span>
    <h1>A Journey of Yoga, Learning and Transformation</h1>
    <p>Kundan Yoga is a yoga and wellness initiative dedicated to sharing the traditional wisdom of yoga in a practical and accessible way, for every age and every level.</p>
  </div>
  <div class="ab-img wide">
    <img src="assets/img/crop.jpeg" alt="Yoga practice session with Kundan Yoga" loading="eager">
  </div>
</div></section>

<!-- INTRO -->
<section class="sec"><div class="wrap ab-split">
  <div class="ab-img tall">
    <img src="assets/img/pose.jpg" alt="Mindful yoga practice" loading="lazy">
  </div>
  <div>
    <span class="ab-eyebrow">Who We Are</span>
    <h2>Yoga is more than physical postures</h2>
    <p>We believe yoga is a holistic discipline that influences the way we move, breathe, think, act and live. Our goal is to create meaningful learning and practice experiences that help people develop greater awareness, balance and wellbeing.</p>
    <ul class="ab-ticks">
      <li>Traditional knowledge, explained in a practical way</li>
      <li>Structured learning for beginners and experienced practitioners</li>
      <li>Focus on correct understanding and consistent practice</li>
      <li>Yoga that fits into everyday modern life</li>
    </ul>
  </div>
</div></section>

<!-- VISION / MISSION -->
<section class="sec alt"><div class="wrap">
  <div class="ab-head"><span class="ab-eyebrow">Our Purpose</span><h2>Where we are heading, and how we get there</h2></div>
  <div class="ab-vm">
    <div class="card">
      <div class="ab-ico">🌅</div>
      <h2>Our Vision</h2>
      <p>To make authentic yoga education accessible, practical and relevant to modern life. We envision a community where yoga is understood not simply as exercise, but as a systematic path of self-awareness, healthy living and personal development.</p>
    </div>
    <div class="card">
      <div class="ab-ico">🎯</div>
      <h2>Our Mission</h2>
      <ul class="ab-ticks">
        <li>Promote regular and mindful yoga practice.</li>
        <li>Preserve and communicate traditional yogic knowledge.</li>
        <li>Provide structured yoga education.</li>
        <li>Develop responsible and knowledgeable yoga teachers.</li>
        <li>Encourage healthy and balanced lifestyles.</li>
        <li>Create meaningful yoga and wellness experiences.</li>
      </ul>
    </div>
  </div>
</div></section>

<!-- FOUNDER -->
<section class="sec"><div class="wrap ab-split rev">
  <div class="ab-img tall">
    <img src="assets/img/kundan.jpeg" alt="Yogacharya Kundan, Founder and Yoga Educator" loading="lazy">
    <div class="ab-badge">Yogacharya Kundan<br><span style="font-weight:400">Founder &amp; Yoga Educator</span></div>
  </div>
  <div>
    <span class="ab-eyebrow">Meet Your Teacher</span>
    <h2>Yogacharya Kundan</h2>
    <p>Dedicated to teaching and sharing yoga through classes, workshops, educational programs, wellness initiatives and retreats.</p>
    <p>His approach emphasizes consistent practice, correct understanding and practical application of yoga in everyday life, so that what you learn on the mat stays with you beyond it.</p>
  </div>
</div></section>

<!-- TEACHING PHILOSOPHY -->
<section class="sec alt"><div class="wrap">
  <div class="ab-head">
    <span class="ab-eyebrow">Our Teaching Philosophy</span>
    <h2>A teacher is more than someone who demonstrates postures</h2>
    <p>A responsible yoga teacher develops five qualities, and these shape everything we teach.</p>
  </div>
  <div class="ab-pillars">
    <div class="card"><div class="n">1</div><h3>Knowledge</h3><p>A clear understanding of yogic principles and their purpose.</p></div>
    <div class="card"><div class="n">2</div><h3>Practice</h3><p>Regular, disciplined personal practice as the foundation.</p></div>
    <div class="card"><div class="n">3</div><h3>Awareness</h3><p>Sensitivity to the body, breath and mind of every student.</p></div>
    <div class="card"><div class="n">4</div><h3>Communication</h3><p>Explaining yoga simply, clearly and with confidence.</p></div>
    <div class="card"><div class="n">5</div><h3>Responsibility</h3><p>Guiding others safely, ethically and with care.</p></div>
  </div>
</div></section>

<!-- WHAT WE OFFER -->
<section class="sec"><div class="wrap">
  <div class="ab-head">
    <span class="ab-eyebrow">What We Do</span>
    <h2>Ways to learn and practice with us</h2>
    <p>From weekly classes to immersive retreats, there is a path for every stage of your yoga journey.</p>
  </div>
  <div class="ab-offer">
    <div class="card"><div class="ab-img"><img src="assets/img/yoga.jpeg" alt="Yoga classes" loading="lazy"></div>
      <div class="body"><h3>Classes</h3><p>Regular guided sessions that build strength, flexibility, focus and a steady routine.</p></div></div>
    <div class="card"><div class="ab-img"><img src="assets/img/DSC_0930.JPG" alt="Yoga workshops" loading="lazy"></div>
      <div class="body"><h3>Workshops &amp; Education</h3><p>Structured programs that explain the how and why behind yoga, for students and future teachers.</p></div></div>
    <div class="card"><div class="ab-img"><img src="assets/img/IMG_20260319_101019591.jpg" alt="Yoga retreats and wellness" loading="lazy"></div>
      <div class="body"><h3>Wellness &amp; Retreats</h3><p>Immersive experiences that help you slow down, reset and return with renewed balance.</p></div></div>
  </div>
</div></section>

<!-- QUOTE -->
<section class="sec alt"><div class="wrap ab-quote">
  <blockquote>Knowledge + Practice + Awareness + Communication + Responsibility</blockquote>
  <p style="opacity:.75">The foundation of every Kundan Yoga class and program.</p>
</div></section>

<!-- CTA -->
<section class="sec"><div class="wrap">
  <div class="ab-cta">
    <h2>Begin your yoga journey today</h2>
    <p>Book a session, ask a question or visit a class. We will help you find the right starting point.</p>
    <a href="#book">Book a Session</a>
  </div>
</div></section>

<?php book_form(); require 'includes/footer.php'; ?>