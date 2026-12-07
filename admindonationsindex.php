<?php
/* ============================================================
   DONATE PAGE
   1) Donor fills details + amount  -> dynamic UPI QR is generated
   2) Donor pays, then uploads the payment screenshot on this same page
   3) Screenshot + details are saved in the `donations` table and
      show up in the admin panel (admin/donations/index.php)
   ============================================================ */
require_once __DIR__ . '/includes/config.php';

/* ---- CONFIG: change these ---- */
$upiId     = '8446168453@ybl';    // your UPI ID (VPA)
$payeeName = 'Kundan Yoga';       // name shown in the payer's UPI app

/* Causes: add, remove or rename freely */
$causes = [
  ['key' => 'Plantation',            'icon' => '🌳', 'title' => 'Plantation Drives',      'text' => 'Plant and nurture trees for greener, healthier communities.',          'img' => 'assets/img/Tree.png'],
  ['key' => 'Food for Poor Children','icon' => '🍲', 'title' => 'Food for Children',      'text' => 'Provide nutritious meals to children who go without.',                 'img' => 'assets/img/Serving.png'],
  ['key' => 'Education Support',     'icon' => '📚', 'title' => 'Education Support',      'text' => 'Help children access learning material and a brighter future.',        'img' => 'assets/img/edu.png'],
  ['key' => 'Where Needed Most',     'icon' => '🤝', 'title' => 'Where Needed Most',      'text' => 'Let us direct your contribution to the most urgent good work.',        'img' => 'assets/img/Village.png'],
];
$presets = [101, 501, 1001, 2100];

/* ============================================================
   DATABASE HELPERS (work with PDO or mysqli).
   They use db() or the first connection variable they find
   ($pdo, $conn, $db, $mysqli, $con). If your config.php names
   the connection differently, add its name to the list below.
   ============================================================ */
function dn_db() {
  if (function_exists('db')) { $d = db(); if ($d) return $d; }
  foreach (['pdo', 'conn', 'db', 'mysqli', 'con', 'link'] as $n) {
    if (isset($GLOBALS[$n]) && is_object($GLOBALS[$n])) return $GLOBALS[$n];
  }
  return null;
}
function dn_run($sql, $params = []) {
  $d = dn_db();
  if (!$d) throw new Exception('No database connection found');
  if ($d instanceof PDO) {
    $s = $d->prepare($sql); $s->execute($params);
    return $d->lastInsertId();
  }
  if ($d instanceof mysqli) {
    $s = $d->prepare($sql);
    if (!$s) throw new Exception($d->error);
    if ($params) $s->bind_param(str_repeat('s', count($params)), ...$params);
    $s->execute(); $id = $d->insert_id; $s->close();
    return $id;
  }
  throw new Exception('Unsupported database object');
}

