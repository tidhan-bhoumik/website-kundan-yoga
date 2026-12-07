<?php require_once 'includes/config.php';

/* ---------- EDIT YOUR BUSINESS DETAILS HERE ---------- */
$biz = [
  'address'  => '22, Neera Enclave, Shree Ram Chowk, Mobha Bazar, Raipur',
  'phone'    => '+91 79031 81568',
  'whatsapp' => '917903181568',            // country code + number, digits only
  'email'    => 'info@admin.kundanyoga.com',
  'hours'    => 'Mon – Sat: 6:00 AM – 8:00 PM',
  'hours2'   => 'Sunday: 6:00 AM – 11:00 AM',
];

/* ---------- MAP LOCATION (this is what the map and "Get directions" use) ---------- */
$mapQuery = '22, Neera Enclave, Shree Ram Chowk, Mobha Bazar, Raipur, Chhattisgarh';

$mapSrc  = 'https://www.google.com/maps?q=' . urlencode($mapQuery) . '&output=embed';
$mapLink = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapQuery);
/* ------------------------------------------------------ */

$msg = ''; $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $n = trim($_POST['name'] ?? ''); $ph = trim($_POST['phone'] ?? ''); $em = trim($_POST['email'] ?? '');
  $in = trim($_POST['interest'] ?? ''); $m = trim($_POST['message'] ?? '');
  if ($n === '' || $ph === '') { $msg = 'Please enter your name and phone number.'; }
  elseif ($em !== '' && !filter_var($em, FILTER_VALIDATE_EMAIL)) { $msg = 'Please enter a valid email address.'; }
  else {
    $c = db();
    if (!$c->connect_errno && ($st = $c->prepare('INSERT INTO enquiries (name,phone,email,interest,message) VALUES (?,?,?,?,?)'))) {
      $st->bind_param('sssss', $n, $ph, $em, $in, $m); $ok = $st->execute();
    }
    $msg = $ok ? 'Thank you. We will contact you shortly.' : 'Sorry, we could not save your enquiry. Please try again.';
  }
}
$pageTitle = 'Contact'; $pageDesc = 'Visit, call or message Kundan Yoga. Send an enquiry and we will get back to you.';
require 'includes/header.php'; ?>

