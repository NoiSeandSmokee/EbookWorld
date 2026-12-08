<?php require '../includes/db.php'; $err = '';
if (me()) redirect('index.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') { chk();
    $id = trim($_POST['id'] ?? ''); $pw = (string)($_POST['pw'] ?? '');
    if (($_SESSION['lock'] ?? 0) > time()) {
        $err = 'Bạn nhập sai quá nhiều lần, vui lòng thử lại sau ' . ($_SESSION['lock'] - time()) . ' giây.';
    } else {
        $s = $db->prepare("SELECT * FROM users WHERE username=? OR email=?"); $s->execute([$id, $id]); $x = $s->fetch();
        if ($x && password_verify($pw, $x['password'])) {
            if ($x['status'] !== 'active') { $err = 'Tài khoản của bạn đã bị khóa.'; }
            else {
                session_regenerate_id(true); $_SESSION['uid'] = $x['id']; unset($_SESSION['fails'], $_SESSION['lock']);
                flash('Chào mừng trở lại, ' . $x['fullname'] . '!');
                $back = $_SESSION['back'] ?? ''; unset($_SESSION['back']);
                if ($back && $back[0] === '/' && ($back[1] ?? '') !== '/') { header('Location: ' . $back); exit; }
                redirect($x['role'] === 'admin' ? 'admin/index.php' : 'index.php');
            }
        } else {
            $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
            if ($_SESSION['fails'] >= 5) { $_SESSION['lock'] = time() + 60; $_SESSION['fails'] = 0; }
            $err = 'Sai tài khoản hoặc mật khẩu.';
        }
    }
}
$title = 'Đăng nhập'; require '../includes/header.php'; ?>
<section class="authsec"><div class="wrap"><div class="auth">
  <div class="auth-l"><h2>Chào mừng trở lại 👋</h2><p>Đăng nhập để tham gia thảo luận, đặt câu hỏi và chia sẻ kinh nghiệm cùng cộng đồng người yêu sách.</p>
    <ul class="ticks light"><li>Đăng bài &amp; bình luận trong diễn đàn</li><li>Thích bài viết hay</li><li>Quản lý hồ sơ cá nhân</li></ul></div>
  <div class="auth-r"><h2>Đăng nhập</h2>
    <?php if ($err) echo '<div class="er">' . e($err) . '</div>' ?>
    <form method="post"><?= tok() ?>
      <label>Tên đăng nhập hoặc email</label><input name="id" value="<?= e($_POST['id'] ?? '') ?>" autofocus required>
      <label>Mật khẩu</label><div class="pw"><input name="pw" type="password" required><button type="button" class="pw-t">👁</button></div>
      <p><button class="btn" style="width:100%">Đăng nhập</button></p></form>
    <p class="alt-l">Chưa có tài khoản? <a href="<?= u('auth/register.php') ?>"><b>Đăng ký ngay</b></a></p>
    <p class="hint">Demo: <code>demo / demo123</code> · Admin: <code>admin / admin123</code></p></div>
</div></div></section>
<?php require '../includes/footer.php';
