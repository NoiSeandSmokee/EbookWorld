<?php require 'includes/db.php'; need_login(); $me = me(); $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { chk();
    if (($_POST['a'] ?? '') === 'info') {
        $fn = trim($_POST['fullname'] ?? ''); $em = trim($_POST['email'] ?? ''); $bio = trim($_POST['bio'] ?? '');
        $dup = $db->prepare("SELECT COUNT(*) FROM users WHERE email=? AND id<>?"); $dup->execute([$em, $me['id']]);
        if (mb_strlen($fn) < 2 || mb_strlen($fn) > 50) $err = 'Họ tên phải từ 2 đến 50 ký tự.';
        elseif (!filter_var($em, FILTER_VALIDATE_EMAIL)) $err = 'Email không hợp lệ.';
        elseif ($dup->fetchColumn()) $err = 'Email đã được dùng bởi tài khoản khác.';
        elseif (mb_strlen($bio) > 300) $err = 'Giới thiệu tối đa 300 ký tự.';
        else { $db->prepare("UPDATE users SET fullname=?,email=?,bio=? WHERE id=?")->execute([$fn, $em, $bio, $me['id']]); flash('Đã cập nhật hồ sơ.'); redirect('profile.php'); }
    } else {
        $old = (string)($_POST['old'] ?? ''); $n1 = (string)($_POST['n1'] ?? ''); $n2 = (string)($_POST['n2'] ?? '');
        if (!password_verify($old, $me['password'])) $err = 'Mật khẩu hiện tại không đúng.';
        elseif (strlen($n1) < 6) $err = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
        elseif ($n1 !== $n2) $err = 'Mật khẩu nhập lại không khớp.';
        else { $db->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($n1, PASSWORD_DEFAULT), $me['id']]); flash('Đã đổi mật khẩu.'); redirect('profile.php'); }
    }
}
$nt = $db->prepare("SELECT COUNT(*) FROM topics WHERE user_id=?"); $nt->execute([$me['id']]);
$np = $db->prepare("SELECT COUNT(*) FROM posts WHERE user_id=?"); $np->execute([$me['id']]);
$my = $db->prepare("SELECT id,title,created FROM topics WHERE user_id=? ORDER BY id DESC LIMIT 5"); $my->execute([$me['id']]);
$title = 'Hồ sơ của tôi'; require 'includes/header.php'; ?>
<div class="page"><h1>Hồ sơ của tôi</h1><p>Quản lý thông tin tài khoản</p></div>
<section><div class="wrap two">
  <div>
    <div class="box prof"><?= avatar($me['fullname'], 84) ?><h3><?= e($me['fullname']) ?></h3><p class="muted">@<?= e($me['username']) ?> · <?= $me['role'] === 'admin' ? 'Quản trị viên' : 'Thành viên' ?></p>
      <div class="pstat"><div><b><?= (int)$nt->fetchColumn() ?></b>chủ đề</div><div><b><?= (int)$np->fetchColumn() ?></b>bình luận</div></div>
      <p class="muted">Tham gia: <?= e(date('d/m/Y', strtotime($me['created']))) ?></p></div>
    <div class="box" style="margin-top:20px"><h4 style="margin-top:0">Chủ đề gần đây của tôi</h4>
      <?php $rows = $my->fetchAll(); foreach ($rows as $r): ?><p><a href="<?= u('topic.php?id=' . $r['id']) ?>"><b><?= e($r['title']) ?></b></a><br><small class="muted"><?= ago($r['created']) ?></small></p><?php endforeach;
      if (!$rows) echo '<p class="muted">Bạn chưa đăng chủ đề nào.</p>' ?></div>
  </div>
  <div>
    <?php if ($err) echo '<div class="er">' . e($err) . '</div>' ?>
    <div class="box"><h3 style="margin-top:0">Thông tin cá nhân</h3>
      <form method="post"><?= tok() ?><input type="hidden" name="a" value="info">
        <label>Họ và tên</label><input name="fullname" value="<?= e($me['fullname']) ?>" required>
        <label>Email</label><input name="email" type="email" value="<?= e($me['email']) ?>" required>
        <label>Giới thiệu bản thân</label><textarea name="bio" rows="3" maxlength="300"><?= e($me['bio']) ?></textarea>
        <p><button class="btn">Lưu thay đổi</button></p></form></div>
    <div class="box" style="margin-top:20px"><h3 style="margin-top:0">Đổi mật khẩu</h3>
      <form method="post"><?= tok() ?><input type="hidden" name="a" value="pw">
        <label>Mật khẩu hiện tại</label><input name="old" type="password" required>
        <div class="two2"><div><label>Mật khẩu mới</label><input name="n1" type="password" required></div><div><label>Nhập lại</label><input name="n2" type="password" required></div></div>
        <p><button class="btn dark">Đổi mật khẩu</button></p></form></div>
  </div>
</div></section>
<?php require 'includes/footer.php';
