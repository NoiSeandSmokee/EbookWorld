<?php require 'includes/db.php';
$s = $db->prepare("SELECT * FROM products WHERE id=?"); $s->execute([(int)($_GET['id'] ?? 0)]); $p = $s->fetch();
if (!$p) { http_response_code(404); $title = 'Không tìm thấy'; require 'includes/header.php';
  echo '<section><div class="wrap">Không tìm thấy sản phẩm. <a href="' . u('products.php') . '"><b>← Quay lại</b></a></div></section>'; require 'includes/footer.php'; exit; }
$title = $p['name']; require 'includes/header.php';
$r = $db->prepare("SELECT * FROM products WHERE id<>? ORDER BY RANDOM() LIMIT 3"); $r->execute([$p['id']]);
$lines = array_filter(array_map('trim', explode("\n", (string)$p['description']))); ?>
<section><div class="wrap">
  <p class="crumb"><a href="<?= u('products.php') ?>">Máy đọc sách</a> / <?= e($p['name']) ?></p>
  <div class="detail"><div class="im"><img src="<?= e(u($p['img'])) ?>" alt="<?= e($p['name']) ?>"></div>
    <div><small class="brandtag"><?= e($p['brand']) ?></small>
      <h1 style="margin:4px 0 10px"><?= e($p['name']) ?></h1><div class="big"><?= money($p['price']) ?></div>
      <p class="muted"><?= e($p['summary']) ?></p>
      <ul class="ticks"><?php foreach ($lines as $l): ?><li><?= e($l) ?></li><?php endforeach ?></ul>
      <p><a class="btn" href="<?= u('contact.php?p=' . urlencode($p['name'])) ?>">Liên hệ tư vấn</a>
        <a class="btn out" href="<?= u('forum_new.php?cat=tuvan&title=' . urlencode('Hỏi về ' . $p['name'])) ?>">Hỏi cộng đồng</a></p></div></div>
  <div class="ttl" style="margin-top:70px"><h2>Có thể bạn quan tâm</h2></div>
  <div class="grid"><?php foreach ($r as $x) echo card($x) ?></div>
</div></section>
<?php require 'includes/footer.php';
