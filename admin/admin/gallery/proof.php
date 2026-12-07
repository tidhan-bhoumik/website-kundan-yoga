<?php




/* ============================================================
   admin/gallery/proof.php  —  Donation proofs (Kundan Yoga)
   Table: donations   |   Shows donor details + payment screenshot
   Features: status tabs, search, verify/reject, delete, Excel (.xlsx) export
   ============================================================ */

/* ---- 1) Load config + your admin login guard ------------------
   From admin/gallery/ the site-root config is two levels up.
   If your admin panel has its own bootstrap/auth file, require it here too. */


require_once __DIR__ . '/../../../includes/config.php'; 
/* public_html/includes/config.php */
// require_once __DIR__ . '/../includes/bootstrap.php';   // <- your admin helpers / login check (uncomment & adjust)

if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['csrf_proof'])) $_SESSION['csrf_proof'] = bin2hex(random_bytes(16));
$csrf = $_SESSION['csrf_proof'];

/* make sure the table exists (same schema as donate.php) */
$c = db();
if (!$c->connect_errno) {
  $c->query("CREATE TABLE IF NOT EXISTS donations (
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
}

const PROOF_STATUSES = ['pending' => 'Pending', 'verified' => 'Verified', 'rejected' => 'Rejected'];

/* ============================================================
   AJAX actions: change status / delete
   ============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  header('Content-Type: application/json; charset=utf-8');
  $out = function ($ok, $msg = '') { echo json_encode(['ok' => $ok, 'msg' => $msg]); exit; };

  if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) $out(false, 'Session expired. Refresh the page.');
  $id = (int)($_POST['id'] ?? 0);
  if ($id < 1 || $c->connect_errno) $out(false, 'Invalid request.');

  if (($_POST['action'] ?? '') === 'status') {
    $st = (string)($_POST['status'] ?? '');
    if (!isset(PROOF_STATUSES[$st])) $out(false, 'Invalid status.');
    $q = $c->prepare('UPDATE donations SET status=? WHERE id=?');
    $q->bind_param('si', $st, $id);
    $q->execute() ? $out(true) : $out(false, 'Could not update.');
  }

  if (($_POST['action'] ?? '') === 'delete') {
    $r = rows('SELECT screenshot FROM donations WHERE id=?', 'i', [$id]);
    $q = $c->prepare('DELETE FROM donations WHERE id=?');
    $q->bind_param('i', $id);
    if (!$q->execute()) $out(false, 'Could not delete.');
    if ($r) {
      $file = realpath(__DIR__ . '/../../' . $r[0]['screenshot']);
      $base = realpath(__DIR__ . '/../../uploads/donations');
      if ($file && $base && strpos($file, $base) === 0) @unlink($file);   /* only inside the donations folder */
    }
    $out(true);
  }
  $out(false, 'Unknown action.');
}

/* ============================================================
   Filters (used by both the table and the Excel export)
   ============================================================ */
$status = (string)($_GET['status'] ?? '');
if (!isset(PROOF_STATUSES[$status])) $status = '';
$search = trim((string)($_GET['q'] ?? ''));

$where = []; $types = ''; $params = [];
if ($status !== '') { $where[] = 'status=?'; $types .= 's'; $params[] = $status; }
if ($search !== '') {
  $where[] = '(donor_name LIKE ? OR phone LIKE ? OR email LIKE ? OR txn_id LIKE ? OR cause LIKE ?)';
  $types .= 'sssss'; $like = '%' . $search . '%';
  array_push($params, $like, $like, $like, $like, $like);
}
$sql = 'SELECT * FROM donations' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY created_at DESC, id DESC';
$list = rows($sql, $types, $params);

/* ============================================================
   EXCEL EXPORT  (?export=1) — real .xlsx, no library needed
   ============================================================ */
