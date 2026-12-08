<?php
/**
 * includes/db.php
 * - Khởi tạo session, kết nối SQLite, tạo bảng + dữ liệu mẫu (lần chạy đầu tiên)
 * - Chứa các hàm dùng chung: bảo mật (CSRF), đăng nhập/phân quyền, upload, hiển thị...
 * Yêu cầu: PHP >= 7.4 với PDO SQLite + mbstring (XAMPP mặc định đã có).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
date_default_timezone_set('Asia/Ho_Chi_Minh');

/* ================= THÔNG TIN WEBSITE (sửa tại đây) ================= */
const SITE_NAME     = 'Ebook World';
const OWNER_INFO    = 'Họ tên: Ngô Minh Hoàng · MSSV: DH52300599';
const OWNER_CLASS   = 'Nhóm 17 · Thứ 5 – Ca 2';
const CONTACT_ADDR  = '180 Cao Lỗ, phường Chánh Hưng';
const CONTACT_PHONE = '0902 846 088';
const CONTACT_MAIL  = 'ngominhhoang1815@gmail.com';
const ADMIN_DEFAULT_PASS = 'admin123';   // mật khẩu admin khi tạo CSDL lần đầu (đổi trong trang Hồ sơ)
const CATS = [
    'chung'      => '💬 Thảo luận chung',
    'tuvan'      => '🛒 Tư vấn chọn máy',
    'kinhnghiem' => '⭐ Review & kinh nghiệm',
    'sach'       => '📚 Chia sẻ sách hay',
    'lab'        => '🧪 Hỏi đáp Lab',
];
define('ROOT', dirname(__DIR__));

/* Đường dẫn gốc của website (chạy ở localhost/ebookworld hay ở thư mục gốc đều được) */
$__d = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$__d = preg_replace('#/(admin|auth)$#', '', $__d);
define('BASE', rtrim($__d, '/'));

