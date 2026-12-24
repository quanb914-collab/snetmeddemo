<?php
declare(strict_types=1);
require_once __DIR__ . '/api/config.php';

$pdo = db();
$posts = $pdo
    ? $pdo->query('SELECT category, title, published_date, excerpt, content FROM news_posts ORDER BY published_date DESC')->fetchAll()
    : [];
$top = $posts[0] ?? null;

page_start('Tin tức y tế – SnetMed', 'tin-tuc.php');
?>
<?php if ($top): ?>
<section class="section section-tint">
  <div class="container hero-grid">
    <div class="art-box mint"><?= art_svg('news', 'Bài viết nổi bật') ?></div>
    <div>
      <h1 class="section-title"><?= h($top['title']) ?></h1>
      <p class="card-text"><?= h($top['published_date']) ?> — <?= h($top['content']) ?></p>
    </div>
  </div>
</section>
<?php endif; ?>
<section class="section">
  <div class="container">
    <h2 class="section-title">Tin tức y tế</h2>
    <div class="filters" data-filter-group="news-grid">
      <button class="filter-btn active" type="button" data-filter="all">Tất cả</button>
      <button class="filter-btn" type="button" data-filter="tin">Tin y tế</button>
      <button class="filter-btn" type="button" data-filter="kien-thuc">Kiến thức</button>
      <button class="filter-btn" type="button" data-filter="thong-bao">Thông báo</button>
    </div>
    <div class="grid-3" id="news-grid">
      <?php foreach ($posts as $p): ?>
        <article class="card" data-category="<?= h($p['category']) ?>">
          <div class="art-box"><?= art_svg(art_kind((string)$p['category']), (string)$p['category']) ?></div>
          <div class="card-body"><h3 class="card-title"><?= h($p['title']) ?></h3><p class="card-text"><?= h($p['published_date']) ?> — <?= h($p['excerpt']) ?></p></div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php page_end(); ?>