<?php $title = 'Trang chủ'; require 'includes/header.php';
$cnt = function ($t) use ($db) { return (int)$db->query("SELECT COUNT(*) FROM $t")->fetchColumn(); };
$top = $db->query("SELECT * FROM products ORDER BY id DESC LIMIT 3")->fetchAll();
$recent = $db->query("SELECT t.id,t.title,t.category,t.created,u.fullname,
  (SELECT COUNT(*) FROM posts p WHERE p.topic_id=t.id) AS replies
  FROM topics t JOIN users u ON u.id=t.user_id ORDER BY t.created DESC LIMIT 4")->fetchAll();
?>
<section class="hero"><div class="wrap">
  <div>
    <span class="pill">📚 Đọc sách theo cách mới</span>
    <h1>Cả thư viện trong <span>lòng bàn tay</span></h1>
    <p>Máy đọc sách E-Ink bảo vệ mắt, pin nhiều tuần, lưu trữ hàng nghìn cuốn sách. Ebook World giúp bạn chọn đúng thiết bị và kết nối với cộng đồng người đọc.</p>
    <p class="hero-btn"><a class="btn" href="<?= u('products.php') ?>">Khám phá máy đọc sách</a> <a class="btn ghost" href="<?= u('forum.php') ?>">Vào diễn đàn</a></p>
  </div>
  <div class="hero-img"><img src="<?= u('assets/img/mds.jpg') ?>" alt="Máy đọc sách">
    <div class="fl f1">🔋 Pin nhiều tuần</div><div class="fl f2">👁️ Dịu mắt như giấy</div></div>
</div></section>

<div class="stats"><div class="wrap">
  <div><b data-count="<?= $cnt('products') ?>">0</b>dòng máy giới thiệu</div>
  <div><b data-count="<?= $cnt('labs') ?>">0</b>bài lab thực hành</div>
  <div><b data-count="<?= $cnt('users') ?>">0</b>thành viên</div>
  <div><b data-count="<?= $cnt('topics') ?>">0</b>chủ đề thảo luận</div>
</div></div>

<section><div class="wrap"><div class="ttl"><h2>Vì sao chọn máy đọc sách?</h2><p>Khác hẳn điện thoại hay máy tính bảng</p></div>
  <div class="grid">
    <div class="card feat rv"><i>👁️</i><h3>Bảo vệ mắt</h3><p>Màn hình E-Ink không phát sáng trực tiếp, chữ nét như mực in trên giấy. Đọc hàng giờ liền vẫn dễ chịu, kể cả dưới nắng gắt.</p></div>
    <div class="card feat rv"><i>🔋</i><h3>Pin nhiều tuần</h3><p>Chỉ tiêu thụ điện khi chuyển trang nên một lần sạc đủ cho cả tuần đọc sách. Đi du lịch dài ngày cũng không lo mang theo sạc.</p></div>
    <div class="card feat rv"><i>📚</i><h3>Hàng nghìn đầu sách</h3><p>Cả tủ sách nằm gọn trong thiết bị nhẹ như một cuốn sách mỏng. Tra từ điển, ghi chú và đánh dấu đoạn hay chỉ với một chạm.</p></div>
  </div></div></section>

<section class="alt"><div class="wrap two">
  <img class="rv" src="<?= u('assets/img/why.jpg') ?>" alt="Đọc sách" style="border-radius:22px;box-shadow:0 20px 50px rgba(15,23,42,.18)">
  <div class="rv"><h2 style="font-size:32px;margin-top:0">Tại sao không đọc bằng điện thoại?</h2>
    <p style="color:var(--mut)">Máy đọc sách giúp tăng khả năng tập trung và tránh xao nhãng. Chỉ từ khoảng 1 triệu đồng bạn đã có thể sở hữu một kho ebook khổng lồ, ghi chú lại những điều tâm đắc và xem lại bất cứ lúc nào.</p>
    <ul class="ticks"><li>Không thông báo, không mạng xã hội gây xao nhãng</li><li>Đọc ngoài trời nắng vẫn rõ nét</li><li>Nhẹ hơn một cuốn sách giấy</li></ul>
    <a class="btn" href="<?= u('products.php') ?>">Xem các dòng máy</a></div>
</div></section>

<section><div class="wrap"><div class="ttl"><h2>Máy đọc sách nổi bật</h2><p>Những lựa chọn được quan tâm nhiều nhất</p></div>
  <div class="grid"><?php foreach ($top as $p) echo card($p) ?></div>
  <p style="text-align:center;margin-top:34px"><a class="btn dark" href="<?= u('products.php') ?>">Xem tất cả máy →</a></p></div></section>

<section class="alt"><div class="wrap"><div class="ttl"><h2>Chọn máy trong 3 bước</h2><p>Đơn giản, không cần am hiểu công nghệ</p></div>
  <div class="steps">
    <div class="step rv"><span>1</span><h3>Xác định nhu cầu</h3><p>Bạn đọc tiểu thuyết, tài liệu PDF hay cả hai? Điều này quyết định kích thước màn hình.</p></div>
    <div class="step rv"><span>2</span><h3>So sánh các dòng máy</h3><p>Xem thông số, giá bán và đánh giá của từng thiết bị trong mục Máy đọc sách.</p></div>
    <div class="step rv"><span>3</span><h3>Hỏi cộng đồng</h3><p>Đặt câu hỏi trong diễn đàn để nghe kinh nghiệm thực tế từ người đang dùng.</p></div>
  </div></div></section>

<section><div class="wrap"><div class="ttl"><h2>Cộng đồng đang bàn luận</h2><p>Tham gia trò chuyện cùng các thành viên khác</p></div>
  <div class="tlist">
    <?php foreach ($recent as $r): ?>
      <a class="trow" href="<?= u('topic.php?id=' . $r['id']) ?>"><?= avatar($r['fullname'], 44) ?>
        <div class="tm"><div class="tt"><?= e($r['title']) ?></div>
          <div class="ts"><span class="chip"><?= e(CATS[$r['category']] ?? $r['category']) ?></span> <?= e($r['fullname']) ?> · <?= ago($r['created']) ?></div></div>
        <div class="tc"><b><?= (int)$r['replies'] ?></b><small>trả lời</small></div></a>
    <?php endforeach ?>
  </div>
  <p style="text-align:center;margin-top:30px"><a class="btn dark" href="<?= u('forum.php') ?>">Vào diễn đàn →</a></p></div></section>

<section class="alt"><div class="wrap narrow"><div class="ttl"><h2>Câu hỏi thường gặp</h2></div>
  <div class="faq">
    <details><summary>Máy đọc sách khác gì máy tính bảng?</summary><p>Máy đọc sách dùng màn hình E-Ink không phát sáng trực tiếp nên dịu mắt hơn, pin lâu hơn nhiều và ít gây xao nhãng.</p></details>
    <details><summary>Máy đọc được những định dạng sách nào?</summary><p>Phổ biến nhất là EPUB, PDF, MOBI. Tùy hãng máy sẽ hỗ trợ thêm các định dạng khác.</p></details>
    <details><summary>Tôi có cần đăng ký tài khoản không?</summary><p>Bạn có thể xem sản phẩm tự do. Cần đăng ký để đăng bài và bình luận trong diễn đàn.</p></details>
  </div></div></section>

<section class="cta"><div class="wrap"><h2>Sẵn sàng bắt đầu hành trình đọc sách?</h2><p>Tạo tài khoản miễn phí để tham gia cộng đồng Ebook World.</p>
  <a class="btn" href="<?= u('auth/register.php') ?>">Đăng ký ngay</a></div></section>
<?php require 'includes/footer.php';
