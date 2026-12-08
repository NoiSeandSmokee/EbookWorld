<?php $title = 'Thảo luận'; require 'includes/header.php';
$q = trim($_GET['q'] ?? ''); $cat = $_GET['cat'] ?? ''; if (!isset(CATS[$cat])) $cat = '';
$page = max(1, (int)($_GET['page'] ?? 1)); $per = 8; $off = ($page - 1) * $per;
$where = "(t.title LIKE :q1 OR t.body LIKE :q2) AND (:c1='' OR t.category=:c2)";
$bind = [':q1' => "%$q%", ':q2' => "%$q%", ':c1' => $cat, ':c2' => $cat];
$c = $db->prepare("SELECT COUNT(*) FROM topics t WHERE $where"); $c->execute($bind);
$total = (int)$c->fetchColumn(); $pages = max(1, (int)ceil($total / $per));
$s = $db->prepare("SELECT t.*, u.username, u.fullname, u.role,
  (SELECT COUNT(*) FROM posts p WHERE p.topic_id=t.id) AS replies,
  (SELECT COUNT(*) FROM topic_likes l WHERE l.topic_id=t.id) AS likes,
  COALESCE((SELECT MAX(p.created) FROM posts p WHERE p.topic_id=t.id), t.created) AS last_act
  FROM topics t JOIN users u ON u.id=t.user_id WHERE $where
  ORDER BY t.pinned DESC, last_act DESC LIMIT $per OFFSET $off");
$s->execute($bind); $rows = $s->fetchAll();
$counts = $db->query("SELECT category, COUNT(*) FROM topics GROUP BY category")->fetchAll(PDO::FETCH_KEY_PAIR);
$newest = $db->query("SELECT fullname, created FROM users ORDER BY id DESC LIMIT 5")->fetchAll();
$totU = (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totP = (int)$db->query("SELECT COUNT(*) FROM posts")->fetchColumn();
function furl($over = []) { $a = array_merge(['q' => $_GET['q'] ?? '', 'cat' => $_GET['cat'] ?? '', 'page' => 1], $over);
    return u('forum.php?' . http_build_query(array_filter($a, function ($v) { return $v !== '' && $v !== 1; }))); } ?>
<div class="page"><h1>Diễn đàn thảo luận</h1><p>Nơi các thành viên chia sẻ kinh nghiệm và trò chuyện về máy đọc sách</p></div>
<section><div class="wrap fgrid2">
  <div>
    <div class="ftool">
      <form class="filter" style="margin:0;flex:1"><input type="hidden" name="cat" value="<?= e($cat) ?>"><input name="q" value="<?= e($q) ?>" placeholder="🔍 Tìm chủ đề..."><button class="btn">Tìm</button></form>
      <a class="btn dark" href="<?= u('forum_new.php' . ($cat ? '?cat=' . $cat : '')) ?>">✏️ Tạo chủ đề</a>
    </div>
    <div class="cats"><a href="<?= furl(['cat' => '']) ?>" class="<?= $cat === '' ? 'on' : '' ?>">Tất cả <small><?= array_sum($counts) ?></small></a>
      <?php foreach (CATS as $k => $v): ?><a href="<?= furl(['cat' => $k]) ?>" class="<?= $cat === $k ? 'on' : '' ?>"><?= e($v) ?> <small><?= (int)($counts[$k] ?? 0) ?></small></a><?php endforeach ?></div>
    <div class="tlist">
      <?php foreach ($rows as $r): ?>
        <a class="trow" href="<?= u('topic.php?id=' . $r['id']) ?>"><?= avatar($r['fullname'], 46) ?>
          <div class="tm"><div class="tt"><?= $r['pinned'] ? '<span class="pin">📌</span> ' : '' ?><?= e($r['title']) ?></div>
            <div class="ts"><span class="chip"><?= e(CATS[$r['category']] ?? $r['category']) ?></span> <?= e($r['fullname']) ?> · <?= ago($r['created']) ?></div></div>
          <div class="tc"><b><?= (int)$r['replies'] ?></b><small>trả lời</small></div>
          <div class="tc hide-s"><b><?= (int)$r['views'] ?></b><small>lượt xem</small></div>
          <div class="tc hide-s"><b>❤ <?= (int)$r['likes'] ?></b><small>thích</small></div></a>
      <?php endforeach; if (!$rows) echo '<div class="empty">Chưa có chủ đề nào. Hãy là người đầu tiên đặt câu hỏi!</div>'; ?>
    </div>
    <?php if ($pages > 1): ?><div class="pager"><?php for ($i = 1; $i <= $pages; $i++): ?><a href="<?= furl(['page' => $i]) ?>" class="<?= $i == $page ? 'on' : '' ?>"><?= $i ?></a><?php endfor ?></div><?php endif ?>
  </div>
  <aside>
    <div class="box"><h4 style="margin-top:0">Thống kê</h4>
      <div class="pstat"><div><b><?= $totU ?></b>thành viên</div><div><b><?= array_sum($counts) ?></b>chủ đề</div><div><b><?= $totP ?></b>bình luận</div></div></div>
    <div class="box" style="margin-top:20px"><h4 style="margin-top:0">Thành viên mới</h4>
      <?php foreach ($newest as $n): ?><div class="mini"><?= avatar($n['fullname'], 32) ?><div><b><?= e($n['fullname']) ?></b><br><small class="muted"><?= ago($n['created']) ?></small></div></div><?php endforeach ?></div>
    <?php if (!me()): ?><div class="box" style="margin-top:20px;text-align:center"><p>Đăng nhập để tham gia thảo luận.</p><a class="btn" href="<?= u('auth/login.php') ?>">Đăng nhập</a></div><?php endif ?>
  </aside>
</div></section>
<?php require 'includes/footer.php';
