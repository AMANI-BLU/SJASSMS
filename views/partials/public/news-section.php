<?php
/** @var array $latestAnnouncements */
$latestAnnouncements = $latestAnnouncements ?? [];
$sectionId = $sectionId ?? 'announcements';
$showViewAll = $showViewAll ?? true;
?>
<section id="<?= e($sectionId) ?>" class="announcements-section">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
      <div>
        <span class="section-label">School News</span>
        <h2 class="section-title mb-0">Latest announcements</h2>
        <p class="section-subtitle mb-0 mt-2">Updates from the school office in Yabello.</p>
      </div>
      <?php if ($showViewAll): ?>
        <a href="<?= url('news') ?>" class="btn btn-landing-primary">View all news</a>
      <?php endif; ?>
    </div>
    <div class="row g-4">
      <?php if (!empty($latestAnnouncements)): ?>
        <?php foreach ($latestAnnouncements as $ann): ?>
          <div class="col-lg-4 col-md-6">
            <article class="news-card">
              <time class="news-date <?= ($ann['priority'] ?? '') === 'urgent' ? 'urgent' : '' ?>">
                <?= formatDate($ann['created_at'] ?? $ann['start_date'] ?? null) ?>
              </time>
              <?php if (($ann['priority'] ?? '') === 'important'): ?>
                <span class="news-priority-badge">Important</span>
              <?php endif; ?>
              <h3><a href="<?= url('news/' . (int)$ann['id']) ?>"><?= e($ann['title']) ?></a></h3>
              <p><?= e(truncate(strip_tags($ann['content'] ?? ''), 140)) ?></p>
              <a href="<?= url('news/' . (int)$ann['id']) ?>">Read more <i class="fas fa-arrow-right ms-1"></i></a>
            </article>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="news-empty">
            <i class="fas fa-newspaper"></i>
            <h3>No public announcements yet</h3>
            <p>When staff publish news to the website, it will appear here. Check back soon or sign in to the portal for internal updates.</p>
            <?php if ($showViewAll): ?>
              <a href="<?= url('news') ?>" class="btn btn-landing-outline-dark">Go to news page</a>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
