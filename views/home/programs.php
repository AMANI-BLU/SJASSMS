<?php require VIEWS_PATH . '/partials/public/header.php'; ?>

<?php
$heroLabel = 'Academics';
$heroTitle = 'Academic Programs';
$heroLead = 'National curriculum pathways from Grade 9 through university entrance.';
$heroImage = 'images/class_thumb.jpg';
require VIEWS_PATH . '/partials/public/page-hero.php';
?>

<section class="programs-section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-3 col-md-6">
        <article class="program-card">
          <div class="program-img">
            <img src="<?= ASSETS_URL ?>/images/class_thumb.jpg" alt="Grade 9-10">
            <span class="program-badge">Grades 9–10</span>
          </div>
          <div class="program-body">
            <h3>General Cycle</h3>
            <p>Foundational subjects preparing students for streaming and the Grade 10 national exam (EGSECE).</p>
          </div>
        </article>
      </div>
      <div class="col-lg-3 col-md-6">
        <article class="program-card">
          <div class="program-img">
            <img src="<?= ASSETS_URL ?>/images/lab_facility.png" alt="Natural Science">
            <span class="program-badge">Grades 11–12</span>
          </div>
          <div class="program-body">
            <h3>Natural Science</h3>
            <p>Physics, Chemistry, Biology, Technical Mathematics, English, Civics, and ICT.</p>
          </div>
        </article>
      </div>
      <div class="col-lg-3 col-md-6">
        <article class="program-card">
          <div class="program-img">
            <img src="<?= ASSETS_URL ?>/images/library_thumb.png" alt="Social Science">
            <span class="program-badge">Grades 11–12</span>
          </div>
          <div class="program-body">
            <h3>Social Science</h3>
            <p>History, Geography, Economics, Mathematics, English, Civics, and ICT.</p>
          </div>
        </article>
      </div>
      <div class="col-lg-3 col-md-6">
        <article class="program-card">
          <div class="program-img">
            <img src="<?= ASSETS_URL ?>/images/lab_facility.png" alt="ICT">
            <span class="program-badge">All grades</span>
          </div>
          <div class="program-body">
            <h3>ICT &amp; Digital Skills</h3>
            <p>Computer literacy and practical technology through classes and the ICT club.</p>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<section id="student-life" class="student-life-section">
  <div class="container">
    <div class="row align-items-start g-5">
      <div class="col-lg-5">
        <span class="section-label">Student Life</span>
        <h2 class="section-title">More than classroom learning</h2>
        <p class="section-text">
          At <?= e($schoolNameShort) ?>, students grow through clubs, practical labs, and structured support for national exams—from Grade 10 (EGSECE) through Grade 12 (EHEEE).
        </p>
        <a href="<?= url('contact') ?>" class="btn btn-landing-primary">Ask about enrollment</a>
      </div>
      <div class="col-lg-7">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="life-card">
              <i class="fas fa-flask"></i>
              <h3>Science &amp; ICT clubs</h3>
              <p>Hands-on experiments, computer projects, and exhibitions open to the community.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="life-card">
              <i class="fas fa-futbol"></i>
              <h3>Sports &amp; activities</h3>
              <p>Football, athletics, and inter-school competitions that build teamwork and discipline.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="life-card">
              <i class="fas fa-leaf"></i>
              <h3>Environmental club</h3>
              <p>Tree planting, campus care, and awareness programs with local partners in Yabello.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="life-card">
              <i class="fas fa-book-open"></i>
              <h3>Library &amp; study support</h3>
              <p>Quiet reading space, reference books, and guided prep for streaming and national exams.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require VIEWS_PATH . '/partials/public/footer.php'; ?>
