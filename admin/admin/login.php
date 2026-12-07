<?php
$PUBLIC_PAGE = true;
require __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) redirect('index.php');

$error = '';
if (is_post()) {
    csrf_check();
    $error = attempt_login(post('username'), $_POST['password'] ?? '');
    if (!$error) redirect('index.php');
}
?><!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Login · <?= e(SITE_NAME) ?> Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>?v=1">
</head><body>
<div class="login-wrap">
  <form class="login-card" method="post" autocomplete="off">
    <div class="brand-mark" style="background:var(--primary)">K</div>
    <h1><?= e(SITE_NAME) ?></h1>
    <p class="sub">Sign in to manage your website</p>
    <?php if ($error): ?><div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <div class="field"><label>Username</label><input type="text" name="username" required autofocus></div>
    <div class="field"><label>Password</label><input type="password" name="password" required></div>
    <button class="btn">Sign in</button>
  </form>
</div>
</body></html>