if (isset($_GET['export'])) {
  $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $siteUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . BASE_URL;

  $head = ['Ref', 'Donor Name', 'Mobile', 'Email', 'Cause', 'Amount (INR)', 'UPI Txn / UTR ID', 'Message', 'Status', 'Date', 'Screenshot Link'];
  $data = [];
  foreach ($list as $r) {
    $data[] = [
      'KY' . str_pad((string)$r['id'], 5, '0', STR_PAD_LEFT), $r['donor_name'], $r['phone'], $r['email'], $r['cause'],
      (float)$r['amount'], $r['txn_id'], $r['message'], ucfirst($r['status']),
      date('d M Y, h:i A', strtotime($r['created_at'])), $siteUrl . '/admin/' . $r['screenshot'],
    ];
  }

  $xe = function ($s) { return htmlspecialchars(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string)$s), ENT_XML1 | ENT_QUOTES, 'UTF-8'); };
  $colL = function ($i) { $s = ''; for ($i++; $i > 0; $i = intdiv($i - 1, 26)) $s = chr(65 + ($i - 1) % 26) . $s; return $s; };

  $widths = [10, 22, 14, 28, 24, 14, 22, 30, 12, 22, 60];
  $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
         . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><cols>';
  foreach ($widths as $i => $w) $sheet .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $w . '" customWidth="1"/>';
  $sheet .= '</cols><sheetData><row r="1">';
  foreach ($head as $i => $h) $sheet .= '<c r="' . $colL($i) . '1" s="1" t="inlineStr"><is><t>' . $xe($h) . '</t></is></c>';
  $sheet .= '</row>';
  foreach ($data as $n => $row) {
    $rn = $n + 2; $sheet .= '<row r="' . $rn . '">';
    foreach ($row as $i => $v) {
      $ref = $colL($i) . $rn;
      if (is_float($v)) $sheet .= '<c r="' . $ref . '" s="2"><v>' . $v . '</v></c>';
      else $sheet .= '<c r="' . $ref . '" t="inlineStr"><is><t xml:space="preserve">' . $xe($v) . '</t></is></c>';
    }
    $sheet .= '</row>';
  }
  $sheet .= '</sheetData></worksheet>';

  $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
    . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts>'
    . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF1E5BD8"/></patternFill></fill></fills>'
    . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
    . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
    . '<cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
    . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
    . '<xf numFmtId="4" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/></cellXfs></styleSheet>';

  $tmp = tempnam(sys_get_temp_dir(), 'don');
  $zip = class_exists('ZipArchive') ? new ZipArchive() : null;
  if ($zip && $zip->open($tmp, ZipArchive::OVERWRITE) === true) {
    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
    $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
    $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Donations" sheetId="1" r:id="rId1"/></sheets></workbook>');
    $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
    $zip->addFromString('xl/styles.xml', $styles);
    $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
    $zip->close();

    while (ob_get_level()) ob_end_clean();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="donations-' . date('Y-m-d') . '.xlsx"');
    header('Content-Length: ' . filesize($tmp));
    readfile($tmp); @unlink($tmp); exit;
  }

  /* fallback if ZipArchive is not enabled: CSV that opens in Excel */
  while (ob_get_level()) ob_end_clean();
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="donations-' . date('Y-m-d') . '.csv"');
  echo "\xEF\xBB\xBF"; $o = fopen('php://output', 'w');
  fputcsv($o, $head); foreach ($data as $row) fputcsv($o, $row); fclose($o); exit;
}

/* ============================================================
   Counts for the tabs + totals
   ============================================================ */
$counts = ['pending' => 0, 'verified' => 0, 'rejected' => 0];
foreach (rows('SELECT status, COUNT(*) c FROM donations GROUP BY status') as $r) if (isset($counts[$r['status']])) $counts[$r['status']] = (int)$r['c'];
$all = array_sum($counts);
$verifiedTotal = rows("SELECT COALESCE(SUM(amount),0) t FROM donations WHERE status='verified'")[0]['t'] ?? 0;

function proof_link($st, $q) { return '?' . http_build_query(array_filter(['status' => $st, 'q' => $q], 'strlen')); }

