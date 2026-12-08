<?php require '../includes/admin_head.php';
$c = function ($t) use ($db) { return (int)$db->query("SELECT COUNT(*) FROM $t")->fetchColumn(); };
$days = []; $max = 1;
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $s = $db->prepare("SELECT (SELECT COUNT(*) FROM topics WHERE substr(created,1,10)=?) + (SELECT COUNT(*) FROM posts WHERE substr(created,1,10)=?)");
    $s->execute([$d, $d]); $n = (int)$s->fetchColumn(); $days[] = [date('d/m', strtotime($d)), $n]; $max = max($max, $n);
}
$users = $db->query("SELECT * FROM users ORDER BY id DESC LIMIT 5")->fetchAll();
$tops = $db->query("SELECT t.id,t.title,t.created,u.fullname FROM topics t JOIN users u ON u.id=t.user_id ORDER BY t.id DESC LIMIT 5")->fetchAll();
$last = $db->query("SELECT * FROM contacts ORDER BY id DESC LIMIT 5")->fetchAll(); ?>
<h1>Tổng quan</h1>
<div class="stat">
  <div class="box"><span>👥</span><b><?= $c('users') ?></b>Thành viên</div>
  <div class="box"><span>📦</span><b><?= $c('products') ?></b>Sản phẩm</div>
  <div class="box"><span>🧪</span><b><?= $c('labs') ?></b>Bài lab</div>
  <div class="box"><span>💬</span><b><?= $c('topics') ?></b>Chủ đề</div>
  <div class="box"><span>🗨️</span><b><?= $c('posts') ?></b>Bình luận</div>
  <div class="box"><span>✉️</span><b><?= $c('contacts') ?></b>Liên hệ</div>
</div>
<div class="two" style="margin-bottom:24px">
  <div class="box"><h3 style="margin-top:0">Hoạt động diễn đàn 7 ngày qua</h3>
    <div class="bars"><?php foreach ($days as $d): ?><div><i style="height:<?= max(4, round($d[1] / $max * 100)) ?>%"></i><b><?= $d[1] ?></b><small><?= $d[0] ?></small></div><?php endforeach ?></div></div>
  <div class="box"><h3 style="margin-top:0">Chủ đề mới nhất</h3>
    <?php foreach ($tops as $x): ?><p style="margin:8px 0"><a href="<?= u('topic.php?id=' . $x['id']) ?>"><b><?= e($x['title']) ?></b></a><br><small class="muted"><?= e($x['fullname']) ?> · <?= ago($x['created']) ?></small></p><?php endforeach ?></div>
</div>
<div class="two">
  <div><h3>Thành viên mới</h3><table><tr><th>Tài khoản</th><th>Vai trò</th><th>Ngày tham gia</th></tr>
    <?php foreach ($users as $x): ?><tr><td><b><?= e($x['fullname']) ?></b><br><small class="muted">@<?= e($x['username']) ?></small></td><td><?= $x['role'] ?></td><td><?= e(substr($x['created'], 0, 10)) ?></td></tr><?php endforeach ?></table></div>
  <div><h3>Liên hệ mới nhất</h3><table><tr><th>Họ tên</th><th>Nội dung</th><th>Thời gian</th></tr>
    <?php foreach ($last as $x): ?><tr><td><?= e($x['name']) ?></td><td><?= e(mb_substr($x['message'], 0, 50)) ?></td><td><?= ago($x['created']) ?></td></tr><?php endforeach; if (!$last) echo '<tr><td colspan="3">Chưa có liên hệ nào.</td></tr>'; ?></table></div>
</div>
<?php require '../includes/admin_foot.php';
