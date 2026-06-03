<?php
$currentPage = $currentPage ?? '';
$schoolName = $schoolName ?? getSetting('school_name', 'Shalaka Jatan Ali Secondary School');
$schoolShort = $schoolNameShort ?? getSetting('school_name_short', 'SJASS');
$schoolAddress = $schoolAddress ?? getSetting('school_address', 'Yabello, Borana Zone, Oromia Region, Ethiopia');
$schoolPhone = $schoolPhone ?? getSetting('school_phone', '+251 46 661 0001');
$schoolEmail = $schoolEmail ?? getSetting('school_email', 'info@sjassms.edu.et');

$navActive = fn(string $page) => $currentPage === $page ? ' active' : '';
?>
<div class="top-bar d-none d-lg-block">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <div class="top-bar-info">
          <span><i class="fas fa-map-marker-alt me-2"></i><?= e($schoolAddress) ?></span>
          <span><i class="fas fa-envelope me-2"></i><?= e($schoolEmail) ?></span>
          <span><i class="fas fa-phone-alt me-2"></i><?= e($schoolPhone) ?></span>
        </div>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="<?= url('login') ?>" class="top-bar-login"><i class="fas fa-sign-in-alt me-2"></i>Portal Login</a>
      </div>
    </div>
  </div>
</div>

<nav class="navbar navbar-expand-lg navbar-landing sticky-top">
  <div class="container">
    <a class="navbar-brand" href="<?= url('/') ?>">
      <span class="brand-icon"><i class="fas fa-graduation-cap"></i></span>
      <span class="brand-text"><?= e($schoolShort) ?></span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-label="Toggle navigation">
      <i class="fas fa-bars"></i>
    </button>
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link<?= $navActive('home') ?>" href="<?= url('/') ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link<?= $navActive('about') ?>" href="<?= url('about') ?>">About</a></li>
        <li class="nav-item"><a class="nav-link<?= $navActive('programs') ?>" href="<?= url('programs') ?>">Programs</a></li>
        <li class="nav-item"><a class="nav-link<?= $navActive('news') ?>" href="<?= url('news') ?>">News</a></li>
        <li class="nav-item"><a class="nav-link<?= $navActive('contact') ?>" href="<?= url('contact') ?>">Contact</a></li>
        <li class="nav-item ms-lg-3">
          <a href="<?= url('login') ?>" class="btn btn-landing-primary">Sign In</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
