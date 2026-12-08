<?php $title = 'Lab thực hành'; require 'includes/header.php';
$q = trim($_GET['q'] ?? '');
$s = $db->prepare("SELECT * FROM labs WHERE title LIKE ? OR description LIKE ? OR week LIKE ? ORDER BY id");
$s->execute(["%$q%", "%$q%", "%$q%"]); $labs = $s->fetchAll();
function lab_url($x) {
    if ($x['link']) return preg_match('#^https?://#', $x['link']) ? $x['link'] : u($x['link']);
    return $x['file'] ? u($x['file']) : '';
}
function lab_icon($x) {
    $f = $x['file'] ?: $x['link']; $e = strtolower(pathinfo((string)parse_url((string)$f, PHP_URL_PATH), PATHINFO_EXTENSION));
    $m = ['pdf' => '📕', 'zip' => '🗜️', 'rar' => '🗜️', 'docx' => '📘', 'pptx' => '📙', 'png' => '🖼️', 'jpg' => '🖼️', 'php' => '🐘', 'html' => '🌐', 'htm' => '🌐', 'txt' => '📄'];
    return $m[$e] ?? '🧪';
} ?>
<div class="page"><h1>Lab thực hành</h1><p>Tổng hợp các bài thực hành đã học trong môn</p></div>
<section><div class="wrap">
  <form class="filter"><input name="q" value="<?= e($q) ?>" placeholder="🔍 Tìm bài lab..."><button class="btn">Tìm</button></form>
  <div class="grid">
  <?php foreach ($labs as $i => $x): $url = lab_url($x); ?>
    <div class="card rv"><div class="cb"><div class="lab-top"><span class="lab-ic"><?= lab_icon($x) ?></span>
      <small>Bài <?= $i + 1 ?><?= $x['week'] ? ' · ' . e($x['week']) : '' ?></small></div>
      <h3><?= e($x['title']) ?></h3><p><?= e($x['description']) ?></p>
      <div class="pr"><span><?= e(substr($x['created'], 0, 10)) ?></span>
        <?php if ($url): ?><a class="btn sm" href="<?= e($url) ?>" target="_blank" rel="noopener">Mở bài lab</a><?php else: ?><span>Chưa có file</span><?php endif ?></div></div></div>
  <?php endforeach; if (!$labs) echo '<p>Chưa có bài lab nào phù hợp.</p>'; ?>
  </div>
  <?php if (is_admin()): ?><p class="muted" style="margin-top:30px">⚙️ <a href="<?= u('admin/labs.php') ?>"><b>Quản trị → Lab thực hành</b></a> để thêm hoặc sửa bài lab.</p><?php endif ?>
</div></section>
<?php require 'includes/footer.php';
