<?php
$menu = [
  'dashboard'    => ['Dashboard',      'grid-1x2',       'index.php'],
  'enquiries'    => ['Enquiries',      'chat-left-text', 'enquiries/'],
  'blogs'        => ['Blogs',          'journal-richtext','blogs/'],
  'programs'     => ['Programs',       'flower1',        'programs/'],
  'class_slots'  => ['Class Timings',  'clock',          'class_slots/'],
  'testimonials' => ['Testimonials',   'stars',          'testimonials/'],
  'gallery'      => ['Gallery',        'images',         'gallery/'],
  'youtube'      => ['YouTube Videos', 'youtube',        'gallery/youtube.php'],
  'proof'      => ['proof', 'coin',        'gallery/proof.php'],
];
?>
<aside class="sidebar" id="sidebar">
  <a class="brand" href="<?= url('index.php') ?>">
    <span class="brand-mark">K</span>
    <span><b><?= e(SITE_NAME) ?></b><small>Admin panel</small></span>
  </a>
  <nav>
    <?php foreach ($menu as $key => [$label, $icon, $href]): ?>
      <a class="nav-link <?= $active === $key ? 'active' : '' ?>" href="<?= url($href) ?>">
        <i class="bi bi-<?= $icon ?>"></i><span><?= e($label) ?></span>
        <?php if ($key === 'enquiries' && $newEnq): ?><em class="pill"><?= $newEnq ?></em><?php endif; ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="sidebar-foot">
    <a class="nav-link <?= $active === 'profile' ? 'active' : '' ?>" href="<?= url('profile.php') ?>"><i class="bi bi-person-gear"></i><span>Profile</span></a>
    <a class="nav-link" href="<?= url('logout.php') ?>"><i class="bi bi-box-arrow-left"></i><span>Logout</span></a>
  </div>
</aside>
<div class="scrim" id="scrim"></div>