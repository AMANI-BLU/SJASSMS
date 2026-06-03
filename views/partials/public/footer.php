<?php
$schoolName = $schoolName ?? getSetting('school_name', 'Shalaka Jatan Ali Secondary School');
$schoolShort = $schoolNameShort ?? getSetting('school_name_short', 'SJASS');
$schoolMotto = $schoolMotto ?? getSetting('school_motto', 'Excellence Through Knowledge');
?>
<footer class="landing-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="footer-brand">
          <i class="fas fa-graduation-cap"></i>
          <span><?= e($schoolShort) ?></span>
        </div>
        <p><?= e($schoolName) ?> — <?= e($schoolMotto) ?>. Serving secondary students in Yabello and the Borana Zone.</p>
      </div>
      <div class="col-lg-3 col-md-6">
        <h4>Quick links</h4>
        <ul class="footer-links">
          <li><a href="<?= url('about') ?>">About</a></li>
          <li><a href="<?= url('programs') ?>">Programs</a></li>
          <li><a href="<?= url('news') ?>">News</a></li>
          <li><a href="<?= url('contact') ?>">Contact</a></li>
          <li><a href="<?= url('login') ?>">Portal login</a></li>
        </ul>
      </div>
      <div class="col-lg-4 col-md-6">
        <h4>Office hours</h4>
        <p class="footer-hours">Monday – Friday<br>8:00 AM – 12:30 PM &amp; 2:00 PM – 5:00 PM<br><small class="text-muted">Ethiopian local time</small></p>
      </div>
    </div>
    <div class="footer-bottom">
      <small>&copy; <?= date('Y') ?> <?= e($schoolName) ?>. All rights reserved.</small>
    </div>
  </div>
</footer>
