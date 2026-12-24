<?php
declare(strict_types=1);
require_once __DIR__ . '/api/config.php';

$pdo = db();
$specs = $pdo
    ? $pdo->query('SELECT slug, name, summary, detail FROM specialties ORDER BY id ASC')->fetchAll()
    : [];
$first = $specs[0] ?? ['name' => 'Nội tổng quát', 'detail' => ''];

page_start('Chuyên khoa – SnetMed', 'chuyen-khoa.php');
?>
<section class="section">
  <div class="container">
    <h1 class="section-title">Danh sách chuyên khoa</h1>
    <div class="filters" data-filter-group="spec-grid">
      <button class="filter-btn active" type="button" data-filter="all">Tất cả</button>
      <?php foreach ($specs as $s): ?>
        <button class="filter-btn" type="button" data-filter="<?= h($s['slug']) ?>"><?= h($s['name']) ?></button>
      <?php endforeach; ?>
    </div>
    <div class="grid-3" id="spec-grid">
      <?php foreach ($specs as $s): ?>
        <article class="card" data-category="<?= h($s['slug']) ?>">
          <div class="art-box"><?= art_svg(art_kind((string)$s['slug']), (string)$s['name']) ?></div>
          <div class="card-body">
            <h3 class="card-title"><?= h($s['name']) ?></h3>
            <p class="card-text"><?= h($s['summary']) ?></p>
            <div class="card-actions">
              <button class="btn btn-outline btn-sm" type="button" data-title="<?= h($s['name']) ?>" data-detail="<?= h($s['detail']) ?>">Xem chi tiết</button>
              <a class="btn btn-primary btn-sm" href="lien-he.php?chuyen-khoa=<?= urlencode($s['name']) ?>#dat-lich">Đặt lịch</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="section section-tint" id="specialty-detail">
  <div class="container">
    <h2 class="section-title">Thông tin chi tiết: <?= h($first['name']) ?></h2>
    <p class="card-text"><?= h($first['detail']) ?></p>
  </div>
</section>
<?php page_end(); ?>