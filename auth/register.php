<?php require '../includes/db.php'; $err = '';
if (me()) redirect('index.php');
$v = ['username' => '', 'email' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') { chk();
    foreach ($v as $k => $_) $v[$k] = trim((string)($_POST[$k] ?? ''));
    $pw = (string)($_POST['pw'] ?? ''); $pw2 = (string)($_POST['pw2'] ?? '');
    if (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $v['username'])) $err = 'Tên đăng nhập gồm 3–20 ký tự: chữ không dấu, số hoặc dấu _.';
    elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $err = 'Email không hợp lệ.';
    elseif (strlen($pw) < 6) $err = 'Mật khẩu phải có ít nhất 6 ký tự.';
    elseif ($pw !== $pw2) $err = 'Mật khẩu nhập lại không khớp.';
    else {
        $s = $db->prepare("SELECT COUNT(*) FROM users WHERE username=? OR email=?"); $s->execute([$v['username'], $v['email']]);
        if ($s->fetchColumn()) $err = 'Tên đăng nhập hoặc email đã được sử dụng.';
        else {
            $db->prepare("INSERT INTO users(username,email,fullname,password,role,created) VALUES(?,?,?,?, 'user', ?)")
               ->execute([$v['username'], $v['email'], $v['username'], password_hash($pw, PASSWORD_DEFAULT), now()]);
            session_regenerate_id(true); $_SESSION['uid'] = $db->lastInsertId();
            flash('Đăng ký thành công! Chào mừng bạn đến với ' . SITE_NAME . '.');
            redirect('forum.php');
        }
    }
}
$title = 'Đăng ký'; require '../includes/header.php'; ?>
<section class="authsec"><div class="wrap"><div class="auth">
  <div class="auth-l"><h2>Tham gia cộng đồng 📚</h2><p>Tạo tài khoản miễn phí chỉ trong vài giây để bắt đầu trò chuyện cùng những người cùng đam mê đọc sách.</p>
    <ul class="ticks light"><li>Hoàn toàn miễn phí</li><li>Mật khẩu được mã hóa an toàn</li><li>Hỏi đáp, tư vấn chọn máy</li></ul></div>
  <div class="auth-r"><h2>Đăng ký</h2>
    <?php if ($err) echo '<div class="er">' . e($err) . '</div>' ?>
    <form method="post"><?= tok() ?>
      <label>Tên đăng nhập</label><input name="username" value="<?= e($v['username']) ?>" required autofocus>
      <label>Email</label><input name="email" type="email" value="<?= e($v['email']) ?>" required>
      <div class="two2"><div><label>Mật khẩu</label><div class="pw"><input name="pw" type="password" required><button type="button" class="pw-t">👁</button></div></div>
        <div><label>Nhập lại</label><input name="pw2" type="password" required></div></div>
      <p><button class="btn" style="width:100%">Tạo tài khoản</button></p></form>
    <p class="alt-l">Đã có tài khoản? <a href="<?= u('auth/login.php') ?>"><b>Đăng nhập</b></a></p></div>
</div></div></section>
<?php require '../includes/footer.php';
