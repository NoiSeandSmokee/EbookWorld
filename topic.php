<?php require 'includes/db.php';
$id = (int)($_GET['id'] ?? 0);
$q = "SELECT t.*, u.username, u.fullname, u.role FROM topics t JOIN users u ON u.id=t.user_id WHERE t.id=?";
$s = $db->prepare($q); $s->execute([$id]); $t = $s->fetch();
if (!$t) { http_response_code(404); $title = 'Không tìm thấy'; require 'includes/header.php';
    echo '<section><div class="wrap">Chủ đề không tồn tại. <a href="' . u('forum.php') . '"><b>← Quay lại diễn đàn</b></a></div></section>'; require 'includes/footer.php'; exit; }
$me = me(); $err = '';
$canEdit = function ($uid) use ($me) { return $me && ($me['id'] == $uid || $me['role'] === 'admin'); };

if ($_SERVER['REQUEST_METHOD'] === 'POST') { chk(); need_login();
    $a = $_POST['a'] ?? '';
    if ($a === 'reply') {
        $body = trim($_POST['body'] ?? '');
        if (mb_strlen($body) < 2 || mb_strlen($body) > 3000) { flash('Bình luận phải từ 2 đến 3000 ký tự.', 'er'); redirect('topic.php?id=' . $id . '#reply'); }
        $db->prepare("INSERT INTO posts(topic_id,user_id,body,created) VALUES(?,?,?,?)")->execute([$id, $me['id'], $body, now()]);
        redirect('topic.php?id=' . $id . '#p' . $db->lastInsertId());
    } elseif ($a === 'like') {
        $d = $db->prepare("DELETE FROM topic_likes WHERE user_id=? AND topic_id=?"); $d->execute([$me['id'], $id]);
        if (!$d->rowCount()) $db->prepare("INSERT INTO topic_likes(user_id,topic_id) VALUES(?,?)")->execute([$me['id'], $id]);
    } elseif ($a === 'del_topic' && $canEdit($t['user_id'])) {
        $db->prepare("DELETE FROM topics WHERE id=?")->execute([$id]); flash('Đã xóa chủ đề.'); redirect('forum.php');
    } elseif ($a === 'del_post') {
        $p = $db->prepare("SELECT * FROM posts WHERE id=? AND topic_id=?"); $p->execute([(int)($_POST['pid'] ?? 0), $id]); $p = $p->fetch();
        if ($p && $canEdit($p['user_id'])) { $db->prepare("DELETE FROM posts WHERE id=?")->execute([$p['id']]); flash('Đã xóa bình luận.'); }
    } elseif ($a === 'pin' && is_admin()) {
        $db->prepare("UPDATE topics SET pinned=1-pinned WHERE id=?")->execute([$id]);
    }
    redirect('topic.php?id=' . $id);
}
if (empty($_SESSION['seen'][$id])) { $db->prepare("UPDATE topics SET views=views+1 WHERE id=?")->execute([$id]); $_SESSION['seen'][$id] = 1; $t['views']++; }
$ps = $db->prepare("SELECT p.*, u.username, u.fullname, u.role FROM posts p JOIN users u ON u.id=p.user_id WHERE p.topic_id=? ORDER BY p.id"); $ps->execute([$id]); $posts = $ps->fetchAll();
$lc = $db->prepare("SELECT COUNT(*) FROM topic_likes WHERE topic_id=?"); $lc->execute([$id]); $likes = (int)$lc->fetchColumn();
$liked = false; if ($me) { $l = $db->prepare("SELECT 1 FROM topic_likes WHERE topic_id=? AND user_id=?"); $l->execute([$id, $me['id']]); $liked = (bool)$l->fetchColumn(); }
$title = $t['title']; require 'includes/header.php';
function badge($r) { return $r === 'admin' ? ' <span class="badge badge-admin">Quản trị</span>' : ''; } ?>
<section><div class="wrap narrow">
  <p class="crumb"><a href="<?= u('forum.php') ?>">Thảo luận</a> / <a href="<?= u('forum.php?cat=' . $t['category']) ?>"><?= e(CATS[$t['category']] ?? '') ?></a></p>
  <h1 class="tp-title"><?= $t['pinned'] ? '📌 ' : '' ?><?= e($t['title']) ?></h1>
  <div class="post op">
    <div class="pu"><?= avatar($t['fullname'], 52) ?><b><?= e($t['fullname']) ?></b><?= badge($t['role']) ?><small class="muted">@<?= e($t['username']) ?></small></div>
    <div class="pb"><div class="pm"><?= e(date('H:i d/m/Y', strtotime($t['created']))) ?> · 👁 <?= (int)$t['views'] ?> lượt xem</div>
      <div class="ptxt"><?= nl2br(e($t['body'])) ?></div>
      <div class="pact">
        <form method="post"><?= tok() ?><input type="hidden" name="a" value="like"><button class="lk <?= $liked ? 'on' : '' ?>" <?= $me ? '' : 'disabled title="Đăng nhập để thích"' ?>>❤ <?= $likes ?> Thích</button></form>
        <?php if (is_admin()): ?><form method="post"><?= tok() ?><input type="hidden" name="a" value="pin"><button class="lk"><?= $t['pinned'] ? 'Bỏ ghim' : '📌 Ghim' ?></button></form><?php endif ?>
        <?php if ($canEdit($t['user_id'])): ?><form method="post" data-confirm="Xóa chủ đề này cùng toàn bộ bình luận?"><?= tok() ?><input type="hidden" name="a" value="del_topic"><button class="lk dng">🗑 Xóa</button></form><?php endif ?>
      </div></div>
  </div>

  <h3 class="rcount">💬 <?= count($posts) ?> bình luận</h3>
  <?php foreach ($posts as $p): ?>
    <div class="post" id="p<?= $p['id'] ?>">
      <div class="pu"><?= avatar($p['fullname'], 44) ?><b><?= e($p['fullname']) ?></b><?= badge($p['role']) ?><small class="muted">@<?= e($p['username']) ?></small></div>
      <div class="pb"><div class="pm"><?= ago($p['created']) ?></div><div class="ptxt"><?= nl2br(e($p['body'])) ?></div>
        <?php if ($canEdit($p['user_id'])): ?><div class="pact"><form method="post" data-confirm="Xóa bình luận này?"><?= tok() ?><input type="hidden" name="a" value="del_post"><input type="hidden" name="pid" value="<?= $p['id'] ?>"><button class="lk dng">🗑 Xóa</button></form></div><?php endif ?></div>
    </div>
  <?php endforeach; if (!$posts) echo '<div class="empty">Chưa có bình luận nào. Hãy là người đầu tiên!</div>'; ?>

  <div class="box" id="reply" style="margin-top:26px">
    <?php if ($me): ?>
      <h4 style="margin-top:0">Viết bình luận</h4>
      <form method="post"><?= tok() ?><input type="hidden" name="a" value="reply">
        <textarea name="body" rows="4" maxlength="3000" data-max="3000" placeholder="Chia sẻ suy nghĩ của bạn..." required></textarea><small class="muted counter"></small>
        <p><button class="btn">Gửi bình luận</button></p></form>
    <?php else: ?>
      <p style="margin:0">💬 <a href="<?= u('auth/login.php') ?>"><b>Đăng nhập</b></a> hoặc <a href="<?= u('auth/register.php') ?>"><b>đăng ký</b></a> để tham gia bình luận.</p>
    <?php endif ?>
  </div>
</div></section>
<?php require 'includes/footer.php';
