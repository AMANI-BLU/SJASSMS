<?php require VIEWS_PATH . '/partials/public/header.php'; ?>

<?php
$heroLabel = 'About Us';
$heroTitle = $schoolName;
$heroLead = $schoolMotto;
$heroImage = 'images/campus_hero.png';
require VIEWS_PATH . '/partials/public/page-hero.php';
?>

<section class="about-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <h2 class="section-title">Rooted in Yabello, focused on your child’s future</h2>
        <p class="section-text">
          <?= e($schoolName) ?> (<?= e($schoolNameShort) ?>) is a local secondary day school serving families in Yabello and the surrounding Borana Zone. We follow Ethiopia’s national curriculum from Grade 9 through Grade 12.
        </p>
        <p class="section-text">
          The general cycle (Grades 9–10) builds strong foundations before the EGSECE. The preparatory cycle (Grades 11–12) offers Natural Science and Social Science streams toward the EHEEE and university entrance.
        </p>
        <ul class="about-list">
          <li><i class="fas fa-check-circle"></i> Day school — students attend from home in Yabello and nearby kebeles</li>
          <li><i class="fas fa-check-circle"></i> Qualified teachers and support staff from the local community</li>
          <li><i class="fas fa-check-circle"></i> Clubs in ICT, science, mathematics, environment, and sports</li>
          <li><i class="fas fa-check-circle"></i> Digital portal for grades, attendance, fees, and announcements</li>
        </ul>
      </div>
      <div class="col-lg-6">
        <div class="about-image-wrap">
          <img src="<?= ASSETS_URL ?>/images/students_hallway.jpg" alt="Students on campus" class="img-fluid">
          <div class="about-badge">
            <strong>Yabello</strong>
            <span>Borana Zone, Oromia</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="faq-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">FAQ</span>
      <h2 class="section-title">Common questions</h2>
    </div>
    <div class="row">
      <div class="col-lg-8 mx-auto">
        <div class="faq-item">
          <button type="button" class="faq-question" onclick="toggleFaq(this)">
            <span>Where is the school located?</span>
            <i class="fas fa-chevron-down faq-icon"></i>
          </button>
          <div class="faq-answer"><?= e($schoolName) ?> is in <?= e($schoolAddress) ?>. It is a day school; students return home after classes.</div>
        </div>
        <div class="faq-item">
          <button type="button" class="faq-question" onclick="toggleFaq(this)">
            <span>Which streams are offered in Grades 11 and 12?</span>
            <i class="fas fa-chevron-down faq-icon"></i>
          </button>
          <div class="faq-answer">Natural Science and Social Science streams under the national preparatory curriculum, leading to the Grade 12 (EHEEE) examination.</div>
        </div>
        <div class="faq-item">
          <button type="button" class="faq-question" onclick="toggleFaq(this)">
            <span>Does the school provide transport or boarding?</span>
            <i class="fas fa-chevron-down faq-icon"></i>
          </button>
          <div class="faq-answer">No. We are a local day school. Families arrange transport within Yabello. There is no boarding hostel on campus.</div>
        </div>
        <div class="faq-item">
          <button type="button" class="faq-question" onclick="toggleFaq(this)">
            <span>How do parents get portal access?</span>
            <i class="fas fa-chevron-down faq-icon"></i>
          </button>
          <div class="faq-answer">Login details are issued at enrollment. Visit the school office in Yabello for password help or guardian account linking.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require VIEWS_PATH . '/partials/public/footer.php'; ?>
<script>
function toggleFaq(element) {
  const item = element.closest('.faq-item');
  const wasOpen = item.classList.contains('open');
  document.querySelectorAll('.faq-item').forEach(el => el.classList.remove('open'));
  if (!wasOpen) item.classList.add('open');
}
</script>
