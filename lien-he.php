<?php
declare(strict_types=1);
require_once __DIR__ . '/api/config.php';

$pdo = db();
$specs = $pdo
    ? $pdo->query('SELECT name FROM specialties ORDER BY id ASC')->fetchAll()
    : [];

page_start('Liên hệ và đặt lịch – SnetMed', 'lien-he.php');
?>
<section class="section section-tint" id="dat-lich">
  <div class="container">
    <h1 class="section-title">Liên hệ và đặt lịch</h1>
    <div class="booking-grid">
      <form class="form-card" id="booking-form">
        <div class="form-grid">
          <div class="field"><label>Họ và tên</label><input name="fullname" required /></div>
          <div class="field"><label>Số điện thoại</label><input name="phone" required /></div>
          <div class="field"><label>Email</label><input name="email" type="email" /></div>
          <div class="field"><label>Chuyên khoa</label><select name="specialty" id="specialty-select"><option value="">Chọn chuyên khoa</option><?php foreach ($specs as $s): ?><option value="<?= h($s['name']) ?>"><?= h($s['name']) ?></option><?php endforeach; ?></select></div>
          <div class="field"><label>Ngày khám</label><input name="date" type="date" /></div>
          <div class="field"><label>Giờ khám</label><select name="time"><option>Chọn giờ</option><option>08:00</option><option>09:30</option><option>14:00</option><option>16:00</option></select></div>
        </div>
        <div class="field"><label>Ghi chú</label><textarea name="note" rows="3"></textarea></div>
        <button class="btn btn-primary" type="submit" style="width:100%">Xác nhận đặt lịch</button>
        <p class="card-text" id="booking-status" style="margin-top:10px"></p>
      </form>
      <div class="map-mock">
        <div>
          <?= art_svg('map') ?>
          <strong>Văn phòng đại diện Snettech tại Việt Nam</strong>
          <p class="card-text">Tầng 1, V11-B09, Khu đô thị mới An Hưng, Phường Dương Nội, Hà Đông, Hà Nội</p>
          <p class="card-text">Hotline: 0383.697.284 · JP: 070-3850-5733 / 080-5685-6868</p>
          <p class="card-text">vp.snettech@gmail.com · https://snettech.com · facebook.com/snettech</p>
        </div>
      </div>
    </div>
  </div>
</section>
<?php page_end(); ?>