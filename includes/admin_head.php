<?php require_once __DIR__ . '/db.php'; need_admin(); $me = me();
$cur = basename($_SERVER['SCRIPT_NAME'], '.php');
$menu = ['index' => '📊 Tổng quan', 'products' => '📦 Sản phẩm', 'labs' => '🧪 Lab thực hành', 'users' => '👥 Thành viên', 'forum' => '💬 Diễn đàn', 'contacts' => '✉️ Liên hệ'];
$unread = (int)$db->query("SELECT COUNT(*) FROM contacts WHERE handled=0")->fetchColumn(); ?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Quản trị · <?= SITE_NAME ?></title>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= u('assets/style.css') ?>"></head><body class="admbody">
<div class="adm"><aside class="side">
  <a class="logo" href="<?= u('admin/index.php') ?>">📖 Ebook<b>World</b></a><small class="side-t">QUẢN TRỊ</small>
  <?php foreach ($menu as $hk => $hv): ?><a href="<?= u('admin/' . $hk . '.php') ?>" class="<?= $cur == $hk ? 'on' : '' ?>"><?= $hv ?><?= ($hk == 'contacts' && $unread) ? ' <span class="badge">' . $unread . '</span>' : '' ?></a><?php endforeach ?>
  <hr><a href="<?= u('index.php') ?>">↗ Xem website</a><a href="<?= u('auth/logout.php') ?>">⏻ Đăng xuất</a>
</aside><main class="main">
<div class="topbar"><span>Xin chào, <b><?= e($me['fullname']) ?></b></span><?= avatar($me['fullname'], 36) ?></div>
<?php show_flash() ?>
