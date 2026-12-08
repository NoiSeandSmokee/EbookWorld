<?php require '../includes/db.php'; need_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') { chk();
    if (isset($_POST['del'])) {
        $s = $db->prepare("SELECT img FROM products WHERE id=?"); $s->execute([(int)$_POST['del']]); rm_upload($s->fetchColumn());
        $db->prepare("DELETE FROM products WHERE id=?")->execute([(int)$_POST['del']]); flash('Đã xóa sản phẩm.');
    } else {
        $id = (int)$_POST['id']; $img = upload($_FILES['img'] ?? [], 'uploads', ['jpg', 'jpeg', 'png', 'webp']);
        $v = [trim($_POST['name']), trim($_POST['brand']), max(0, (int)$_POST['price']), trim($_POST['summary']), trim($_POST['description'])];
        if ($id) {
            if ($img) { $o = $db->prepare("SELECT img FROM products WHERE id=?"); $o->execute([$id]); rm_upload($o->fetchColumn()); }
            $sql = "UPDATE products SET name=?,brand=?,price=?,summary=?,description=?" . ($img ? ",img=?" : "") . " WHERE id=?";
            if ($img) $v[] = $img; $v[] = $id; $db->prepare($sql)->execute($v); flash('Đã lưu thay đổi.');
        } else {
            $v[] = $img ?: 'assets/img/mds.jpg'; $v[] = now();
            $db->prepare("INSERT INTO products(name,brand,price,summary,description,img,created) VALUES(?,?,?,?,?,?,?)")->execute($v); flash('Đã thêm sản phẩm.');
        }
    }
    redirect('admin/products.php');
}
require '../includes/admin_head.php';
$p = ['id' => 0, 'name' => '', 'brand' => '', 'price' => '', 'summary' => '', 'description' => ''];
if (isset($_GET['edit'])) { $s = $db->prepare("SELECT * FROM products WHERE id=?"); $s->execute([(int)$_GET['edit']]); $p = $s->fetch() ?: $p; }
$rows = $db->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(); ?>
<h1>Quản lý sản phẩm</h1>
<div class="box" style="margin-bottom:28px"><h3 style="margin-top:0"><?= $p['id'] ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới' ?></h3>
  <form method="post" enctype="multipart/form-data"><?= tok() ?><input type="hidden" name="id" value="<?= $p['id'] ?>">
    <div class="two"><div><label>Tên máy</label><input name="name" required value="<?= e($p['name']) ?>"><label>Hãng</label><input name="brand" required value="<?= e($p['brand']) ?>"></div>
      <div><label>Giá (VNĐ)</label><input name="price" type="number" min="0" required value="<?= e($p['price']) ?>"><label>Ảnh (jpg, png, webp)</label><input type="file" name="img" accept="image/*"></div></div>
    <label>Mô tả ngắn</label><input name="summary" value="<?= e($p['summary']) ?>">
    <label>Đặc điểm nổi bật (mỗi dòng một ý)</label><textarea name="description" rows="4"><?= e($p['description']) ?></textarea>
    <p><button class="btn"><?= $p['id'] ? 'Lưu thay đổi' : 'Thêm sản phẩm' ?></button> <?php if ($p['id']) echo '<a href="' . u('admin/products.php') . '">Hủy</a>' ?></p></form></div>
<table><tr><th>Ảnh</th><th>Tên</th><th>Hãng</th><th>Giá</th><th></th></tr>
<?php foreach ($rows as $x): ?><tr><td><img src="<?= e(u($x['img'])) ?>" alt=""></td><td><?= e($x['name']) ?></td><td><?= e($x['brand']) ?></td><td><?= money($x['price']) ?></td>
  <td class="act"><a href="?edit=<?= $x['id'] ?>">Sửa</a><form method="post" data-confirm="Xóa sản phẩm này?"><?= tok() ?><button class="link dng" name="del" value="<?= $x['id'] ?>">Xóa</button></form></td></tr><?php endforeach ?></table>
<?php require '../includes/admin_foot.php';
