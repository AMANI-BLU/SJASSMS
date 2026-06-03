<?php
/**
 * Image-backed inner page header.
 * Vars: $heroLabel, $heroTitle, $heroLead (optional), $heroImage (assets path),
 *       $heroSmall (bool), $heroContent (optional HTML instead of title block)
 */
$heroImage = $heroImage ?? 'images/campus_hero.jpg';
$heroSmall = !empty($heroSmall);
$heroLabel = $heroLabel ?? '';
$heroTitle = $heroTitle ?? '';
$heroLead = $heroLead ?? '';
$imgUrl = ASSETS_URL . '/' . ltrim($heroImage, '/');
?>
<section class="page-hero<?= $heroSmall ? ' page-hero-sm' : '' ?>">
  <div class="page-hero-bg" style="background-image: url('<?= e($imgUrl) ?>');"></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-inner">
    <?php if (!empty($heroContent)): ?>
      <?= $heroContent ?>
    <?php else: ?>
      <?php if ($heroLabel): ?>
        <span class="page-hero-label"><?= e($heroLabel) ?></span>
      <?php endif; ?>
      <?php if ($heroTitle): ?>
        <h1 class="page-hero-title"><?= e($heroTitle) ?></h1>
      <?php endif; ?>
      <?php if ($heroLead): ?>
        <p class="page-hero-lead"><?= e($heroLead) ?></p>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
