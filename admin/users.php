<?php require '../includes/db.php'; need_admin(); $me = me();
if ($_SERVER['REQUEST_METHOD'] === 'POST') { chk();
    $id = (int)($_POST['id'] ?? 0); $a = $_POST['a'] ?? '';
    if ($id === (int)$me['id']) flash('Bạn không thể thao tác trên chính tài khoản của mình.', 'er');
    else {
        if ($a === 'ban') { $db->prepare("UPDATE users SET status=CASE status WHEN 'active' THEN 'banned' ELSE 'active' END WHERE id=?")->execute([$id]); flash('Đã cập nhật trạng thái tài khoản.'); }
        elseif ($a === 'role') { $db->prepare("UPDATE users SET role=CASE role WHEN 'admin' THEN 'user' ELSE 'admin' END WHERE id=?")->execute([$id]); flash('Đã đổi vai trò.'); }
        elseif ($a === 'del') { $db->prepare("DELETE FROM users WHERE id=?")->execute([$id]); flash('Đã xóa tài khoản cùng toàn bộ bài viết của họ.'); }
    }
    redirect('admin/users.php');
}
require '../includes/admin_head.php';
$q = trim($_GET['q'] ?? '');
$s = $db->prepare("SELECT u.*,(SELECT COUNT(*) FROM topics WHERE user_id=u.id) AS nt,(SELECT COUNT(*) FROM posts WHERE user_id=u.id) AS np FROM users u WHERE username LIKE ? OR fullname LIKE ? OR email LIKE ? ORDER BY id");
$s->execute(["%$q%", "%$q%", "%$q%"]); $rows = $s->fetchAll(); ?>
<h1>Quản lý thành viên</h1>
<form class="filter" style="max-width:480px"><input name="q" value="<?= e($q) ?>" placeholder="🔍 Tìm theo tên, tài khoản, email..."><button class="btn sm">Tìm</button></form>
<table><tr><th>Thành viên</th><th>Email</th><th>Vai trò</th><th>Bài viết</th><th>Trạng thái</th><th></th></tr>
<?php foreach ($rows as $x): $self = $x['id'] == $me['id']; ?><tr>
  <td><div class="mini"><?= avatar($x['fullname'], 34) ?><div><b><?= e($x['fullname']) ?></b><br><small class="muted">@<?= e($x['username']) ?></small></div></div></td>
  <td><?= e($x['email']) ?></td><td><span class="chip <?= $x['role'] == 'admin' ? 'warn' : '' ?>"><?= $x['role'] == 'admin' ? 'Quản trị' : 'Thành viên' ?></span></td>
  <td><?= $x['nt'] ?> chủ đề · <?= $x['np'] ?> bình luận</td><td><span class="chip <?= $x['status'] == 'active' ? 'okc' : 'bad' ?>"><?= $x['status'] == 'active' ? 'Hoạt động' : 'Bị khóa' ?></span></td>
  <td class="act"><?php if (!$self): ?>
    <form method="post"><?= tok() ?><input type="hidden" name="id" value="<?= $x['id'] ?>"><button class="link" name="a" value="role"><?= $x['role'] == 'admin' ? 'Hạ quyền' : 'Cấp admin' ?></button></form>
    <form method="post"><?= tok() ?><input type="hidden" name="id" value="<?= $x['id'] ?>"><button class="link" name="a" value="ban"><?= $x['status'] == 'active' ? 'Khóa' : 'Mở khóa' ?></button></form>
    <form method="post" data-confirm="Xóa tài khoản này và toàn bộ bài viết của họ?"><?= tok() ?><input type="hidden" name="id" value="<?= $x['id'] ?>"><button class="link dng" name="a" value="del">Xóa</button></form>
  <?php else: echo '<small class="muted">(Bạn)</small>'; endif ?></td></tr><?php endforeach ?></table>
<?php require '../includes/admin_foot.php';
