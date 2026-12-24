<?php
declare(strict_types=1);
require_once __DIR__ . '/api/config.php';

$pdo = db();
$specs = $doctors = $news = $allSpec = [];
if ($pdo) {
    $specs   = $pdo->query('SELECT slug, name, summary FROM specialties ORDER BY id ASC LIMIT 4')->fetchAll();
    $doctors = $pdo->query('SELECT d.full_name, d.degree, s.name AS spec FROM doctors d JOIN specialties s ON s.id = d.specialty_id ORDER BY d.id ASC LIMIT 4')->fetchAll();
    $news    = $pdo->query('SELECT title, category, published_date, excerpt FROM news_posts ORDER BY published_date DESC LIMIT 3')->fetchAll();
    $allSpec = $pdo->query('SELECT name FROM specialties ORDER BY id ASC')->fetchAll();
}

page_start('SnetMed – Phòng khám đa khoa gia đình', 'index.php');
?>
<section class="hero">
  <div class="container hero-grid">
    <div>
      <h1>Chăm sóc sức khỏe cho cả gia đình</h1>
      <p>Phòng khám đa khoa SnetMed: 7 chuyên khoa, quy trình rõ ràng và đội ngũ tận tâm.</p>
      <a class="btn btn-primary" href="lien-he.php#dat-lich">Đặt lịch khám</a>
    </div>
    <div class="art-box mint"><?= art_svg('hero', 'Đội ngũ y bác sĩ SnetMed') ?></div>
  </div>
</section>

<section class="section section-tint">
  <div class="container">
    <h2 class="section-title">Chuyên khoa nổi bật</h2>
    <div class="grid-4">
      <?php foreach ($specs as $s): ?>
        <article class="card">
          <div class="art-box"><?= art_svg(art_kind((string)$s['slug']), (string)$s['name']) ?></div>
          <div class="card-body"><h3 class="card-title"><?= h($s['name']) ?></h3><p class="card-text"><?= h($s['summary']) ?></p></div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 class="section-title">Bác sĩ tiêu biểu</h2>
    <div class="grid-4">
      <?php foreach ($doctors as $d): ?>
        <div class="info-card"><strong><?= h($d['degree'] . ' ' . $d['full_name']) ?></strong><span class="card-text"><?= h($d['spec']) ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-tint">
  <div class="container">
    <h2 class="section-title">Tin sức khỏe mới nhất</h2>
    <div class="grid-3">
      <?php foreach ($news as $n): ?>
        <article class="card">
          <div class="art-box"><?= art_svg(art_kind((string)$n['category']), (string)$n['category']) ?></div>
          <div class="card-body"><h3 class="card-title"><?= h($n['title']) ?></h3><p class="card-text"><?= h($n['published_date']) ?> — <?= h($n['excerpt']) ?></p></div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="dat-lich">
  <div class="container">
    <h2 class="section-title">Đặt lịch khám</h2>
    <form class="form-card" id="booking-form">
      <div class="form-grid">
        <div class="field"><label>Họ và tên</label><input name="fullname" required /></div>
        <div class="field"><label>Số điện thoại</label><input name="phone" required /></div>
        <div class="field"><label>Email</label><input name="email" type="email" /></div>
        <div class="field"><label>Chuyên khoa</label><select name="specialty" id="specialty-select"><option value="">Chọn chuyên khoa</option><?php foreach ($allSpec as $s): ?><option value="<?= h($s['name']) ?>"><?= h($s['name']) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label>Ngày khám</label><input name="date" type="date" /></div>
        <div class="field"><label>Giờ khám</label><select name="time"><option>Chọn giờ</option><option>08:00</option><option>09:30</option><option>14:00</option><option>16:00</option></select></div>
      </div>
      <div class="field"><label>Ghi chú</label><textarea name="note" rows="3"></textarea></div>
      <button class="btn btn-primary" type="submit" style="width:100%">Xác nhận đặt lịch</button>
      <p class="card-text" id="booking-status" style="margin-top:10px"></p>
    </form>
  </div>
</section>
<?php page_end(); ?>