/* ============================================================
   AJAX: save donation + screenshot  (runs before any HTML)
   ============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'donation_proof') {
  header('Content-Type: application/json; charset=utf-8');
  $out = function ($ok, $msg, $extra = []) {
    echo json_encode(array_merge(['ok' => $ok, 'msg' => $msg], $extra));
    exit;
  };

  if (!empty($_POST['website'])) $out(false, 'Invalid request.');   /* honeypot for bots */

  $name    = trim((string)($_POST['name'] ?? ''));
  $phone   = trim((string)($_POST['phone'] ?? ''));
  $email   = trim((string)($_POST['email'] ?? ''));
  $cause   = trim((string)($_POST['cause'] ?? ''));
  $message = trim((string)($_POST['message'] ?? ''));
  $txn     = trim((string)($_POST['txn'] ?? ''));
  $amount  = (float)($_POST['amount'] ?? 0);

  $validCauses = array_column($causes, 'key');
  if (mb_strlen($name) < 2 || mb_strlen($name) > 60)       $out(false, 'Please enter your full name.');
  if (!preg_match('/^[6-9]\d{9}$/', $phone))               $out(false, 'Please enter a valid 10-digit mobile number.');
  if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $out(false, 'Please enter a valid email address.');
  if (!in_array($cause, $validCauses, true))               $out(false, 'Please choose a valid cause.');
  if ($amount < 1 || $amount > 100000)                     $out(false, 'Invalid donation amount.');
  if ($txn !== '' && !preg_match('/^[A-Za-z0-9]{6,30}$/', $txn)) $out(false, 'The transaction ID should be 6 to 30 letters or numbers.');
  $message = mb_substr($message, 0, 80);

  /* ---- screenshot checks ---- */
  $f = $_FILES['proof'] ?? null;
  if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE)            $out(false, 'Please choose your payment screenshot.');
  if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) $out(false, 'The screenshot is too large. Maximum size is 5 MB.');
  if ($f['error'] !== UPLOAD_ERR_OK)                        $out(false, 'The upload failed. Please try again.');
  if ($f['size'] > 5 * 1024 * 1024)                         $out(false, 'The screenshot is too large. Maximum size is 5 MB.');

  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime  = $finfo->file($f['tmp_name']);
  $exts  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
  if (!isset($exts[$mime]) || !@getimagesize($f['tmp_name'])) $out(false, 'Please upload a JPG, PNG or WebP image.');

  /* ---- store the file (same place the admin panel serves uploads from) ---- */
  $dir = __DIR__ . '/admin/uploads/donations';
  if (!is_dir($dir) && !@mkdir($dir, 0755, true)) $out(false, 'Upload folder could not be created. Please contact us.');
  if (!file_exists($dir . '/.htaccess')) {
    @file_put_contents($dir . '/.htaccess', "Options -Indexes\n<FilesMatch \"\\.(php|phtml|php5|phar)$\">\nRequire all denied\n</FilesMatch>\n");
  }
  $fname = 'don_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $exts[$mime];
  if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $fname)) $out(false, 'The screenshot could not be saved. Please try again.');

  /* ---- save in database (table is created automatically on first use) ---- */
  try {
    dn_run("CREATE TABLE IF NOT EXISTS donations (
      id INT AUTO_INCREMENT PRIMARY KEY,
      donor_name VARCHAR(80) NOT NULL,
      phone VARCHAR(15) NOT NULL,
      email VARCHAR(120) DEFAULT NULL,
      cause VARCHAR(80) NOT NULL,
      amount DECIMAL(10,2) NOT NULL,
      message VARCHAR(160) DEFAULT NULL,
      txn_id VARCHAR(40) DEFAULT NULL,
      screenshot VARCHAR(255) NOT NULL,
      status VARCHAR(20) NOT NULL DEFAULT 'pending',
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) CHARACTER SET utf8mb4");

    $id = dn_run(
      "INSERT INTO donations (donor_name, phone, email, cause, amount, message, txn_id, screenshot, status)
       VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')",
      [$name, $phone, $email, $cause, number_format($amount, 2, '.', ''), $message, $txn, 'uploads/donations/' . $fname]
    );
  } catch (Throwable $e) {
    @unlink($dir . '/' . $fname);
    $out(false, 'We could not save your donation details. Please try again or contact us.');
  }

  $out(true, 'Thank you!', ['ref' => 'KY' . str_pad((string)$id, 5, '0', STR_PAD_LEFT)]);
}

/* ============================================================
   PAGE
   ============================================================ */
