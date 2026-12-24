<?php
declare(strict_types=1);
require_once __DIR__ . '/api/config.php';

$pdo = db();
$doctors = $pdo
    ? $pdo->query('SELECT d.full_name, d.degree, s.name AS spec FROM doctors d JOIN specialties s ON s.id = d.specialty_id ORDER BY d.id ASC')->fetchAll()
    : [];

page_start('Giới thiệu – SnetMed', 'gioi-thieu.php');
?>
<section class="hero">
  <div class="container hero-grid">
    <div>
      <h1>Giới thiệu SnetMed</h1>
      <p>Phòng khám đa khoa lấy người bệnh làm trung tâm, phối hợp liên chuyên khoa.</p>
      <a class="btn btn-primary" href="lien-he.php#dat-lich">Đặt lịch khám</a>
    </div>
    <div class="art-box mint"><?= art_svg('hero', 'SnetMed Clinic') ?></div>
  </div>
</section>
<section class="section">
  <div class="container">
    <h2 class="section-title">Đội ngũ bác sĩ</h2>
    <div class="grid-4">
      <?php foreach ($doctors as $d): ?>
        <div class="info-card"><strong><?= h($d['degree'] . ' ' . $d['full_name']) ?></strong><span class="card-text"><?= h($d['spec']) ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php page_end(); ?>