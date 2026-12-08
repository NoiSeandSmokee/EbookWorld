<?php
// Lab mẫu: xử lý form bằng PHP. Bạn có thể xóa thư mục này và thay bằng các bài lab của mình.
$pages = isset($_POST['pages']) ? max(1, (int)$_POST['pages']) : 0;
$size  = isset($_POST['size'])  ? max(100, (int)$_POST['size']) : 300;
?><!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Lab mẫu</title><link rel="stylesheet" href="../../assets/style.css"></head>
<body><div class="wrap narrow" style="padding:50px 20px"><div class="box">
<h2 style="margin-top:0">🧪 Lab mẫu – Ước tính số sách đọc mỗi năm</h2>
<form method="post">
  <label>Số trang bạn đọc mỗi ngày</label><input type="number" name="pages" min="1" value="<?= $pages ?: 20 ?>">
  <label>Số trang trung bình của một cuốn sách</label><input type="number" name="size" min="100" value="<?= $size ?>">
  <p><button class="btn">Tính</button> <a href="../../labs.php">← Về trang Lab</a></p>
</form>
<?php if ($pages): $books = round($pages * 365 / $size, 1); ?>
  <div class="ok">Mỗi năm bạn đọc được khoảng <b><?= $books ?></b> cuốn sách 📚</div>
<?php endif ?>
</div></div></body></html>
