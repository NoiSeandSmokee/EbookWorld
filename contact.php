<?php require 'includes/db.php'; $err = ''; $m = me();
$v = ['name' => $m['fullname'] ?? '', 'phone' => '', 'email' => $m['email'] ?? '',
      'message' => isset($_GET['p']) ? 'Tôi muốn được tư vấn về ' . $_GET['p'] . '.' : ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') { chk();
    foreach ($v as $k => $_) $v[$k] = trim((string)($_POST[$k] ?? ''));
    if (!$v['name'] || !$v['phone'] || !$v['message']) $err = 'Vui lòng nhập họ tên, số điện thoại và nội dung.';
    elseif ($v['email'] && !filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $err = 'Email không hợp lệ.';
    elseif (!preg_match('/^[0-9+ .-]{8,15}$/', $v['phone'])) $err = 'Số điện thoại không hợp lệ.';
    elseif (mb_strlen($v['message']) > 2000) $err = 'Nội dung quá dài (tối đa 2000 ký tự).';
    else { $db->prepare("INSERT INTO contacts(name,phone,email,message,created) VALUES(?,?,?,?,?)")->execute([$v['name'], $v['phone'], $v['email'], $v['message'], now()]);
        flash('Cảm ơn bạn! Lời nhắn đã được gửi thành công, chúng tôi sẽ phản hồi sớm.'); redirect('contact.php'); }
}
$title = 'Liên hệ'; require 'includes/header.php'; ?>
<div class="page"><h1>Liên hệ với chúng tôi</h1><p>Để lại lời nhắn, chúng tôi sẽ phản hồi sớm nhất</p></div>
<section><div class="wrap two">
  <div class="box"><?php if ($err) echo '<div class="er">' . e($err) . '</div>'; ?>
    <form method="post"><?= tok() ?>
      <label>Họ và tên</label><input name="name" value="<?= e($v['name']) ?>">
      <label>Số điện thoại</label><input name="phone" value="<?= e($v['phone']) ?>" placeholder="09xx xxx xxx">
      <label>Email (không bắt buộc)</label><input name="email" value="<?= e($v['email']) ?>">
      <label>Nội dung</label><textarea name="message" rows="5"><?= e($v['message']) ?></textarea>
      <p><button class="btn">Gửi lời nhắn</button></p></form></div>
  <div>
    <div class="box"><h3 style="margin-top:0">Thông tin liên hệ</h3>
      <p>📍 <?= CONTACT_ADDR ?></p><p>📞 <?= CONTACT_PHONE ?></p><p>✉️ <?= CONTACT_MAIL ?></p><p>🕘 Thứ 2 – Thứ 7: 8:00 – 18:00</p></div>
    <div class="box" style="margin-top:20px;text-align:center"><h4 style="margin-top:0">Ủng hộ mình 1 cốc cà phê ☕</h4>
      <img src="<?= u('assets/img/QR.jpg') ?>" alt="QR chuyển khoản" style="max-width:200px;margin:auto"></div>
  </div>
</div></section>
<?php require 'includes/footer.php';
