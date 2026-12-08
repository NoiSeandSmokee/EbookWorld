<?php require 'includes/db.php'; need_login(); $me = me(); $err = '';
$v = ['category' => $_GET['cat'] ?? 'chung', 'title' => $_GET['title'] ?? '', 'body' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') { chk();
    foreach ($v as $k => $_) $v[$k] = trim((string)($_POST[$k] ?? ''));
    if (!isset(CATS[$v['category']])) $err = 'Danh mục không hợp lệ.';
    elseif (mb_strlen($v['title']) < 5 || mb_strlen($v['title']) > 120) $err = 'Tiêu đề phải từ 5 đến 120 ký tự.';
    elseif (mb_strlen($v['body']) < 10 || mb_strlen($v['body']) > 5000) $err = 'Nội dung phải từ 10 đến 5000 ký tự.';
    else {
        $db->prepare("INSERT INTO topics(user_id,category,title,body,created) VALUES(?,?,?,?,?)")->execute([$me['id'], $v['category'], $v['title'], $v['body'], now()]);
        flash('Đã đăng chủ đề mới.'); redirect('topic.php?id=' . $db->lastInsertId());
    }
}
if (!isset(CATS[$v['category']])) $v['category'] = 'chung';
$title = 'Tạo chủ đề mới'; require 'includes/header.php'; ?>
<div class="page"><h1>Tạo chủ đề mới</h1><p>Chia sẻ câu hỏi hoặc kinh nghiệm của bạn với cộng đồng</p></div>
<section><div class="wrap narrow"><div class="box">
  <?php if ($err) echo '<div class="er">' . e($err) . '</div>' ?>
  <form method="post"><?= tok() ?>
    <label>Danh mục</label><select name="category"><?php foreach (CATS as $k => $c): ?><option value="<?= $k ?>" <?= $k === $v['category'] ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach ?></select>
    <label>Tiêu đề</label><input name="title" value="<?= e($v['title']) ?>" maxlength="120" required>
    <label>Nội dung</label><textarea name="body" rows="9" maxlength="5000" data-max="5000" required><?= e($v['body']) ?></textarea><small class="muted counter"></small>
    <p><button class="btn">Đăng chủ đề</button> <a href="<?= u('forum.php') ?>" class="btn out">Hủy</a></p></form>
</div></div></section>
<?php require 'includes/footer.php';
