<?php $title = 'Máy đọc sách'; require 'includes/header.php';
$q = trim($_GET['q'] ?? ''); $b = $_GET['brand'] ?? ''; $sort = $_GET['sort'] ?? 'new';
$orders = ['new' => 'id DESC', 'asc' => 'price ASC', 'desc' => 'price DESC'];
$ord = $orders[$sort] ?? $orders['new'];
$s = $db->prepare("SELECT * FROM products WHERE (name LIKE ? OR summary LIKE ?) AND (?='' OR brand=?) ORDER BY $ord");
$s->execute(["%$q%", "%$q%", $b, $b]); $rows = $s->fetchAll();
$brands = $db->query("SELECT DISTINCT brand FROM products ORDER BY brand")->fetchAll(PDO::FETCH_COLUMN); ?>
<div class="page"><h1>Máy đọc sách</h1><p>Tìm thiết bị phù hợp với nhu cầu của bạn</p></div>
<section><div class="wrap">
  <form class="filter"><input name="q" value="<?= e($q) ?>" placeholder="🔍 Tìm theo tên máy...">
    <select name="brand" onchange="this.form.submit()"><option value="">Tất cả hãng</option><?php foreach ($brands as $x): ?><option <?= $x == $b ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach ?></select>
    <select name="sort" onchange="this.form.submit()"><option value="new">Mới nhất</option><option value="asc" <?= $sort == 'asc' ? 'selected' : '' ?>>Giá tăng dần</option><option value="desc" <?= $sort == 'desc' ? 'selected' : '' ?>>Giá giảm dần</option></select>
    <button class="btn">Tìm</button></form>
  <p class="muted"><?= count($rows) ?> sản phẩm</p>
  <div class="grid"><?php foreach ($rows as $p) echo card($p); if (!$rows) echo '<p>Không tìm thấy sản phẩm phù hợp.</p>'; ?></div>
</div></section>
<?php require 'includes/footer.php';