/* ================= KẾT NỐI CSDL ================= */
$dbFile = ROOT . '/data/ebook.sqlite';
if (!is_dir(dirname($dbFile))) mkdir(dirname($dbFile), 0775, true);
$db = new PDO('sqlite:' . $dbFile, null, null, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$db->exec('PRAGMA foreign_keys = ON');
$db->exec("
CREATE TABLE IF NOT EXISTS users(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT NOT NULL UNIQUE COLLATE NOCASE,
  email TEXT NOT NULL UNIQUE COLLATE NOCASE,
  fullname TEXT NOT NULL,
  password TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'user',
  status TEXT NOT NULL DEFAULT 'active',
  bio TEXT DEFAULT '',
  created TEXT);
CREATE TABLE IF NOT EXISTS products(
  id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, brand TEXT, price INTEGER,
  img TEXT, summary TEXT, description TEXT, created TEXT);
CREATE TABLE IF NOT EXISTS contacts(
  id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, phone TEXT, email TEXT,
  message TEXT, handled INTEGER DEFAULT 0, created TEXT);
CREATE TABLE IF NOT EXISTS labs(
  id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT, description TEXT,
  week TEXT, file TEXT, link TEXT, created TEXT);
CREATE TABLE IF NOT EXISTS topics(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  category TEXT, title TEXT, body TEXT,
  pinned INTEGER DEFAULT 0, views INTEGER DEFAULT 0, created TEXT);
CREATE TABLE IF NOT EXISTS posts(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  topic_id INTEGER NOT NULL REFERENCES topics(id) ON DELETE CASCADE,
  user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  body TEXT, created TEXT);
CREATE TABLE IF NOT EXISTS topic_likes(
  user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  topic_id INTEGER NOT NULL REFERENCES topics(id) ON DELETE CASCADE,
  PRIMARY KEY(user_id, topic_id));
");

/* ================= DỮ LIỆU MẪU (chỉ chạy khi CSDL trống) ================= */
function seed(PDO $db) {
    $t = function ($d) { return date('Y-m-d H:i:s', strtotime($d)); };

    // Tài khoản: admin / admin123  |  demo, lananh, minhkhoa / demo123
    $iu = $db->prepare("INSERT INTO users(username,email,fullname,password,role,bio,created) VALUES(?,?,?,?,?,?,?)");
    $iu->execute(['admin', 'admin@ebookworld.local', 'Quản trị viên', password_hash(ADMIN_DEFAULT_PASS, PASSWORD_DEFAULT), 'admin', 'Quản trị viên Ebook World.', $t('-14 days')]);
    $pw = password_hash('demo123', PASSWORD_DEFAULT);
    $iu->execute(['demo', 'demo@ebookworld.local', 'Tài khoản Demo', $pw, 'user', 'Tài khoản dùng để trình diễn website.', $t('-10 days')]);
    $iu->execute(['lananh', 'lananh@ebookworld.local', 'Trần Lan Anh', $pw, 'user', 'Mọt sách, đang dùng Kindle.', $t('-9 days')]);
    $iu->execute(['minhkhoa', 'minhkhoa@ebookworld.local', 'Lê Minh Khoa', $pw, 'user', 'Sinh viên CNTT, thích đọc sách kỹ năng.', $t('-7 days')]);

    $ip = $db->prepare("INSERT INTO products(name,brand,price,img,summary,description,created) VALUES(?,?,?,?,?,?,?)");
    foreach ([
        ['Kobo Clara HD', 'Kobo', 3200000, 'assets/img/kobo.jpg', 'Màn hình 6 inch 300ppi, đèn ComfortLight chỉnh được ánh sáng.',
         "Màn hình E-Ink 6 inch độ phân giải cao 300ppi\nĐèn nền ComfortLight chỉnh được ánh sáng và nhiệt màu\nPin dùng được nhiều tuần cho mỗi lần sạc\nBộ nhớ đủ chứa hàng nghìn đầu sách"],
        ['Kindle Paperwhite 6', 'Amazon', 4500000, 'assets/img/ppw6.png', 'Màn hình E-Ink chống chói, chống nước, pin dùng nhiều tuần.',
         "Dòng máy đọc sách phổ biến nhất của Amazon\nMàn hình chống chói như giấy thật, đèn nền điều chỉnh được\nChống nước, có thể đọc sách ở bể bơi hay bồn tắm\nHỗ trợ Wi-Fi, ghi chú và đồng bộ thư viện sách"],
        ['BOOX Leaf 2', 'BOOX', 6900000, 'assets/img/boox.png', 'Chạy Android, màn hình 7 inch, có nút lật trang vật lý.',
         "Chạy Android, cài được nhiều ứng dụng đọc khác nhau\nMàn hình E-Ink 7 inch, có nút lật trang vật lý dùng một tay\nHỗ trợ đọc PDF, EPUB, MOBI và nhiều định dạng khác\nPhù hợp người cần đọc tài liệu, ghi chú nhiều"],
    ] as $i => $r) { $r[] = $t('-' . (12 - $i) . ' days'); $ip->execute($r); }

    $db->prepare("INSERT INTO labs(title,description,week,file,link,created) VALUES(?,?,?,?,?,?)")->execute([
        'Lab mẫu – Ước tính số sách đọc mỗi năm',
        'Bài lab mẫu viết bằng PHP: nhập số trang đọc mỗi ngày để tính số cuốn sách đọc được trong năm. Hãy thay bằng các bài lab của bạn trong trang Quản trị.',
        'Tuần 1', null, 'labs/lab-mau/index.php', $t('-6 days')]);

    // Diễn đàn mẫu: [user_id, danh mục, tiêu đề, nội dung, ghim, lượt xem, thời gian, [trả lời...]]
    $it = $db->prepare("INSERT INTO topics(user_id,category,title,body,pinned,views,created) VALUES(?,?,?,?,?,?,?)");
    $ir = $db->prepare("INSERT INTO posts(topic_id,user_id,body,created) VALUES(?,?,?,?)");
    $lk = $db->prepare("INSERT OR IGNORE INTO topic_likes(user_id,topic_id) VALUES(?,?)");
    $topics = [
        [1, 'chung', 'Nội quy & hướng dẫn sử dụng diễn đàn', "Chào mừng bạn đến với diễn đàn Ebook World!\n\n1. Hãy tôn trọng các thành viên khác.\n2. Đăng bài đúng chuyên mục.\n3. Không spam, không quảng cáo.\n\nChúc bạn có những giờ phút đọc sách thật vui.", 1, 120, '-13 days', [
            [2, 'Cảm ơn ban quản trị, diễn đàn nhìn rất gọn gàng!', '-12 days']], [2, 3]],
        [2, 'tuvan', 'Nên mua Kindle Paperwhite hay Kobo Clara HD?', "Mình đang phân vân giữa hai máy này, chủ yếu đọc tiểu thuyết và thỉnh thoảng đọc PDF.\nMọi người có kinh nghiệm cho mình xin lời khuyên với ạ.", 0, 86, '-5 days', [
            [3, 'Mình dùng Kindle 2 năm rồi, kho sách Amazon rất tiện. Nhưng nếu bạn hay đọc EPUB thì Kobo hỗ trợ tốt hơn.', '-5 days'],
            [1, 'Bạn có thể xem trang chi tiết từng máy ở mục Máy đọc sách để so sánh thêm nhé.', '-4 days'],
            [2, 'Cảm ơn mọi người, mình nghiêng về Kobo vì hay đọc EPUB.', '-4 days']], [1, 3, 4]],
        [3, 'kinhnghiem', 'Review sau 3 tháng dùng BOOX Leaf 2', "Ưu điểm: chạy Android nên cài được nhiều app, nút lật trang rất tiện.\nNhược điểm: giá hơi cao và màn hình E-Ink hay bị ghosting khi mở app nặng.\nTổng thể mình vẫn hài lòng vì đọc PDF rất ổn.", 0, 54, '-3 days', [
            [4, 'Bài review hữu ích quá, cảm ơn bạn!', '-3 days']], [2, 4]],
        [4, 'sach', 'Gợi ý sách hay để bắt đầu thói quen đọc', "Mình đang muốn tạo thói quen đọc mỗi ngày 20 trang.\nMọi người gợi ý giúp vài cuốn dễ đọc, dễ vào để bắt đầu với.", 0, 41, '-2 days', [
            [3, '“Atomic Habits” và “Nhà giả kim” là hai cuốn rất dễ bắt đầu.', '-2 days'],
            [2, 'Mình thêm “Đắc nhân tâm” nữa nhé.', '-1 days']], [3]],
        [4, 'lab', 'Mọi người nộp lab môn lập trình web chưa?', "Mình đang làm phần diễn đàn cho bài cuối kỳ, bạn nào đã làm phần phân quyền admin/user chưa chia sẻ cách làm với.", 0, 23, '-1 days', [
            [2, 'Mình dùng cột role trong bảng users, kiểm tra ở đầu mỗi trang quản trị.', '-1 days']], [2]],
    ];
    foreach ($topics as $tp) {
        $it->execute([$tp[0], $tp[1], $tp[2], $tp[3], $tp[4], $tp[5], $t($tp[6])]);
        $tid = $db->lastInsertId();
        foreach ($tp[7] as $r) $ir->execute([$tid, $r[0], $r[1], $t($r[2])]);
        foreach ($tp[8] as $uid) $lk->execute([$uid, $tid]);
    }
}
if (!$db->query("SELECT COUNT(*) FROM users")->fetchColumn()) seed($db);

/* ================= HÀM TIỆN ÍCH ================= */
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($n) { return number_format((int)$n, 0, ',', '.') . '₫'; }
function now() { return date('Y-m-d H:i:s'); }
function u($p = '') { return BASE . '/' . ltrim($p, '/'); }           // tạo URL tuyệt đối trong site
function redirect($p) { header('Location: ' . (preg_match('#^(https?:)?//#', $p) ? $p : u($p))); exit; }
function ago($t) {
    $d = time() - strtotime($t);
    if ($d < 60) return 'vừa xong';
    if ($d < 3600) return floor($d / 60) . ' phút trước';
    if ($d < 86400) return floor($d / 3600) . ' giờ trước';
    if ($d < 2592000) return floor($d / 86400) . ' ngày trước';
    return date('d/m/Y', strtotime($t));
}
function avatar($name, $size = 40) {
    $name = trim((string)$name) ?: '?';
    $parts = preg_split('/\s+/u', $name);
    $ini = mb_strtoupper(mb_substr(end($parts), 0, 1));
    $hue = crc32($name) % 360;
    return '<span class="av" style="width:' . $size . 'px;height:' . $size . 'px;font-size:' . round($size * .42) . 'px;background:hsl(' . $hue . ',55%,42%)">' . e($ini) . '</span>';
}

/* --- Bảo mật: CSRF --- */
function csrf() { if (empty($_SESSION['t'])) $_SESSION['t'] = bin2hex(random_bytes(16)); return $_SESSION['t']; }
function tok() { return '<input type="hidden" name="t" value="' . csrf() . '">'; }
function chk() { if (!hash_equals($_SESSION['t'] ?? '', (string)($_POST['t'] ?? ''))) die('Phiên làm việc không hợp lệ, hãy quay lại và tải lại trang.'); }

/* --- Thông báo nhanh (flash) --- */
function flash($msg, $type = 'ok') { $_SESSION['flash'][] = [$type, $msg]; }
function show_flash() {
    foreach ($_SESSION['flash'] ?? [] as $f) echo '<div class="' . e($f[0]) . '">' . e($f[1]) . '</div>';
    unset($_SESSION['flash']);
}

/* --- Đăng nhập & phân quyền --- */
function me() {
    global $db; static $u = false;
    if ($u !== false) return $u;
    $u = null;
    if (!empty($_SESSION['uid'])) {
        $s = $db->prepare("SELECT * FROM users WHERE id=?"); $s->execute([$_SESSION['uid']]);
        $r = $s->fetch();
        if ($r && $r['status'] === 'active') $u = $r; else unset($_SESSION['uid']);
    }
    return $u;
}
function is_admin() { $m = me(); return $m && $m['role'] === 'admin'; }
function need_login() {
    if (!me()) { $_SESSION['back'] = $_SERVER['REQUEST_URI']; flash('Vui lòng đăng nhập để tiếp tục.', 'er'); redirect('auth/login.php'); }
}
function need_admin() {
    need_login();
    if (!is_admin()) { flash('Bạn không có quyền truy cập khu vực quản trị.', 'er'); redirect('index.php'); }
}

/* --- Upload file an toàn: kiểm tra đuôi file, dung lượng, ảnh thật --- */
function upload($f, $dir, $allowed, $maxMB = 10) {
    if (empty($f['name']) || ($f['error'] ?? 1) !== UPLOAD_ERR_OK || $f['size'] > $maxMB * 1048576) return null;
    $x = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($x, $allowed, true)) return null;
    if (in_array($x, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) && !@getimagesize($f['tmp_name'])) return null;
    $d = ROOT . '/' . $dir; if (!is_dir($d)) mkdir($d, 0775, true);
    $n = bin2hex(random_bytes(6)) . '.' . $x;
    return move_uploaded_file($f['tmp_name'], "$d/$n") ? "$dir/$n" : null;
}
function rm_upload($rel) { if ($rel && strpos($rel, 'uploads/') === 0) @unlink(ROOT . '/' . $rel); }

/* --- Thẻ sản phẩm dùng lại ở nhiều trang --- */
function card($p) {
    return '<a class="card rv" href="' . u('product.php?id=' . (int)$p['id']) . '"><div class="im"><img src="' . e(u($p['img'])) . '" alt="' . e($p['name']) . '" loading="lazy"></div>'
        . '<div class="cb"><small>' . e($p['brand']) . '</small><h3>' . e($p['name']) . '</h3><p>' . e($p['summary']) . '</p>'
        . '<div class="pr">' . money($p['price']) . '<span>Xem chi tiết →</span></div></div></a>';
}
