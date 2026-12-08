<?php require '../includes/db.php'; need_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') { chk();
    if (isset($_POST['del'])) {
        $s = $db->prepare("SELECT file FROM labs WHERE id=?"); $s->execute([(int)$_POST['del']]); rm_upload($s->fetchColumn());
        $db->prepare("DELETE FROM labs WHERE id=?")->execute([(int)$_POST['del']]); flash('Đã xóa bài lab.');
    } else {
        $id = (int)$_POST['id']; $title = trim($_POST['title']); $desc = trim($_POST['description']); $week = trim($_POST['week']); $link = trim($_POST['link']);
        $f = upload($_FILES['file'] ?? [], 'uploads/labs', ['html', 'htm', 'pdf', 'zip', 'rar', 'docx', 'pptx', 'txt', 'png', 'jpg', 'jpeg'], 20);
        if ($link && !preg_match('#^https?://#', $link) && (strpos($link, '..') !== false || preg_match('#^/#', $link))) $link = '';
        if (!$title) { flash('Vui lòng nhập tên bài lab.', 'er'); redirect('admin/labs.php'); }
        if ($id) {
            if ($f) { $o = $db->prepare("SELECT file FROM labs WHERE id=?"); $o->execute([$id]); rm_upload($o->fetchColumn()); }
            $db->prepare("UPDATE labs SET title=?,description=?,week=?,link=?" . ($f ? ",file=?" : "") . " WHERE id=?")->execute(array_merge([$title, $desc, $week, $link], $f ? [$f] : [], [$id]));
            flash('Đã lưu bài lab.');
        } else {
            $db->prepare("INSERT INTO labs(title,description,week,file,link,created) VALUES(?,?,?,?,?,?)")->execute([$title, $desc, $week, $f, $link, now()]); flash('Đã thêm bài lab.');
        }
    }
    redirect('admin/labs.php');
}
require '../includes/admin_head.php';
$p = ['id' => 0, 'title' => '', 'description' => '', 'week' => '', 'link' => ''];
if (isset($_GET['edit'])) { $s = $db->prepare("SELECT * FROM labs WHERE id=?"); $s->execute([(int)$_GET['edit']]); $p = $s->fetch() ?: $p; }
$rows = $db->query("SELECT * FROM labs ORDER BY id")->fetchAll(); ?>
<h1>Quản lý Lab thực hành</h1>
<div class="box" style="margin-bottom:28px"><h3 style="margin-top:0"><?= $p['id'] ? 'Sửa bài lab' : 'Thêm bài lab' ?></h3>
  <form method="post" enctype="multipart/form-data"><?= tok() ?><input type="hidden" name="id" value="<?= $p['id'] ?>">
    <div class="two"><div><label>Tên bài (vd: Lab 01 – HTML cơ bản)</label><input name="title" required value="<?= e($p['title']) ?>"></div>
      <div><label>Tuần / Chủ đề (vd: Tuần 2)</label><input name="week" value="<?= e($p['week']) ?>"></div></div>
    <label>Mô tả</label><textarea name="description" rows="2"><?= e($p['description']) ?></textarea>
    <div class="two"><div><label>Tải file lên (html, pdf, zip, rar, docx, pptx, txt, png, jpg)</label><input type="file" name="file"></div>
      <div><label>Hoặc đường dẫn chạy trực tiếp (vd: labs/lab01/index.php hay https://...)</label><input name="link" value="<?= e($p['link']) ?>"></div></div>
    <p class="muted" style="font-size:13px">💡 Lab PHP cần chạy thật: chép thư mục bài vào thư mục <code>labs/</code> của website rồi nhập đường dẫn vào ô bên phải.</p>
    <p><button class="btn"><?= $p['id'] ? 'Lưu thay đổi' : 'Thêm bài lab' ?></button> <?php if ($p['id']) echo '<a href="' . u('admin/labs.php') . '">Hủy</a>' ?></p></form></div>
<table><tr><th>#</th><th>Tên bài</th><th>File / Link</th><th></th></tr>
<?php foreach ($rows as $i => $x): ?><tr><td><?= $i + 1 ?></td><td><b><?= e($x['title']) ?></b><?= $x['week'] ? ' <span class="chip">' . e($x['week']) . '</span>' : '' ?><br><small class="muted"><?= e($x['description']) ?></small></td>
  <td><?php if ($x['file']) echo '<a href="' . e(u($x['file'])) . '" target="_blank">Mở file</a><br>'; if ($x['link']) echo '<a href="' . e(preg_match('#^https?://#', $x['link']) ? $x['link'] : u($x['link'])) . '" target="_blank">Mở link</a>'; if (!$x['file'] && !$x['link']) echo '—'; ?></td>
  <td class="act"><a href="?edit=<?= $x['id'] ?>">Sửa</a><form method="post" data-confirm="Xóa bài lab này?"><?= tok() ?><button class="link dng" name="del" value="<?= $x['id'] ?>">Xóa</button></form></td></tr><?php endforeach ?></table>
<?php require '../includes/admin_foot.php';