<style>
.kc{--kc-blue:#1f5fd6;--kc-navy:#0f2747;--kc-ink:#1b2a41;--kc-mute:#5d6b82;--kc-line:#dbe4f1;--kc-soft:#f2f6fc}
.kc *{box-sizing:border-box}
.kc-main{padding:40px 0 56px}
.kc-grid{display:grid;grid-template-columns:5fr 7fr;gap:24px;align-items:start}
.kc-info{background:var(--kc-soft);border:1px solid var(--kc-line);border-radius:16px;padding:28px}
.kc-info h2,.kc-formbox h2{margin:0 0 18px;font-size:21px;color:var(--kc-ink)}
.kc-list{list-style:none;margin:0;padding:0}
.kc-list li{display:flex;gap:14px;padding:16px 0;border-top:1px solid var(--kc-line)}
.kc-list li:first-child{border-top:0;padding-top:0}
.kc-ico{flex:none;width:42px;height:42px;border-radius:50%;background:#fff;border:1px solid var(--kc-line);display:grid;place-items:center;color:var(--kc-blue)}
.kc-ico svg{width:19px;height:19px}
.kc-list b{display:block;color:var(--kc-ink);font-size:15px;margin-bottom:2px}
.kc-list span,.kc-list a{color:var(--kc-mute);font-size:15px;line-height:1.55;text-decoration:none;word-break:break-word}
.kc-list a:hover{color:var(--kc-blue);text-decoration:underline}
.kc-wa{display:inline-flex;align-items:center;gap:8px;margin-top:6px;padding:11px 18px;border-radius:999px;background:#1ea25a;color:#fff!important;font-weight:600;font-size:15px;text-decoration:none!important}
.kc-wa:hover{background:#178a4c}
.kc-formbox{background:#fff;border:1px solid var(--kc-line);border-radius:16px;padding:28px;box-shadow:0 14px 40px rgba(15,39,71,.12)}
.kc-formbox>p{margin:-8px 0 20px;color:var(--kc-mute);font-size:15px}
.kc-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.kc-f{margin-bottom:14px}
.kc-f label{display:block;margin-bottom:6px;font-size:14px;font-weight:600;color:var(--kc-ink)}
.kc-f input,.kc-f textarea{width:100%;padding:12px 14px;font:inherit;font-size:15px;color:var(--kc-ink);background:#fff;border:1.5px solid var(--kc-line);border-radius:10px;transition:border-color .15s,box-shadow .15s}
.kc-f textarea{resize:vertical;min-height:110px}
.kc-f input:focus,.kc-f textarea:focus{outline:0;border-color:var(--kc-blue);box-shadow:0 0 0 4px rgba(31,95,214,.15)}
.kc-send{width:100%;padding:14px 20px;border:0;border-radius:10px;background:var(--kc-blue);color:#fff;font:inherit;font-weight:600;font-size:16px;cursor:pointer;transition:background .15s}
.kc-send:hover{background:#174cb0}
.kc-send:focus-visible{outline:3px solid #9bbcf5;outline-offset:2px}
.kc-alert{padding:13px 16px;border-radius:10px;margin-bottom:18px;font-size:15px}
.kc-alert.ok{background:#e8f7ee;color:#14663a;border:1px solid #b7e4c9}
.kc-alert.err{background:#fdecec;color:#9b1c1c;border:1px solid #f5c2c2}
.kc-done{text-align:center;padding:28px 8px}
.kc-done .kc-tick{width:56px;height:56px;margin:0 auto 14px;border-radius:50%;background:#e8f7ee;color:#1ea25a;display:grid;place-items:center}
.kc-done .kc-tick svg{width:28px;height:28px}
.kc-done h3{margin:0 0 6px;color:var(--kc-ink);font-size:21px}
.kc-done p{margin:0;color:var(--kc-mute)}
.kc-map{padding-bottom:64px}
.kc-map h2{margin:0 0 6px;font-size:24px;color:var(--kc-ink)}
.kc-map p{margin:0 0 18px;color:var(--kc-mute)}
.kc-map p a{color:var(--kc-blue);font-weight:600}
.kc-frame{border:1px solid var(--kc-line);border-radius:16px;overflow:hidden;line-height:0;background:var(--kc-soft)}
.kc-frame iframe{width:100%;height:380px;border:0}
@media (max-width:860px){
  .kc-grid{grid-template-columns:1fr}
}
@media (max-width:520px){
  .kc-row{grid-template-columns:1fr;gap:0}
  .kc-info,.kc-formbox{padding:22px 18px}
  .kc-frame iframe{height:300px}
}
</style>

<div class="kc">

  <?php require_once 'includes/hero.php';
  page_hero('Contact Us', [['Home', url('')], ['Contact']], 'Call, message us on WhatsApp, or send an enquiry below.'); ?>

  <section class="kc-main"><div class="wrap">
    <div class="kc-grid">

      <aside class="kc-info">
        <h2>Reach us directly</h2>
        <ul class="kc-list">
          <li>
            <div class="kc-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
            <div><b>Studio address</b><span><?= e($biz['address']) ?></span></div>
          </li>
          <li>
            <div class="kc-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></div>
            <div><b>Call us</b><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $biz['phone'])) ?>"><?= e($biz['phone']) ?></a></div>
          </li>
          <li>
            <div class="kc-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></div>
            <div><b>Email</b><a href="mailto:<?= e($biz['email']) ?>"><?= e($biz['email']) ?></a></div>
          </li>
          <li>
            <div class="kc-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div>
            <div><b>Studio hours</b><span><?= e($biz['hours']) ?><br><?= e($biz['hours2']) ?></span></div>
          </li>
        </ul>
        <a class="kc-wa" href="https://wa.me/<?= e(preg_replace('/\D/', '', $biz['whatsapp'])) ?>?text=<?= urlencode('Hello, I would like to know more about Kundan Yoga.') ?>" target="_blank" rel="noopener">Chat on WhatsApp</a>
      </aside>

      <div class="kc-formbox">
        <?php if ($ok): ?>
          <div class="kc-done">
            <div class="kc-tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
            <h3>Enquiry received</h3>
            <p><?= e($msg) ?></p>
          </div>
        <?php else: ?>
          <h2>Send an enquiry</h2>
          <p>Name and phone number are required. We usually reply within a day.</p>
          <?php if ($msg): ?><div class="kc-alert err" role="alert"><?= e($msg) ?></div><?php endif; ?>
          <form method="post" action="<?= url('contact') ?>">
            <div class="kc-row">
              <div class="kc-f"><label for="kc-name">Full name</label>
                <input id="kc-name" name="name" autocomplete="name" placeholder="Your name" value="<?= e($_POST['name'] ?? '') ?>" required></div>
              <div class="kc-f"><label for="kc-phone">Phone number</label>
                <input id="kc-phone" name="phone" type="tel" autocomplete="tel" placeholder="+91 ..." value="<?= e($_POST['phone'] ?? '') ?>" required></div>
            </div>
            <div class="kc-row">
              <div class="kc-f"><label for="kc-email">Email (optional)</label>
                <input id="kc-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" value="<?= e($_POST['email'] ?? '') ?>"></div>
              <div class="kc-f"><label for="kc-int">Interested in</label>
                <input id="kc-int" name="interest" placeholder="e.g. Morning batch, weight loss" value="<?= e($_POST['interest'] ?? $_GET['interest'] ?? '') ?>"></div>
            </div>
            <div class="kc-f"><label for="kc-msg">Message (optional)</label>
              <textarea id="kc-msg" name="message" rows="4" placeholder="Tell us about your goals or preferred timing"><?= e($_POST['message'] ?? '') ?></textarea></div>
            <button class="kc-send" type="submit">Send enquiry</button>
          </form>
        <?php endif; ?>
      </div>

    </div>
  </div></section>

  <section class="kc-map"><div class="wrap">
    <h2>Find the studio</h2>
    <p><?= e($biz['address']) ?> &nbsp;<a href="<?= e($mapLink) ?>" target="_blank" rel="noopener">Get directions</a></p>
    <div class="kc-frame">
      <iframe src="<?= e($mapSrc) ?>" title="Kundan Yoga location map" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>
  </div></section>
</div>

<?php require 'includes/footer.php'; ?>