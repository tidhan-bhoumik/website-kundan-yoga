<?php
/** Shared helpers used by every module. */

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return ADMIN_URL . '/' . ltrim($path, '/'); }
function asset(string $path): string { return ADMIN_URL . '/assets/' . ltrim($path, '/'); }
function img_url(?string $p): string { return $p ? SITE_URL . '/' . ltrim($p, '/') : ''; }
function redirect(string $path): void { header('Location: ' . url($path)); exit; }

/* ---- Flash messages ---- */
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function flash_render(): string {
    $out = '';
    foreach ($_SESSION['flash'] ?? [] as [$t, $m]) {
        $out .= '<div class="alert alert-' . e($t) . '" data-autoclose><i class="bi bi-' .
                ($t === 'success' ? 'check-circle' : 'exclamation-circle') . '"></i> ' . e($m) . '</div>';
    }
    unset($_SESSION['flash']);
    return $out;
}

/* ---- CSRF ---- */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf'] ?? '')) {
        http_response_code(419); exit('Session expired. Go back, refresh and try again.');
    }
}
function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function post(string $k, $default = ''): string { return trim((string)($_POST[$k] ?? $default)); }

/* ---- Slugs ---- */
function slugify(string $s): string {
    $s = strtolower(trim($s));
    $s = preg_replace('/[^\p{L}\p{N}]+/u', '-', $s);
    return trim($s, '-') ?: 'post';
}
function unique_slug(string $table, string $slug, int $ignoreId = 0): string {
    $base = $slug; $i = 2;
    while (db_val("SELECT id FROM `$table` WHERE slug=? AND id<>?", [$slug, $ignoreId])) {
        $slug = $base . '-' . $i++;
    }
    return $slug;
}

/* ---- Image uploads ---- */
function save_uploaded_image(array $f, string $folder): string {
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload failed (code ' . $f['error'] . ').');
    if ($f['size'] > MAX_UPLOAD_MB * 1048576) throw new RuntimeException('Image must be under ' . MAX_UPLOAD_MB . ' MB.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime] ?? null;
    if (!$ext) throw new RuntimeException('Only JPG, PNG, WEBP or GIF images are allowed.');
    $dir = UPLOAD_DIR . '/' . $folder;
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) throw new RuntimeException('Cannot create upload folder.');
    $name = date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], "$dir/$name")) throw new RuntimeException('Could not save the image.');
    return UPLOAD_REL . '/' . $folder . '/' . $name;
}
/** Single-file field helper. Returns new path, or $old when nothing uploaded. */
function upload_image(string $field, string $folder, ?string $old = null): ?string {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return $old;
    $new = save_uploaded_image($_FILES[$field], $folder);
    if ($old) delete_file($old);
    return $new;
}
function delete_file(?string $rel): void {
    if (!$rel || strpos($rel, UPLOAD_REL . '/') !== 0) return;
    $full = realpath(dirname(UPLOAD_DIR) . '/' . $rel);
    $root = realpath(UPLOAD_DIR);
    if ($full && $root && strpos($full, $root) === 0 && is_file($full)) @unlink($full);
}

/* ---- Pagination ---- */
function paginate(int $total, int $per = PER_PAGE): array {
    $pages = max(1, (int)ceil($total / $per));
    $page = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
    return ['page' => $page, 'pages' => $pages, 'per' => $per, 'offset' => ($page - 1) * $per, 'total' => $total];
}
function pager(array $p): string {
    if ($p['pages'] < 2) return '';
    $q = $_GET; $out = '<nav class="pager">';
    for ($i = 1; $i <= $p['pages']; $i++) {
        $q['page'] = $i;
        $out .= '<a class="' . ($i === $p['page'] ? 'on' : '') . '" href="?' . e(http_build_query($q)) . '">' . $i . '</a>';
    }
    return $out . '</nav>';
}

/* ---- UI bits ---- */
function badge(string $status): string {
    $map = ['published' => 'green', 'active' => 'green', 'closed' => 'grey', 'draft' => 'amber',
            'inactive' => 'grey', 'new' => 'blue', 'contacted' => 'amber'];
    return '<span class="badge badge-' . ($map[$status] ?? 'grey') . '">' . e(ucfirst($status)) . '</span>';
}
function stars(int $n): string {
    $n = max(0, min(5, $n));
    return '<span class="stars">' . str_repeat('★', $n) . '<i>' . str_repeat('★', 5 - $n) . '</i></span>';
}
function fmt_date(?string $d, string $f = 'd M Y'): string { return $d ? date($f, strtotime($d)) : '—'; }
function selected($a, $b): string { return (string)$a === (string)$b ? ' selected' : ''; }
function old(array $row, string $k, $d = ''): string { return e($_POST[$k] ?? $row[$k] ?? $d); }

/** Small POST button (delete / toggle) with CSRF. */
function action_form(string $action, int $id, string $icon, string $title, string $cls = '', string $confirm = ''): string {
    return '<form method="post" class="inline"' . ($confirm ? ' data-confirm="' . e($confirm) . '"' : '') . '>' .
           csrf_field() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="action" value="' . e($action) . '">' .
           '<button class="icon-btn ' . e($cls) . '" title="' . e($title) . '"><i class="bi bi-' . e($icon) . '"></i></button></form>';
}
