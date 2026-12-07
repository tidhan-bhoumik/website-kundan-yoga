<?php
/** Common top section. Set $pageTitle, $active (menu key) and optional $useEditor before including. */
$pageTitle = $pageTitle ?? 'Dashboard';
$active    = $active ?? '';
$newEnq    = (int)db_val("SELECT COUNT(*) FROM enquiries WHERE status='new'");
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($pageTitle) ?> · <?= e(SITE_NAME) ?> Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<?php if (!empty($useEditor)): ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css">
<?php endif; ?>
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>?v=1">
</head>
<body>
<div class="app">
<?php include __DIR__ . '/sidebar.php'; ?>
<div class="main">
  <header class="topbar">
    <button class="menu-btn" id="menuBtn" aria-label="Menu"><i class="bi bi-list"></i></button>
    <h1><?= e($pageTitle) ?></h1>
    <div class="topbar-right">
      <a class="btn btn-ghost btn-sm" href="<?= e(SITE_URL ?: '/') ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View site</a>
      <a class="avatar" href="<?= url('profile.php') ?>" title="Profile"><?= e(strtoupper(substr($_SESSION['admin_user'] ?? 'A', 0, 1))) ?></a>
    </div>
  </header>
  <main class="content">
  <?= flash_render() ?>
