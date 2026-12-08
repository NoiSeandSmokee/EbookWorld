# Ebook World – Website máy đọc sách (PHP + SQLite)

## Chạy trên máy (XAMPP)
1. Giải nén thư mục `ebookworld` vào `C:\xampp\htdocs\`.
2. Bật Apache trong XAMPP (không cần MySQL – dùng SQLite, CSDL tự tạo ở lần chạy đầu).
3. Mở http://localhost/ebookworld/

Hoặc dùng PHP built-in: `cd ebookworld && php -S localhost:8000`

Yêu cầu: PHP >= 7.4, bật `pdo_sqlite` và `mbstring`.

## Tài khoản mẫu
| Vai trò | Tài khoản | Mật khẩu |
|---|---|---|
| Quản trị | admin | admin123 |
| Thành viên | demo / lananh / minhkhoa | demo123 |

Để tạo lại dữ liệu mẫu từ đầu: xóa file `data/ebook.sqlite` rồi tải lại trang.

## Cấu trúc
- `index.php, products.php, product.php, labs.php, contact.php` – trang công khai
- `auth/` – đăng nhập, đăng ký, đăng xuất · `profile.php` – hồ sơ cá nhân
- `forum.php, forum_new.php, topic.php` – diễn đàn thảo luận
- `admin/` – quản trị: tổng quan, sản phẩm, lab, thành viên, diễn đàn, liên hệ
- `includes/db.php` – kết nối CSDL, tạo bảng, hàm dùng chung (sửa thông tin cá nhân ở đầu file)
- `labs/` – chép các bài lab PHP của bạn vào đây, rồi thêm trong Quản trị → Lab (ô "đường dẫn")
- `uploads/` – file upload · `data/` – CSDL SQLite (đã chặn truy cập trực tiếp)

## Đưa lên GitHub
```
cd ebookworld
git init
git add .
git commit -m "Ebook World - website máy đọc sách"
git branch -M main
git remote add origin https://github.com/<ten-ban>/ebookworld.git
git push -u origin main
```
(GitHub Pages KHÔNG chạy được PHP, GitHub chỉ để lưu mã nguồn.)

## Hosting để thầy truy cập
**Cách 1 – Hosting PHP miễn phí (khuyên dùng, dữ liệu được giữ lại):** Byethost / InfinityFree.
Upload toàn bộ nội dung thư mục `ebookworld` vào `htdocs` bằng FTP (FileZilla). Đảm bảo thư mục `data/` và `uploads/` có quyền ghi (chmod 755/775).
Kiểm tra hosting có bật SQLite: tạo file `info.php` chứa `<?php phpinfo();` và tìm "pdo_sqlite" (xóa file sau khi xem).

**Cách 2 – Render.com (dùng Dockerfile có sẵn):** New → Web Service → chọn repo GitHub → Runtime: Docker.
Lưu ý: gói miễn phí không có ổ đĩa lưu trữ nên CSDL và file upload bị reset khi dịch vụ khởi động lại.

## Trước khi cho thầy vào
- Đăng nhập admin, đổi mật khẩu `admin123` ở trang Hồ sơ.
- Gửi thầy tài khoản demo trong báo cáo.
