<?php
declare(strict_types=1);

$dbHost = '127.0.0.1';
$dbName = 'snetmed';
$dbUser = 'root';
$dbPass = '';

$pdo = null;
$dbError = null;

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (Throwable $e) {
    $dbError = $e->getMessage();
}

function db(): ?PDO
{
    global $pdo;
    return $pdo instanceof PDO ? $pdo : null;
}

function h(?string $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function art_kind(string $slugOrCat): string
{
    return match ($slugOrCat) {
        'noi-tong-quat' => 'noi',
        'ngoai-khoa'    => 'ngoai',
        'nhi-khoa'      => 'nhi',
        'san-phu-khoa'  => 'san',
        'tin', 'kien-thuc', 'thong-bao' => 'news',
        default         => 'noi',
    };
}

function art_svg(string $kind, string $label = ''): string
{
    $safeLabel = h($label);
    $icons = [
        'hero'  => '<circle cx="62" cy="54" r="24" fill="#fff" opacity=".92"/><path d="M24 116c6-22 24-34 38-34s32 12 38 34" fill="#fff" opacity=".92"/><rect x="128" y="34" width="66" height="66" rx="16" fill="#fff" opacity=".18"/><path d="M161 48v38M142 67h38" stroke="#fff" stroke-width="8" stroke-linecap="round"/>',
        'noi'   => '<path d="M56 38v28a26 26 0 0 0 52 0V38" fill="none" stroke="#0058c6" stroke-width="7" stroke-linecap="round"/><circle cx="136" cy="76" r="16" fill="#0d9488" opacity=".85"/><path d="M82 92v18a27 27 0 0 0 54 0V92" fill="none" stroke="#0e2954" stroke-width="6" stroke-linecap="round"/>',
        'ngoai' => '<rect x="44" y="42" width="132" height="68" rx="16" fill="#fff" opacity=".75"/><path d="M110 54v44M88 76h44" stroke="#0058c6" stroke-width="8" stroke-linecap="round"/>',
        'nhi'   => '<circle cx="110" cy="68" r="34" fill="#fff" opacity=".85"/><circle cx="98" cy="62" r="4" fill="#0e2954"/><circle cx="122" cy="62" r="4" fill="#0e2954"/><path d="M96 78q14 12 28 0" fill="none" stroke="#0d9488" stroke-width="5" stroke-linecap="round"/>',
        'san'   => '<path d="M110 108s-36-22-36-46a20 20 0 0 1 36-12 20 20 0 0 1 36 12c0 24-36 46-36 46z" fill="#0058c6" opacity=".85"/>',
        'news'  => '<rect x="52" y="34" width="116" height="82" rx="12" fill="#fff" opacity=".85"/><line x1="72" y1="58" x2="148" y2="58" stroke="#0058c6" stroke-width="6" stroke-linecap="round"/><line x1="72" y1="78" x2="132" y2="78" stroke="#0d9488" stroke-width="6" stroke-linecap="round"/><line x1="72" y1="96" x2="114" y2="96" stroke="#5a6b82" stroke-width="5" stroke-linecap="round"/>',
        'map'   => '<path d="M110 26c-22 0-38 16-38 37 0 28 38 61 38 61s38-33 38-61c0-21-16-37-38-37z" fill="#0058c6"/><circle cx="110" cy="62" r="13" fill="#fff"/>',
    ];
    $body = $icons[$kind] ?? $icons['noi'];

    return '<div class="svg-wrap" aria-label="' . $safeLabel . '">'
        . '<svg viewBox="0 0 220 140" role="img">' . $body . '</svg>'
        . ($safeLabel !== '' ? '<span class="svg-caption">' . $safeLabel . '</span>' : '')
        . '</div>';
}

function page_start(string $title, string $active): void
{
    header('Content-Type: text/html; charset=utf-8');
    $nav = [
        'index.php'       => 'Trang chủ',
        'gioi-thieu.php'  => 'Giới thiệu',
        'chuyen-khoa.php' => 'Chuyên khoa',
        'tin-tuc.php'     => 'Tin tức',
        'lien-he.php'     => 'Liên hệ',
    ];
    ?>
    <!doctype html>
    <html lang="vi">
    <head>
      <meta charset="utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
      <title><?= h($title) ?></title>
      <link rel="stylesheet" href="assets/css/style.css" />
    </head>
    <body>
      <header class="site-header">
        <div class="container header-inner">
          <a class="brand" href="index.php"><span class="brand-mark">+</span>SnetMed</a>
          <button class="nav-toggle" type="button" aria-label="Mở menu">☰</button>
          <nav class="nav">
            <?php foreach ($nav as $file => $label): ?>
              <a class="<?= $active === $file ? 'active' : '' ?>" href="<?= h($file) ?>"><?= h($label) ?></a>
            <?php endforeach; ?>
            <a class="btn btn-primary btn-sm" href="lien-he.php#dat-lich">Đặt lịch khám</a>
          </nav>
        </div>
      </header>
    <?php
}

function page_end(): void
{
    ?>
      <footer class="site-footer">
        <div class="container footer-grid">
          <div>
            <div class="brand" style="color:#fff;margin-bottom:8px"><span class="brand-mark">+</span>SnetMed</div>
            <p>Phòng khám đa khoa vì sức khỏe gia đình. © 2026 SnetMed — SNETTECH.</p>
          </div>
          <div>
            <h4>Khám phá</h4>
            <ul>
              <li><a href="index.php">Trang chủ</a></li>
              <li><a href="gioi-thieu.php">Giới thiệu</a></li>
              <li><a href="chuyen-khoa.php">Chuyên khoa</a></li>
              <li><a href="tin-tuc.php">Tin tức</a></li>
              <li><a href="lien-he.php">Liên hệ</a></li>
            </ul>
          </div>
          <div>
            <h4>Chuyên khoa</h4>
            <ul>
              <li><a href="chuyen-khoa.php">Nội tổng quát</a></li>
              <li><a href="chuyen-khoa.php">Ngoại khoa</a></li>
              <li><a href="chuyen-khoa.php">Nhi khoa</a></li>
              <li><a href="chuyen-khoa.php">Sản phụ khoa</a></li>
              <li><a href="chuyen-khoa.php">Tai Mũi Họng</a></li>
            </ul>
          </div>
          <div>
            <h4>Liên hệ</h4>
            <ul>
              <li>Tầng 1, V11-B09, Khu đô thị mới An Hưng, Phường Dương Nội, Hà Đông, Hà Nội</li>
              <li>Hotline: 0383.697.284</li>
              <li>Nhật Bản: 070-3850-5733 / 080-5685-6868</li>
              <li>vp.snettech@gmail.com</li>
              <li>https://snettech.com</li>
              <li>facebook.com/snettech</li>
            </ul>
          </div>
        </div>
      </footer>
      <script src="assets/js/main.js"></script>
    </body>
    </html>
    <?php
}