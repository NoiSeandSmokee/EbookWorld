<?php
require_once __DIR__ . '/db.php';
$hcur = basename($_SERVER['SCRIPT_NAME'], '.php');
$hmap = ['product' => 'products', 'topic' => 'forum', 'forum_new' => 'forum'];
$act  = $hmap[$hcur] ?? $hcur;
$hmenu = ['index' => 'Trang chủ', 'products' => 'Máy đọc sách', 'labs' => 'Lab thực hành', 'forum' => 'Thảo luận', 'contact' => 'Liên hệ'];
$m    = me();
?>
<!DOCTYPE html>
<html lang="vi"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? SITE_NAME) ?> · <?= SITE_NAME ?></title>
<meta name="description" content="Ebook World – website giới thiệu, tư vấn máy đọc sách E-Ink và cộng đồng thảo luận cho người yêu sách.">
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📖</text></svg>">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= u('assets/style.css') ?>">
</head><body>
<header class="nav"><div class="wrap nav-in">
  <a class="logo" href="<?= u('index.php') ?>">📖 Ebook<b>World</b></a>
  <button class="burger" id="navbtn" aria-label="Menu">☰</button>
  <nav id="mainnav">
    <?php foreach ($hmenu as $hk => $hv): ?>
      <a href="<?= u($hk . '.php') ?>" class="<?= $act == $hk ? 'on' : '' ?>"><?= $hv ?></a>
    <?php endforeach ?>
  </nav>
  <div class="nav-r">
    <?php if ($m): ?>
      <details class="dd"><summary><?= avatar($m['fullname'], 34) ?><span><?= e($m['fullname']) ?></span></summary>
        <div class="dd-m">
          <a href="<?= u('profile.php') ?>">👤 Hồ sơ của tôi</a>
          <?php if ($m['role'] === 'admin'): ?><a href="<?= u('admin/index.php') ?>">⚙️ Khu vực quản trị</a><?php endif ?>
          <a href="<?= u('auth/logout.php') ?>">⏻ Đăng xuất</a>
        </div></details>
    <?php else: ?>
      <a class="btn sm out" href="<?= u('auth/login.php') ?>">Đăng nhập</a>
      <a class="btn sm" href="<?= u('auth/register.php') ?>">Đăng ký</a>
    <?php endif ?>
  </div>
</div></header>
<?php if (!empty($_SESSION['flash'])): ?><div class="wrap flashes"><?php show_flash() ?></div><?php endif ?>