/* ---- 2) Admin header (sidebar/topbar). Uncomment & adjust to your include ---- */
$pageTitle = 'Donations';
// require __DIR__ . '/../includes/header.php';
?>
<style>
/* Same look as the Enquiries page: pill tabs, rounded card, soft table */
.pf{font-family:inherit;color:#1b2a4a}
.pf-top{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:18px}
.pf-top h1{margin:0;font-size:1.5rem}
.pf-total{background:#e3edff;color:#1e5bd8;font-weight:700;padding:9px 18px;border-radius:999px;font-size:.92rem}
.pf-tabs{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px}
.pf-tabs a{padding:11px 22px;border-radius:999px;background:#fff;border:1px solid #e2e8f5;color:#5b6684;font-weight:600;text-decoration:none}
.pf-tabs a span{opacity:.6;margin-left:4px}
.pf-tabs a.on{background:#2a5fe6;border-color:#2a5fe6;color:#fff}
.pf-card{background:#fff;border:1px solid #e8edf7;border-radius:22px;padding:26px 28px;box-shadow:0 6px 24px rgba(20,50,110,.05)}
.pf-tools{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:18px}
.pf-tools form{display:flex;gap:10px;flex-wrap:wrap}
.pf-tools input[type=text]{width:260px;max-width:100%;padding:12px 16px;border:1px solid #dfe6f4;border-radius:12px;font:inherit;background:#fff}
.pf-btn{display:inline-flex;align-items:center;gap:8px;padding:11px 20px;border:1px solid #dfe6f4;border-radius:12px;background:#fff;color:#1b2a4a;font:inherit;cursor:pointer;text-decoration:none}
.pf-btn:hover{background:#f4f7ff;border-color:#b7c7ec}
.pf-btn.xl{background:#117a3d;border-color:#117a3d;color:#fff;font-weight:600}
.pf-btn.xl:hover{background:#0e6632}
.pf-wrap{overflow-x:auto}
.pf table{width:100%;border-collapse:collapse;min-width:980px}
.pf th{text-align:left;font-size:.78rem;letter-spacing:.06em;text-transform:uppercase;color:#6b7694;padding:14px 12px;border-bottom:1px solid #e8edf7}
.pf td{padding:16px 12px;border-bottom:1px solid #eef1f8;vertical-align:middle;font-size:.95rem}
.pf tr:last-child td{border-bottom:0}
.pf .nm{color:#2a5fe6;font-weight:700;display:block}
.pf .sm{color:#6b7694;font-size:.85rem;line-height:1.5}
.pf .amt{font-weight:700;font-size:1.05rem}
.pf .ref{font-size:.78rem;color:#6b7694;letter-spacing:.04em}
.pf .shot{width:64px;height:64px;border-radius:12px;object-fit:cover;border:1px solid #dfe6f4;cursor:zoom-in;background:#f4f7ff;display:block}
.pf select{padding:10px 12px;border:1px solid #dfe6f4;border-radius:12px;font:inherit;background:#fff;cursor:pointer}
.pf select.s-pending{color:#b26a00;background:#fff6e5}
.pf select.s-verified{color:#117a3d;background:#e8f7ee}
.pf select.s-rejected{color:#c0392b;background:#fdeeee}
.pf .ic{width:40px;height:40px;border:1px solid #dfe6f4;border-radius:10px;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;color:#5b6684;font-size:1rem;margin:2px 0}
.pf .ic:hover{background:#f4f7ff}
.pf .ic.del:hover{background:#fdeeee;color:#c0392b;border-color:#f3c4c0}
.pf .acts{display:flex;flex-direction:column;gap:6px;align-items:flex-end}
.pf .none{text-align:center;padding:50px 10px;color:#6b7694}
#pfLb{position:fixed;inset:0;background:rgba(10,20,45,.85);display:none;align-items:center;justify-content:center;z-index:9999;padding:20px;cursor:zoom-out}
#pfLb img{max-width:100%;max-height:100%;border-radius:12px}
</style>

<div class="pf">
  <div class="pf-top">
    <h1>Donations</h1>
    <div class="pf-total">Verified total: ₹<?= number_format((float)$verifiedTotal, 2) ?></div>
  </div>

  <div class="pf-tabs">
    <a href="<?= e(proof_link('', $search)) ?>" class="<?= $status === '' ? 'on' : '' ?>">All <span><?= $all ?></span></a>
    <?php foreach (PROOF_STATUSES as $k => $lbl): ?>
      <a href="<?= e(proof_link($k, $search)) ?>" class="<?= $status === $k ? 'on' : '' ?>"><?= $lbl ?> <span><?= $counts[$k] ?></span></a>
    <?php endforeach; ?>
  </div>

  <div class="pf-card">
    <div class="pf-tools">
      <form method="get">
        <?php if ($status): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
        <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search name, phone, txn ID">
        <button class="pf-btn" type="submit">Search</button>
      </form>
      <a class="pf-btn xl" href="?<?= e(http_build_query(array_filter(['export' => 1, 'status' => $status, 'q' => $search], 'strlen'))) ?>">⬇ Download Excel</a>
    </div>

    <div class="pf-wrap">
      <table>
        <thead><tr>
          <th>Donor</th><th>Contact</th><th>Cause</th><th>Amount</th><th>Proof</th><th>Date</th><th>Status</th><th></th>
        </tr></thead>
        <tbody>
        <?php if (!$list): ?>
          <tr><td colspan="8" class="none">No donations found.</td></tr>
        <?php endif; ?>
        <?php foreach ($list as $r):
          $img = BASE_URL . '/admin/' . $r['screenshot'];   /* public_html/admin/uploads/donations/... */
          $ref = 'KY' . str_pad((string)$r['id'], 5, '0', STR_PAD_LEFT);
        ?>
          <tr data-id="<?= (int)$r['id'] ?>">
            <td>
              <span class="nm"><?= e($r['donor_name']) ?></span>
              <span class="ref"><?= e($ref) ?></span>
              <?php if ($r['message']): ?><div class="sm"><?= e($r['message']) ?></div><?php endif; ?>
            </td>
            <td>
              <?= e($r['phone']) ?>
              <?php if ($r['email']): ?><div class="sm"><?= e($r['email']) ?></div><?php endif; ?>
              <?php if ($r['txn_id']): ?><div class="sm">UTR: <?= e($r['txn_id']) ?></div><?php endif; ?>
            </td>
            <td><?= e($r['cause']) ?></td>
            <td class="amt">₹<?= number_format((float)$r['amount'], 2) ?></td>
            <td><img class="shot" src="<?= e($img) ?>" alt="Payment screenshot" loading="lazy" data-full="<?= e($img) ?>"></td>
            <td><?= e(date('d M Y,', strtotime($r['created_at']))) ?><br><?= e(date('h:i A', strtotime($r['created_at']))) ?></td>
            <td>
              <select class="st s-<?= e($r['status']) ?>">
                <?php foreach (PROOF_STATUSES as $k => $lbl): ?>
                  <option value="<?= $k ?>" <?= $r['status'] === $k ? 'selected' : '' ?>><?= $lbl ?></option>
                <?php endforeach; ?>
              </select>
            </td>
            <td><div class="acts">
              <a class="ic" href="<?= e($img) ?>" target="_blank" rel="noopener" title="Open screenshot">👁</a>
              <button class="ic del" type="button" title="Delete">🗑</button>
            </div></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div id="pfLb"><img alt=""></div>

<script>
(function () {
  var CSRF = <?= json_encode($csrf) ?>;
  var lb = document.getElementById('pfLb'), lbImg = lb.querySelector('img');

  function post(data) {
    var fd = new FormData(); fd.append('csrf', CSRF);
    for (var k in data) fd.append(k, data[k]);
    return fetch(location.pathname, { method: 'POST', body: fd, credentials: 'same-origin' }).then(function (r) { return r.json(); });
  }

  document.querySelectorAll('.pf .shot').forEach(function (i) {
    i.addEventListener('click', function () { lbImg.src = i.dataset.full; lb.style.display = 'flex'; });
  });
  lb.addEventListener('click', function () { lb.style.display = 'none'; lbImg.removeAttribute('src'); });

  document.querySelectorAll('.pf select.st').forEach(function (s) {
    var prev = s.value;
    s.addEventListener('change', function () {
      var id = s.closest('tr').dataset.id;
      post({ action: 'status', id: id, status: s.value }).then(function (d) {
        if (d.ok) { s.className = 'st s-' + s.value; prev = s.value; location.reload(); }
        else { alert(d.msg || 'Could not update.'); s.value = prev; }
      }).catch(function () { alert('Network error.'); s.value = prev; });
    });
  });

  document.querySelectorAll('.pf .del').forEach(function (b) {
    b.addEventListener('click', function () {
      if (!confirm('Delete this donation record and its screenshot? This cannot be undone.')) return;
      var tr = b.closest('tr');
      post({ action: 'delete', id: tr.dataset.id }).then(function (d) {
        if (d.ok) location.reload(); else alert(d.msg || 'Could not delete.');
      }).catch(function () { alert('Network error.'); });
    });
  });
})();
</script>
<?php // require __DIR__ . '/../includes/footer.php'; ?>