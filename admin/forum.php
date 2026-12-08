<?php require '../includes/db.php'; need_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') { chk();
    $id = (int)($_POST['id'] ?? 0); $a = $_POST['a'] ?? '';
    if ($a === 'del_topic') { $db->prepare("DELETE FROM topics WHERE id=?")->execute([$id]); flash('Đã xóa chủ đề.'); }
    elseif ($a === 'del_post') { $db->prepare("DELETE FROM posts WHERE id=?")->execute([$id]); flash('Đã xóa bình luận.'); }
    elseif ($a === 'pin') $db->prepare("UPDATE topics SET pinned=1-pinned WHERE id=?")->execute([$id]);
    redirect('admin/forum.php');
}
require '../includes/admin_head.php';
$topics = $db->query("SELECT t.*,u.fullname,(SELECT COUNT(*) FROM posts p WHERE p.topic_id=t.id) AS replies FROM topics t JOIN users u ON u.id=t.user_id ORDER BY t.pinned DESC,t.id DESC")->fetchAll();
$posts = $db->query("SELECT p.*,u.fullname,t.title FROM posts p JOIN users u ON u.id=p.user_id JOIN topics t ON t.id=p.topic_id ORDER BY p.id DESC LIMIT 15")->fetchAll(); ?>
<h1>Quản lý diễn đàn</h1>
<h3>Chủ đề</h3>
<table><tr><th>Tiêu đề</th><th>Danh mục</th><th>Tác giả</th><th>Trả lời</th><th>Thời gian</th><th></th></tr>
<?php foreach ($topics as $x): ?><tr><td><?= $x['pinned'] ? '📌 ' : '' ?><a href="<?= u('topic.php?id=' . $x['id']) ?>" target="_blank"><b><?= e($x['title']) ?></b></a></td><td><?= e(CATS[$x['category']] ?? '') ?></td><td><?= e($x['fullname']) ?></td><td><?= $x['replies'] ?></td><td><?= ago($x['created']) ?></td>
  <td class="act"><form method="post"><?= tok() ?><input type="hidden" name="id" value="<?= $x['id'] ?>"><button class="link" name="a" value="pin"><?= $x['pinned'] ? 'Bỏ ghim' : 'Ghim' ?></button></form>
  <form method="post" data-confirm="Xóa chủ đề này cùng toàn bộ bình luận?"><?= tok() ?><input type="hidden" name="id" value="<?= $x['id'] ?>"><button class="link dng" name="a" value="del_topic">Xóa</button></form></td></tr><?php endforeach ?></table>
<h3 style="margin-top:34px">Bình luận gần đây</h3>
<table><tr><th>Nội dung</th><th>Người viết</th><th>Trong chủ đề</th><th>Thời gian</th><th></th></tr>
<?php foreach ($posts as $x): ?><tr><td><?= e(mb_substr($x['body'], 0, 90)) ?></td><td><?= e($x['fullname']) ?></td><td><small><?= e($x['title']) ?></small></td><td><?= ago($x['created']) ?></td>
  <td class="act"><form method="post" data-confirm="Xóa bình luận này?"><?= tok() ?><input type="hidden" name="id" value="<?= $x['id'] ?>"><button class="link dng" name="a" value="del_post">Xóa</button></form></td></tr><?php endforeach;
if (!$posts) echo '<tr><td colspan="5">Chưa có bình luận.</td></tr>'; ?></table>
<?php require '../includes/admin_foot.php';
