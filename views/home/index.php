<?php require VIEWS_PATH . '/partials/public/header.php'; ?>

<header class="hero-section">
  <div class="hero-bg" style="background-image: url('<?= ASSETS_URL ?>/images/campus_hero.png');"></div>
  <div class="hero-overlay"></div>
  <div class="container position-relative">
    <div class="row align-items-center min-vh-hero">
      <div class="col-lg-7 text-white">
        <p class="hero-eyebrow">Yabello · Borana Zone · Grades 9–12</p>
        <h1 class="hero-title"><?= e($schoolName) ?></h1>
        <p class="hero-motto"><em><?= e($schoolMotto) ?></em></p>
        <p class="hero-desc">
          A community secondary day school in Yabello, preparing students for national exams and university—with a digital portal for families and staff.
        </p>
        <div class="hero-actions">
          <a href="<?= url('login') ?>" class="btn btn-landing-accent">Open School Portal</a>
          <a href="<?= url('about') ?>" class="btn btn-landing-outline">About Our School</a>
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-block text-center">
        <img src="<?= ASSETS_URL ?>/images/student_hero.png" alt="Students at <?= e($schoolNameShort) ?>" class="hero-student-img">
      </div>
    </div>
  </div>
</header>

<section class="stats-strip">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-value"><?= number_format((int)$studentCount) ?>+</div>
          <div class="stat-label">Active Students</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-value"><?= number_format((int)$teacherCount) ?>+</div>
          <div class="stat-label">Teachers &amp; Staff</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-value"><?= number_format((int)$classCount) ?>+</div>
          <div class="stat-label">Classes &amp; Sections</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="highlights-section">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="highlight-card">
          <div class="highlight-icon"><i class="fas fa-book-reader"></i></div>
          <h3>National Curriculum</h3>
          <p>Grades 9–10 general cycle and Grades 11–12 preparatory streams with EGSECE and EHEEE preparation.</p>
          <a href="<?= url('programs') ?>" class="highlight-link">View programs <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="highlight-card">
          <div class="highlight-icon"><i class="fas fa-flask"></i></div>
          <h3>Science &amp; ICT Labs</h3>
          <p>Hands-on science and computer literacy for all streams.</p>
          <a href="<?= url('programs') ?>" class="highlight-link">Learn more <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="highlight-card">
          <div class="highlight-icon"><i class="fas fa-laptop"></i></div>
          <h3>School Portal</h3>
          <p>Students, parents, and teachers access grades, attendance, fees, and announcements online.</p>
          <a href="<?= url('login') ?>" class="highlight-link">Sign in <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$latestAnnouncements = $latestAnnouncements ?? [];
require VIEWS_PATH . '/partials/public/news-section.php';
?>

<section class="cta-section">
  <div class="container text-center">
    <h2 class="section-title text-white mb-3">Ready to get started?</h2>
    <p class="text-white-50 mb-4 mx-auto" style="max-width: 520px;">Visit our campus in Yabello, explore academic programs, or sign in to the school portal.</p>
    <div class="d-flex flex-wrap justify-content-center gap-3">
      <a href="<?= url('contact') ?>" class="btn btn-landing-accent">Contact the school</a>
      <a href="<?= url('login') ?>" class="btn btn-landing-outline">Portal login</a>
    </div>
  </div>
</section>

<?php require VIEWS_PATH . '/partials/public/footer.php'; ?>
