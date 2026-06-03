<?php require VIEWS_PATH . '/partials/public/header.php'; ?>

<?php
$heroLabel = 'School News';
$heroTitle = 'News & Announcements';
$heroLead = 'Official updates published by ' . $schoolNameShort . ' for the public.';
$heroImage = 'images/students_hallway.jpg';
require VIEWS_PATH . '/partials/public/page-hero.php';
?>

<section class="announcements-section pt-0">
  <div class="container">
    <?php if (empty($announcements)): ?>
      <div class="news-empty">
        <i class="fas fa-newspaper"></i>
        <h3>No announcements published yet</h3>
        <p>Staff can publish news to the website from the portal under <strong>Communication → Announcements</strong> and check <strong>Publish on public website</strong>.</p>
        <a href="<?= url('/') ?>" class="btn btn-landing-primary">Back to home</a>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($announcements as $ann): ?>
          <div class="col-lg-4 col-md-6">
            <article class="news-card news-card-list">
              <time class="news-date <?= ($ann['priority'] ?? '') === 'urgent' ? 'urgent' : '' ?>">
                <?= formatDate($ann['created_at'] ?? $ann['start_date']) ?>
              </time>
              <?php if (in_array($ann['priority'] ?? '', ['urgent', 'important'], true)): ?>
                <span class="news-priority-badge news-priority-<?= e($ann['priority']) ?>"><?= ucfirst($ann['priority']) ?></span>
              <?php endif; ?>
              <h3><a href="<?= url('news/' . (int)$ann['id']) ?>"><?= e($ann['title']) ?></a></h3>
              <p><?= e(truncate(strip_tags($ann['content'] ?? ''), 180)) ?></p>
              <div class="news-meta">
                <?php if (!empty($ann['author_name'])): ?>
                  <span><i class="fas fa-user me-1"></i><?= e($ann['author_name']) ?></span>
                <?php endif; ?>
                <span><i class="fas fa-eye me-1"></i><?= (int)($ann['views'] ?? 0) ?> views</span>
              </div>
              <a href="<?= url('news/' . (int)$ann['id']) ?>">Read full article <i class="fas fa-arrow-right ms-1"></i></a>
            </article>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if (($pagination['total_pages'] ?? 1) > 1): ?>
        <nav class="public-pagination mt-5" aria-label="News pages">
          <ul class="pagination justify-content-center">
            <?php
            $page = $pagination['current_page'];
            $totalPages = $pagination['total_pages'];
            if ($page > 1): ?>
              <li class="page-item"><a class="page-link" href="<?= url('news?page=' . ($page - 1)) ?>">Previous</a></li>
            <?php endif;
            for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
              <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="<?= url('news?page=' . $i) ?>"><?= $i ?></a>
              </li>
            <?php endfor;
            if ($page < $totalPages): ?>
              <li class="page-item"><a class="page-link" href="<?= url('news?page=' . ($page + 1)) ?>">Next</a></li>
            <?php endif; ?>
          </ul>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php require VIEWS_PATH . '/partials/public/footer.php'; ?>
