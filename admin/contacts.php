<?php require '../includes/db.php'; need_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') { chk();
    if (isset($_POST['del'])) { $db->prepare("DELETE FROM contacts WHERE id=?")->execute([(int)$_POST['del']]); flash('Đã xóa lời nhắn.'); }
    elseif (isset($_POST['done'])) $db->prepare("UPDATE contacts SET handled=1-handled WHERE id=?")->execute([(int)$_POST['done']]);
    redirect('admin/contacts.php');
}
require '../includes/admin_head.php';
$rows = $db->query("SELECT * FROM contacts ORDER BY id DESC")->fetchAll(); ?>
<h1>Liên hệ từ khách hàng</h1>
<table><tr><th>Họ tên</th><th>SĐT / Email</th><th>Nội dung</th><th>Thời gian</th><th>Trạng thái</th><th></th></tr>
<?php foreach ($rows as $x): ?><tr><td><b><?= e($x['name']) ?></b></td><td><?= e($x['phone']) ?><br><small class="muted"><?= e($x['email']) ?></small></td><td><?= nl2br(e($x['message'])) ?></td><td><?= e($x['created']) ?></td>
  <td><form method="post"><?= tok() ?><button class="chip <?= $x['handled'] ? 'okc' : 'warn' ?>" name="done" value="<?= $x['id'] ?>"><?= $x['handled'] ? '✔ Đã xử lý' : 'Chờ xử lý' ?></button></form></td>
  <td class="act"><form method="post" data-confirm="Xóa lời nhắn này?"><?= tok() ?><button class="link dng" name="del" value="<?= $x['id'] ?>">Xóa</button></form></td></tr><?php endforeach;
if (!$rows) echo '<tr><td colspan="6">Chưa có liên hệ nào.</td></tr>'; ?></table>
<?php require '../includes/admin_foot.php';