$pageTitle = 'Donate';
$pageDesc  = 'Support plantation drives, food for children in need and other good work with Kundan Yoga. Donate securely through UPI.';
require 'includes/header.php';
require 'includes/blocks.php';
?>
<style>
/* Same ab- styles as the other pages, plus dn- styles for this page. Move to your main CSS to share. */
.ab-hero{display:grid;grid-template-columns:1.1fr .9fr;gap:40px;align-items:center}
.ab-hero p{font-size:1.05rem;line-height:1.8;opacity:.92;margin-top:14px}
.ab-eyebrow{display:inline-block;font-size:.8rem;letter-spacing:.12em;text-transform:uppercase;font-weight:600;opacity:.85;margin-bottom:10px}
.ab-img{position:relative;border-radius:20px;overflow:hidden;background:linear-gradient(135deg,#dbe8ff,#eef4ff);box-shadow:0 18px 40px rgba(20,50,110,.18)}
.ab-img img{display:block;width:100%;height:100%;object-fit:cover}
.ab-img.wide{aspect-ratio:16/10}
.ab-head{text-align:center;max-width:680px;margin:0 auto 36px}
.ab-head p{opacity:.8;line-height:1.7;margin-top:8px}
.ab-ico{width:48px;height:48px;border-radius:14px;background:#e3edff;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:14px}

/* Causes */
.dn-causes{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.dn-cause{all:unset;box-sizing:border-box;cursor:pointer;display:block;background:#fff;color:#1b2a4a;border-radius:18px;overflow:hidden;box-shadow:0 8px 22px rgba(20,50,110,.1);border:2px solid transparent;transition:transform .25s,box-shadow .25s,border-color .25s}
.dn-cause:hover{transform:translateY(-4px);box-shadow:0 14px 30px rgba(20,50,110,.16)}
.dn-cause.on{border-color:#1e5bd8}
.dn-cause .ab-img{border-radius:0;box-shadow:none;aspect-ratio:16/10}
.dn-cause .b{padding:18px 18px 22px}
.dn-cause h3{margin:0 0 6px;font-size:1.05rem}
.dn-cause p{margin:0;font-size:.9rem;line-height:1.6;opacity:.8}
.dn-cause .pick{display:inline-block;margin-top:12px;font-size:.82rem;font-weight:700;color:#1e5bd8}

/* Donate layout */
.dn-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:30px;align-items:start}
.dn-box{background:#fff;color:#1b2a4a;border-radius:22px;padding:34px;box-shadow:0 14px 36px rgba(20,50,110,.12)}
.dn-box h2{margin:0 0 6px}
.dn-box .sub{opacity:.75;margin-bottom:22px;line-height:1.6}
.dn-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.dn-f{margin-bottom:16px}
.dn-f label{display:block;font-weight:600;font-size:.88rem;margin-bottom:6px}
.dn-f input,.dn-f select,.dn-f textarea{width:100%;box-sizing:border-box;padding:13px 15px;border:1.5px solid #d5def0;border-radius:12px;font:inherit;background:#fff;color:#1b2a4a}
.dn-f input:focus,.dn-f select:focus,.dn-f textarea:focus{outline:none;border-color:#1e5bd8;box-shadow:0 0 0 3px rgba(30,91,216,.15)}
.dn-amt{position:relative}
.dn-amt span{position:absolute;left:15px;top:50%;transform:translateY(-50%);font-weight:700;opacity:.7}
.dn-amt input{padding-left:34px;font-size:1.15rem;font-weight:700}
.dn-chips{display:flex;flex-wrap:wrap;gap:10px;margin-top:12px}
.dn-chips button{border:1.5px solid #cdd9f2;background:#f4f7ff;color:#1e5bd8;padding:8px 18px;border-radius:999px;font-weight:700;cursor:pointer;font:inherit;font-weight:700}
.dn-chips button.on,.dn-chips button:hover{background:#1e5bd8;color:#fff;border-color:#1e5bd8}
.dn-submit{width:100%;border:0;cursor:pointer;background:linear-gradient(135deg,#1e5bd8,#3d7bff);color:#fff;font:inherit;font-weight:700;font-size:1.05rem;padding:15px;border-radius:14px}
.dn-submit:hover{opacity:.93}
.dn-submit:disabled{opacity:.6;cursor:wait}
.dn-err{color:#c0392b;font-size:.88rem;margin:-6px 0 14px;display:none}
.dn-box [hidden]{display:none!important}

/* QR panel */
.dn-qr{position:sticky;top:90px;text-align:center}
.dn-qr.has{position:static}
.dn-empty{padding:40px 10px;opacity:.75;line-height:1.7}
.dn-empty .big{font-size:3rem;margin-bottom:8px}
.dn-result{display:none}
.dn-qrbox{display:inline-block;padding:16px;background:#fff;border:2px solid #e3edff;border-radius:20px;margin:6px 0 14px}
.dn-qrbox img,.dn-qrbox canvas{display:block}
.dn-sum{background:#f4f7ff;border-radius:14px;padding:14px 16px;text-align:left;font-size:.92rem;line-height:1.8;margin-bottom:14px}
.dn-sum b{color:#1e5bd8}
.dn-actions{display:flex;flex-wrap:wrap;gap:10px;justify-content:center}
.dn-actions a,.dn-actions button{cursor:pointer;font:inherit;font-weight:700;font-size:.9rem;padding:11px 18px;border-radius:999px;text-decoration:none;border:1.5px solid #1e5bd8;background:#fff;color:#1e5bd8}
.dn-actions .pay{background:#1e5bd8;color:#fff}
.dn-small{font-size:.8rem;opacity:.65;margin-top:14px;line-height:1.6}

/* Screenshot upload */
.dn-proof{margin-top:26px;padding-top:24px;border-top:2px dashed #d5def0;text-align:left}
.dn-proof h3{margin:0 0 4px;font-size:1.1rem}
.dn-proof .dn-small{margin:0 0 16px}
.dn-drop{display:flex;align-items:center;justify-content:center;text-align:center;gap:10px;padding:22px 16px;border:2px dashed #b7c7ec;border-radius:14px;background:#f4f7ff;color:#1e5bd8;font-weight:600;font-size:.92rem;line-height:1.5;cursor:pointer;margin-bottom:14px;transition:background .2s,border-color .2s}
.dn-drop:hover{background:#eaf1ff;border-color:#1e5bd8}
.dn-prev{display:block;max-width:100%;max-height:260px;margin:0 auto 14px;border-radius:12px;border:1px solid #d5def0;object-fit:contain;background:#f4f7ff}
.dn-hp{position:absolute!important;left:-9999px;width:1px;height:1px;opacity:0}
.dn-ok{text-align:center;padding:10px 4px}
.dn-ok .big{font-size:3.2rem;margin-bottom:6px}
.dn-ok h2{margin:0 0 8px}
.dn-ok p{line-height:1.7;opacity:.85;margin:0 0 6px}
.dn-ref{display:inline-block;margin:10px 0 18px;padding:9px 20px;border-radius:999px;background:#e3edff;color:#1e5bd8;font-weight:700;letter-spacing:.04em}
.dn-ok .again{cursor:pointer;font:inherit;font-weight:700;padding:12px 24px;border-radius:999px;border:1.5px solid #1e5bd8;background:#fff;color:#1e5bd8}

/* Why / trust / steps */
.dn-why{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.dn-why .card{padding:28px 24px;text-align:center}
.dn-why .ab-ico{margin:0 auto 14px}
.dn-why h3{margin-bottom:6px}
.dn-why p{line-height:1.65;opacity:.85;font-size:.95rem}
.dn-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.dn-steps .card{padding:26px 20px;text-align:center}
.dn-steps .n{width:38px;height:38px;border-radius:50%;background:#1e5bd8;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:700;margin-bottom:12px}
.dn-steps p{font-size:.9rem;line-height:1.6;opacity:.8;margin-top:6px}

@media(max-width:900px){
  .ab-hero,.dn-grid,.dn-why{grid-template-columns:1fr}
  .dn-causes,.dn-steps{grid-template-columns:repeat(2,1fr)}
  .dn-qr{position:static}
  .dn-row{grid-template-columns:1fr}
}
@media(max-width:480px){.dn-causes,.dn-steps{grid-template-columns:1fr}.dn-box{padding:24px 18px}}
</style>

<!-- HERO -->
<section class="page-h"><div class="wrap ab-hero">
  <div>
    <span class="ab-eyebrow">Give &amp; Grow</span>
    <h1>Be a Part of Good Work</h1>
    <p>Your contribution helps us plant trees, feed children in need and support other good work in the community. Every amount, big or small, makes a real difference.</p>
  </div>
  <div class="ab-img wide"><img src="assets/img/donate.png" alt="Community good work supported by Kundan Yoga" loading="eager"></div>
</div></section>

<!-- CAUSES -->
<section class="sec"><div class="wrap">
  <div class="ab-head">
    <span class="ab-eyebrow">Choose a Cause</span>
    <h2>Where would you like your help to go?</h2>
    <p>Select a cause below. It will be filled in the donation form automatically.</p>
  </div>
  <div class="dn-causes">
    <?php foreach ($causes as $c): ?>
      <button type="button" class="dn-cause" data-cause="<?= e($c['key']) ?>">
        <div class="ab-img"><img src="<?= e($c['img']) ?>" alt="<?= e($c['title']) ?>" loading="lazy"></div>
        <div class="b"><h3><?= $c['icon'] ?> <?= e($c['title']) ?></h3><p><?= e($c['text']) ?></p><span class="pick">Donate to this cause →</span></div>
      </button>
    <?php endforeach; ?>
  </div>
</div></section>

<!-- DONATE FORM + QR -->
<section class="sec alt" id="donate"><div class="wrap dn-grid">

  <div class="dn-box">
    <h2>Your Donation</h2>
    <p class="sub">Fill in a few details and enter the amount. We will generate a QR code for exactly that amount.</p>
    <form id="dnForm" novalidate>
      <div class="dn-row">
        <div class="dn-f"><label for="dnName">Full name *</label><input id="dnName" type="text" maxlength="60" placeholder="Your name" required></div>
        <div class="dn-f"><label for="dnPhone">Mobile number *</label><input id="dnPhone" type="tel" inputmode="numeric" maxlength="10" placeholder="10-digit number" required></div>
      </div>
      <div class="dn-f"><label for="dnEmail">Email (optional)</label><input id="dnEmail" type="email" maxlength="80" placeholder="you@example.com"></div>
      <div class="dn-f">
        <label for="dnCause">Cause *</label>
        <select id="dnCause">
          <?php foreach ($causes as $c): ?><option value="<?= e($c['key']) ?>"><?= e($c['title']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="dn-f">
        <label for="dnAmt">Donation amount *</label>
        <div class="dn-amt"><span>₹</span><input id="dnAmt" type="number" min="1" max="100000" step="1" inputmode="numeric" placeholder="Enter amount" required></div>
        <div class="dn-chips">
          <?php foreach ($presets as $p): ?><button type="button" data-amt="<?= (int)$p ?>">₹<?= number_format($p) ?></button><?php endforeach; ?>
        </div>
      </div>
      <div class="dn-f"><label for="dnMsg">Message (optional)</label><textarea id="dnMsg" rows="2" maxlength="80" placeholder="A few kind words, if you wish"></textarea></div>
      <div class="dn-err" id="dnErr"></div>
      <button class="dn-submit" type="submit">Generate Payment QR</button>
    </form>
  </div>

  <div class="dn-box dn-qr" id="dnPanel">
    <div class="dn-empty" id="dnEmpty">
      <div class="big">🙏</div>
      <b>Your QR code will appear here</b><br>
      Fill in the form and tap “Generate Payment QR”.
    </div>

    <div class="dn-result" id="dnResult">

      <!-- Step 1: scan & pay -->
      <div id="dnPayStep">
        <h2>Scan &amp; Pay</h2>
        <div class="dn-qrbox"><div id="dnQrCanvas"></div></div>
        <div class="dn-sum" id="dnSum"></div>
        <div class="dn-actions">
          <a class="pay" id="dnPayLink" href="#">Pay with UPI app</a>
          <button type="button" id="dnDl">Download QR</button>
          <button type="button" id="dnCopy">Copy UPI ID</button>
        </div>
        <p class="dn-small">Scan with any UPI app (Google Pay, PhonePe, Paytm, BHIM and others). On a phone, tap “Pay with UPI app”. The amount is pre-filled for you.</p>

        <!-- Step 2: upload screenshot -->
        <div class="dn-proof" id="dnProof">
          <h3>Paid? Upload your screenshot</h3>
          <p class="dn-small">After paying, upload the payment screenshot here so we can confirm your donation.</p>
          <form id="dnProofForm" novalidate>
            <input class="dn-hp" type="text" id="dnHp" tabindex="-1" autocomplete="off" aria-hidden="true">
            <label class="dn-drop" for="dnFile"><span id="dnFileLbl">📷 Tap to choose screenshot<br><small>JPG, PNG or WebP, up to 5 MB</small></span></label>
            <input id="dnFile" type="file" accept="image/jpeg,image/png,image/webp" hidden>
            <img class="dn-prev" id="dnPrev" alt="Screenshot preview" hidden>
            <div class="dn-f"><label for="dnTxn">UPI transaction / UTR ID (optional)</label><input id="dnTxn" type="text" maxlength="30" placeholder="e.g. 412345678901"></div>
            <div class="dn-err" id="dnProofErr"></div>
            <button class="dn-submit" id="dnProofBtn" type="submit">Submit Screenshot</button>
          </form>
        </div>
      </div>

      <!-- Step 3: thank you -->
      <div class="dn-ok" id="dnDone" hidden>
        <div class="big">🙏</div>
        <h2>Thank you for your donation!</h2>
        <p>We have received your payment screenshot. Our team will verify it shortly.</p>
        <div class="dn-ref" id="dnRef"></div>
        <p class="dn-small">Please keep this reference number for any query.</p>
        <button type="button" class="again" id="dnAgain">Make another donation</button>
      </div>

    </div>
  </div>

</div></section>

<!-- WHY -->
<section class="sec"><div class="wrap">
  <div class="ab-head"><span class="ab-eyebrow">Why Give</span><h2>Every contribution counts</h2></div>
  <div class="dn-why">
    <div class="card"><div class="ab-ico">🌱</div><h3>Grow Something Lasting</h3><p>Trees and community work keep giving long after the day they begin.</p></div>
    <div class="card"><div class="ab-ico">❤️</div><h3>Reach Those in Need</h3><p>Your help goes towards food, learning and care for children and families.</p></div>
    <div class="card"><div class="ab-ico">🙏</div><h3>Give With Ease</h3><p>A simple UPI payment, from any app, in under a minute.</p></div>
  </div>
</div></section>

<!-- STEPS -->
<section class="sec alt"><div class="wrap">
  <div class="ab-head"><span class="ab-eyebrow">How It Works</span><h2>Donate in four easy steps</h2></div>
  <div class="dn-steps">
    <div class="card"><div class="n">1</div><h3>Choose</h3><p>Pick the cause and enter your details and amount.</p></div>
    <div class="card"><div class="n">2</div><h3>Scan</h3><p>Scan the generated QR with any UPI app.</p></div>
    <div class="card"><div class="n">3</div><h3>Pay</h3><p>Confirm the payment in your UPI app.</p></div>
    <div class="card"><div class="n">4</div><h3>Upload</h3><p>Upload the payment screenshot here and you are done.</p></div>
  </div>
</div></section>

<?php book_form(); ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
  var UPI_ID = <?= json_encode($upiId) ?>;
  var PAYEE  = <?= json_encode($payeeName) ?>;
  var MAX_BYTES = 5 * 1024 * 1024;

  var $ = function (id) { return document.getElementById(id); };
  var amt = $('dnAmt'), cause = $('dnCause'), err = $('dnErr');
  var current = null;   /* details used for the QR that is on screen */

  function setCause(k) {
    cause.value = k;
    document.querySelectorAll('.dn-cause').forEach(function (b) { b.classList.toggle('on', b.dataset.cause === k); });
  }
  function setChips() {
    document.querySelectorAll('.dn-chips button').forEach(function (b) { b.classList.toggle('on', b.dataset.amt === String(amt.value)); });
  }

  document.querySelectorAll('.dn-cause').forEach(function (b) {
    b.addEventListener('click', function () {
      setCause(b.dataset.cause);
      $('donate').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });
  document.querySelectorAll('.dn-chips button').forEach(function (b) {
    b.addEventListener('click', function () { amt.value = b.dataset.amt; setChips(); });
  });
  amt.addEventListener('input', setChips);
  cause.addEventListener('change', function () { setCause(cause.value); });
  setCause(cause.value);

  function fail(msg) { err.textContent = msg; err.style.display = 'block'; }
  function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

  function resetProof() {
    $('dnFile').value = ''; $('dnTxn').value = ''; $('dnHp').value = '';
    $('dnPrev').hidden = true; $('dnPrev').removeAttribute('src');
    $('dnFileLbl').innerHTML = '📷 Tap to choose screenshot<br><small>JPG, PNG or WebP, up to 5 MB</small>';
    $('dnProofErr').style.display = 'none';
    $('dnProofBtn').disabled = false; $('dnProofBtn').textContent = 'Submit Screenshot';
  }

  /* ---------- Step 1: generate the QR ---------- */
  $('dnForm').addEventListener('submit', function (e) {
    e.preventDefault();
    err.style.display = 'none';

    var name  = $('dnName').value.trim();
    var phone = $('dnPhone').value.trim();
    var email = $('dnEmail').value.trim();
    var value = parseFloat(amt.value);

    if (name.length < 2)                         return fail('Please enter your full name.');
    if (!/^[6-9]\d{9}$/.test(phone))             return fail('Please enter a valid 10-digit mobile number.');
    if (email && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) return fail('Please enter a valid email address.');
    if (!value || value < 1)                     return fail('Please enter a donation amount of at least ₹1.');
    if (value > 100000)                          return fail('For amounts above ₹1,00,000, please contact us directly.');

    var msg  = $('dnMsg').value.trim();
    var note = ('Donation - ' + cause.value).substring(0, 50);
    var upi  = 'upi://pay?pa=' + encodeURIComponent(UPI_ID) +
               '&pn=' + encodeURIComponent(PAYEE) +
               '&am=' + value.toFixed(2) +
               '&cu=INR&tn=' + encodeURIComponent(note);

    current = { name: name, phone: phone, email: email, cause: cause.value, amount: value.toFixed(2), message: msg };

    var box = $('dnQrCanvas');
    box.innerHTML = '';
    new QRCode(box, { text: upi, width: 240, height: 240, correctLevel: QRCode.CorrectLevel.M });

    $('dnSum').innerHTML =
      '<b>Donor:</b> ' + esc(name) + '<br>' +
      '<b>Cause:</b> ' + esc(cause.value) + '<br>' +
      '<b>Amount:</b> ₹' + value.toLocaleString('en-IN') +
      (msg ? '<br><b>Message:</b> ' + esc(msg) : '');
    $('dnPayLink').href = upi;

    resetProof();
    $('dnDone').hidden = true;
    $('dnPayStep').hidden = false;
    $('dnEmpty').style.display = 'none';
    $('dnResult').style.display = 'block';
    $('dnPanel').classList.add('has');
    $('dnResult').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  });

  $('dnDl').addEventListener('click', function () {
    var c = document.querySelector('#dnQrCanvas canvas');
    var img = document.querySelector('#dnQrCanvas img');
    var src = c ? c.toDataURL('image/png') : (img ? img.src : '');
    if (!src) return;
    var a = document.createElement('a');
    a.href = src; a.download = 'donation-qr.png'; a.click();
  });

  $('dnCopy').addEventListener('click', function () {
    var btn = this;
    (navigator.clipboard ? navigator.clipboard.writeText(UPI_ID) : Promise.reject()).then(function () {
      btn.textContent = 'Copied ✓'; setTimeout(function () { btn.textContent = 'Copy UPI ID'; }, 1800);
    }, function () { window.prompt('UPI ID:', UPI_ID); });
  });

  /* ---------- Step 2: choose + upload screenshot ---------- */
  $('dnFile').addEventListener('change', function () {
    var f = this.files && this.files[0];
    var perr = $('dnProofErr');
    perr.style.display = 'none';
    if (!f) { $('dnPrev').hidden = true; return; }
    if (!/^image\/(jpeg|png|webp)$/.test(f.type)) {
      this.value = ''; $('dnPrev').hidden = true;
      perr.textContent = 'Please choose a JPG, PNG or WebP image.'; perr.style.display = 'block'; return;
    }
    if (f.size > MAX_BYTES) {
      this.value = ''; $('dnPrev').hidden = true;
      perr.textContent = 'The screenshot is too large. Maximum size is 5 MB.'; perr.style.display = 'block'; return;
    }
    $('dnFileLbl').textContent = '✓ ' + f.name;
    var url = URL.createObjectURL(f);
    $('dnPrev').src = url; $('dnPrev').hidden = false;
  });

  $('dnProofForm').addEventListener('submit', function (e) {
    e.preventDefault();
    var perr = $('dnProofErr'), btn = $('dnProofBtn');
    perr.style.display = 'none';
    var f = $('dnFile').files && $('dnFile').files[0];

    if (!current) { perr.textContent = 'Please generate the payment QR first.'; perr.style.display = 'block'; return; }
    if (!f)       { perr.textContent = 'Please choose your payment screenshot.'; perr.style.display = 'block'; return; }

    var fd = new FormData();
    fd.append('action', 'donation_proof');
    fd.append('website', $('dnHp').value);
    fd.append('name', current.name);
    fd.append('phone', current.phone);
    fd.append('email', current.email);
    fd.append('cause', current.cause);
    fd.append('amount', current.amount);
    fd.append('message', current.message);
    fd.append('txn', $('dnTxn').value.trim());
    fd.append('proof', f);

    btn.disabled = true; btn.textContent = 'Uploading…';

    fetch(window.location.href.split('#')[0], { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (d && d.ok) {
          $('dnRef').textContent = 'Reference: ' + d.ref;
          $('dnPayStep').hidden = true;
          $('dnDone').hidden = false;
          $('dnDone').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } else {
          perr.textContent = (d && d.msg) ? d.msg : 'Something went wrong. Please try again.';
          perr.style.display = 'block';
          btn.disabled = false; btn.textContent = 'Submit Screenshot';
        }
      })
      .catch(function () {
        perr.textContent = 'Network error. Please check your connection and try again.';
        perr.style.display = 'block';
        btn.disabled = false; btn.textContent = 'Submit Screenshot';
      });
  });

  /* ---------- Step 3: start over ---------- */
  $('dnAgain').addEventListener('click', function () {
    current = null;
    $('dnForm').reset(); setChips(); setCause(cause.value);
    resetProof();
    $('dnDone').hidden = true; $('dnPayStep').hidden = false;
    $('dnResult').style.display = 'none';
    $('dnEmpty').style.display = '';
    $('dnPanel').classList.remove('has');
    $('donate').scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
})();
</script>
<?php require 'includes/footer.php'; ?>