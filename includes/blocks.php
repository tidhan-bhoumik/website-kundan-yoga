<?php
function testimonials_block() {
  $t = rows("SELECT name,location,message,rating FROM testimonials WHERE status='active' ORDER BY sort_order, id DESC LIMIT 6"); ?>
  <section class="sec alt"><div class="wrap"><div class="center lead"><span class="kicker">Student stories</span><h2>What our students say</h2></div>
  <?php if (!$t): ?><div class="empty">Student stories will appear here soon.</div><?php else: ?>
  <div class="grid g3"><?php foreach ($t as $x): ?>
    <div class="card quote"><div class="stars"><?= str_repeat('&#9733;', (int)$x['rating']) ?></div>
    <p><?= e($x['message']) ?></p><b><?= e($x['name']) ?><?= $x['location'] ? ', ' . e($x['location']) : '' ?></b></div>
  <?php endforeach; ?></div><?php endif; ?></div></section>
<?php }
function cta_block() { ?>
  <section class="sec"><div class="wrap"><div class="cta"><h2>Start your yoga journey today</h2>
  <p style="margin-bottom:20px">Online &amp; offline programs. Individual &amp; group sessions.</p>
  <a class="btn" href="<?= url('contact') ?>">Start Your Yoga Journey</a></div></div></section>
<?php }
function program_cards($cat) {
  $p = rows("SELECT * FROM programs WHERE category=? AND status='active' ORDER BY sort_order", 's', [$cat]);
  if (!$p) { echo '<div class="empty">Programs will be listed here soon.</div>'; return; }
  echo '<div class="grid g2">'; foreach ($p as $x) { ?>
    <div class="card"><h3><?= e($x['title']) ?></h3><?php if ($x['description']): ?><p><?= e($x['description']) ?></p><?php endif; ?>
    <div class="price"><?= e($x['fees']) ?></div>
    <div class="meta"><span><?= e($x['duration']) ?></span><span><?= e($x['mode']) ?></span></div>
    <p><b>Highlights:</b> <?= e($x['highlights']) ?></p>
    <p style="margin-top:14px"><a class="btn sm" href="<?= url('contact?interest=' . urlencode($x['title'])) ?>">Enquire</a></p></div>
  <?php } echo '</div>';
}

function faq_block() {
  $f = [
   ['Are the classes online or offline?','Our classes, teacher training, wellness programs and workshops listed on this site run online. Offline programs and retreats are available on request; contact us for details.'],
   ['What are the class timings?','Morning sessions run from 5:30 AM to 9:20 AM and evening sessions from 4:30 PM to 8:20 PM, five days a week. Saturday and Sunday are off.'],
   ['How much do classes cost?','A drop-in class is $5. Group classes are $25 per month and a personalised one-on-one session is $100 per month.'],
   ['Can beginners join?','Yes. Our programs suit beginners, regular practitioners, professionals and aspiring yoga teachers. Specific eligibility depends on the individual program.'],
   ['How long is the teacher training?','The Certificate Program is 200 hours, covering basics of yoga in theory and practice, and is currently offered online.'],
   ['Do you offer yoga for specific health needs?','We offer Therapeutic Yoga (1 month) planned according to the disorder, and Prenatal &amp; Postnatal Yoga (3 months).']];
  ?><section class="sec"><div class="wrap"><div class="center lead"><span class="kicker">Your questions</span><h2>Frequently asked questions</h2></div>
  <div class="faq"><?php foreach ($f as $q): ?><details><summary><?= $q[0] ?></summary><p><?= $q[1] ?></p></details><?php endforeach; ?></div></div></section>
<?php }
function book_form($id = 'book') { ?>
  <section class="sec" id="<?= $id ?>"><div class="wrap"><div class="formsec"><div>
    <h2>Find the right program for you</h2><p>Tell us what you are looking for and we will call you back with timings, fees and the best way to start.</p></div>
    <form class="bform" method="post" action="<?= url('contact') ?>">
      <input name="name" placeholder="Your name" required><input name="phone" type="tel" placeholder="Phone number" required>
      <select name="interest"><option value="">What are you interested in?</option><option>Yoga Classes</option><option>Teacher Training</option><option>Prenatal &amp; Postnatal Yoga</option><option>Therapeutic Yoga</option><option>Workshops</option><option>Retreats</option><option>Corporate Wellness</option></select>
      <div class="modes"><label><input type="radio" name="message" value="Mode: Online" checked style="width:auto"> Online</label><label><input type="radio" name="message" value="Mode: Offline" style="width:auto"> Offline</label></div>
      <button class="btn">Request a call back</button></form></div></div></section>
<?php }
