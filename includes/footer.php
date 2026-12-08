<footer class="foot"><div class="wrap">
  <div class="fgrid">
    <div><a class="logo" href="<?= u('index.php') ?>">📖 Ebook<b>World</b></a>
      <p>Website giới thiệu và tư vấn máy đọc sách E-Ink, kèm cộng đồng thảo luận cho người yêu sách.</p></div>
    <div><h4>Khám phá</h4><a href="<?= u('products.php') ?>">Máy đọc sách</a><a href="<?= u('labs.php') ?>">Lab thực hành</a><a href="<?= u('forum.php') ?>">Thảo luận</a></div>
    <div><h4>Tài khoản</h4><a href="<?= u('auth/login.php') ?>">Đăng nhập</a><a href="<?= u('auth/register.php') ?>">Đăng ký</a><a href="<?= u('contact.php') ?>">Liên hệ</a></div>
    <div><h4>Liên hệ</h4><span>📍 <?= CONTACT_ADDR ?></span><span>📞 <?= CONTACT_PHONE ?></span><span>✉️ <?= CONTACT_MAIL ?></span></div>
  </div>
  <div class="fbot"><span>© <?= date('Y') ?> <?= SITE_NAME ?></span></div>
</div></footer>
<script src="<?= u('assets/app.js') ?>"></script>
</body></html>
