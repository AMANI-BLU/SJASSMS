<?php require VIEWS_PATH . '/partials/public/header.php'; ?>

<?php
$heroLabel = 'Contact';
$heroTitle = 'Get in touch';
$heroLead = 'Admissions, fees, transcripts, and general enquiries.';
$heroImage = 'images/library_thumb.png';
require VIEWS_PATH . '/partials/public/page-hero.php';
?>

<section class="contact-section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <h2 class="section-title">Visit or call us</h2>
        <p class="section-text">Reach the school office during working hours (Mon–Fri).</p>
        <div class="contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <div><strong>Address</strong><span><?= e($schoolAddress) ?></span></div>
        </div>
        <div class="contact-item">
          <i class="fas fa-phone-alt"></i>
          <div><strong>Phone</strong><span><?= e($schoolPhone) ?></span></div>
        </div>
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <div><strong>Email</strong><span><?= e($schoolEmail) ?></span></div>
        </div>
        <div class="contact-hours-box mt-4">
          <h4>Office hours</h4>
          <p>Monday – Friday<br>8:00 AM – 12:30 PM<br>2:00 PM – 5:00 PM</p>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="contact-card">
          <h3>Message the registrar</h3>
          <form onsubmit="event.preventDefault(); alert('Thank you. The school office will respond during working hours.'); this.reset();">
            <div class="row g-3">
              <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Your full name" required>
              </div>
              <div class="col-md-6">
                <input type="tel" class="form-control" placeholder="Phone number" required>
              </div>
              <div class="col-12">
                <input type="email" class="form-control" placeholder="Email (optional)">
              </div>
              <div class="col-12">
                <input type="text" class="form-control" placeholder="Subject" required>
              </div>
              <div class="col-12">
                <textarea class="form-control" rows="4" placeholder="Your message" required></textarea>
              </div>
            </div>
            <button type="submit" class="btn btn-landing-accent w-100 mt-4">Send message</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require VIEWS_PATH . '/partials/public/footer.php'; ?>
