<?php
/**
 * Compact page hero with breadcrumb.
 *
 * Usage (on any page, after config + header):
 *   require_once 'includes/page-hero.php';
 *   page_hero('Blog', [['Home', url('')], ['Blog']], 'Optional one-line subtitle');
 *
 * Each crumb is [label, link]. The last crumb is the current page (no link needed).
 * Background colour of the section below the hero: set --kyh-next (default white).
 */
function page_hero(string $title, array $crumbs, string $sub = ''): void
{
    static $cssDone = false;
    $esc = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); };

    if (!$cssDone) { $cssDone = true; ?>
<style>
.kyhero{height:auto!important;min-height:0!important;max-height:none!important;margin:0;display:block;--kyh-blue:#1f5fd6;--kyh-navy:#0f2747;--kyh-mute:#566784;
  position:relative;overflow:hidden;padding:16px 0 70px;
  background:linear-gradient(135deg,#e3eeff 0%,#f1f6ff 55%,#fbfdff 100%)}
.kyhero::before{content:"";position:absolute;right:-90px;top:-110px;width:380px;height:380px;border-radius:50%;
  background:radial-gradient(circle,rgba(31,95,214,.16) 0%,rgba(31,95,214,0) 70%);pointer-events:none}
.kyh-wave{position:absolute;left:0;bottom:-1px;width:100%;height:14px;display:block;fill:var(--kyh-next,#fff);pointer-events:none}
.kyhero .wrap{height:auto!important;min-height:0!important;margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:0;position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:10px 24px;flex-wrap:wrap}
.kyh-text{min-width:0}
.kyhero h1{margin:0;color:var(--kyh-navy);font-size:clamp(22px,3vw,28px);line-height:1.2;font-weight:700;letter-spacing:-.01em}
.kyh-sub{margin:4px 0 0;max-width:520px;color:var(--kyh-mute);font-size:14px;line-height:1.55}
.kyh-crumbs{list-style:none;margin:0;padding:7px 14px;display:flex;flex-wrap:wrap;align-items:center;
  background:#fff;border:1px solid #d5e2f6;border-radius:10px;box-shadow:0 2px 10px rgba(15,39,71,.06);
  font-size:14px;line-height:1.2}
.kyh-crumbs li{display:flex;align-items:center}
.kyh-crumbs a{display:inline-flex;align-items:center;gap:6px;color:var(--kyh-mute);text-decoration:none;transition:color .15s}
.kyh-crumbs a:hover{color:var(--kyh-blue)}
.kyh-crumbs a:focus-visible{outline:2px solid var(--kyh-blue);outline-offset:3px;border-radius:4px}
.kyh-crumbs svg{width:16px;height:16px;flex:none}
.kyh-crumbs li+li::before{content:"";width:5px;height:5px;margin:0 11px;border-top:1.5px solid #9db3d6;border-right:1.5px solid #9db3d6;transform:rotate(45deg)}
.kyh-crumbs [aria-current]{color:var(--kyh-blue);font-weight:600}
@media (max-width:640px){
  .kyhero{padding:14px 0 22px}
  .kyhero .wrap{flex-direction:column-reverse;align-items:flex-start}
  .kyh-crumbs{font-size:13px;padding:6px 11px}
}
</style>
<?php } ?>
<section class="kyhero">
  <div class="wrap">
    <div class="kyh-text">
      <h1><?= $esc($title) ?></h1>
      <?php if ($sub !== ''): ?><p class="kyh-sub"><?= $esc($sub) ?></p><?php endif; ?>
    </div>
    <nav aria-label="Breadcrumb">
      <ol class="kyh-crumbs">
        <?php foreach ($crumbs as $i => $c):
          $last = ($i === count($crumbs) - 1);
          $label = $esc($c[0]); ?>
          <li>
            <?php if (!$last && !empty($c[1])): ?>
              <a href="<?= $esc($c[1]) ?>"><?php if ($i === 0): ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5"/><path d="M5 10v10h14V10"/></svg><?php endif; ?><?= $label ?></a>
            <?php else: ?>
              <span aria-current="page"><?= $label ?></span>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ol>
    </nav>
  </div>
  <svg class="kyh-wave" viewBox="0 0 1440 34" preserveAspectRatio="none" aria-hidden="true"><path d="M0 34V14C180 -2 360 -2 540 12s360 20 540 6 270-14 360-10v26z"/></svg>
</section>
<?php } ?>