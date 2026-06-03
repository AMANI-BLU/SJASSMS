<?php require VIEWS_PATH . '/partials/public/header.php'; ?>

<?php
ob_start();
?>
    <a href="<?= url('news') ?>" class="breadcrumb-back"><i class="fas fa-arrow-left me-2"></i>All news</a>
    <?php if (($article['priority'] ?? '') === 'urgent'): ?>
      <span class="article-priority urgent">Urgent</span>
    <?php elseif (($article['priority'] ?? '') === 'important'): ?>
      <span class="article-priority important">Important</span>
    <?php endif; ?>
    <h1 class="page-hero-title"><?= e($article['title']) ?></h1>
    <p class="article-meta">
      <time datetime="<?= e($article['created_at'] ?? '') ?>"><?= formatDate($article['created_at'] ?? $article['start_date'], 'd F Y') ?></time>
      <?php if (!empty($article['author_name'])): ?>
        &nbsp;·&nbsp;<span><?= e($article['author_name']) ?></span>
      <?php endif; ?>
      &nbsp;·&nbsp;<span><?= (int)($article['views'] ?? 0) ?> views</span>
    </p>
<?php
$heroContent = ob_get_clean();
$heroImage = 'images/campus_hero.jpg';
$heroSmall = true;
require VIEWS_PATH . '/partials/public/page-hero.php';
?>

<section class="article-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <article class="article-body">
          <?= nl2br(e($article['content'])) ?>
        </article>
        <div class="article-footer-note text-muted small mt-4">
          Published <?= formatDate($article['start_date']) ?> — valid until <?= formatDate($article['end_date']) ?>.
          For portal-only updates, <a href="<?= url('login') ?>">sign in here</a>.
        </div>
      </div>
    </div>

    <?php if (!empty($recentNews)): ?>
      <div class="mt-5 pt-5 border-top">
        <h2 class="section-title h4 mb-4">More news</h2>
        <div class="row g-4">
          <?php foreach (array_slice($recentNews, 0, 3) as $ann): ?>
            <div class="col-md-4">
              <article class="news-card">
                <time class="news-date"><?= formatDate($ann['created_at'] ?? $ann['start_date']) ?></time>
                <h3><a href="<?= url('news/' . (int)$ann['id']) ?>"><?= e($ann['title']) ?></a></h3>
                <p><?= e(truncate(strip_tags($ann['content'] ?? ''), 100)) ?></p>
                <a href="<?= url('news/' . (int)$ann['id']) ?>">Read more</a>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require VIEWS_PATH . '/partials/public/footer.php'; ?>
