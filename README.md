# 🚀 Hướng Dẫn Cài Đặt Café Aroma

Ứng dụng web bán cà phê hoàn chỉnh bằng PHP thuần + MySQL, chạy trên Laragon.

---

## ✅ Bước 1: Chuẩn bị thư mục

Copy thư mục `cafe-shop` vào thư mục web của Laragon:
```
C:\laragon\www\cafe-shop\
```

---

## ✅ Bước 2: Import Database

1. Mở **Laragon** → bật **Start All** (Apache + MySQL)
2. Vào **phpMyAdmin**: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
3. Click **Import** (hoặc tạo database mới tên `coffee_shop` trước)
4. Chọn file `database.sql` trong thư mục project → **Go**

Database sẽ tạo:
- Bảng: `users`, `admins`, `categories`, `products`, `orders`, `order_items`
- Dữ liệu mẫu: 5 danh mục, 17 sản phẩm
- 1 tài khoản admin: `admin` / `admin123`

---

## ✅ Bước 3: Kiểm tra cấu hình

Mở file `config/config.php` và kiểm tra:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Laragon mặc định
define('DB_PASS', '');           // Laragon mặc định để trống
define('DB_NAME', 'coffee_shop');
define('BASE_URL', 'http://localhost/cafe-shop');
```

> ⚠️ Nếu URL khác, sửa `BASE_URL` cho đúng.

---

## ✅ Bước 4: Truy cập ứng dụng

| Trang | URL |
|-------|-----|
| 🏠 Trang chủ | [http://localhost/cafe-shop/](http://localhost/cafe-shop/) |
| 📋 Thực đơn | [http://localhost/cafe-shop/menu.php](http://localhost/cafe-shop/menu.php) |
| 🛒 Giỏ hàng | [http://localhost/cafe-shop/cart.php](http://localhost/cafe-shop/cart.php) |
| 🔐 Đăng nhập | [http://localhost/cafe-shop/login.php](http://localhost/cafe-shop/login.php) |
| 👤 Đăng ký | [http://localhost/cafe-shop/register.php](http://localhost/cafe-shop/register.php) |
| ⚙️ Admin | [http://localhost/cafe-shop/admin/login.php](http://localhost/cafe-shop/admin/login.php) |

---

## ✅ Bước 5: Đăng nhập Admin

- **URL:** `http://localhost/cafe-shop/admin/login.php`
- **Tài khoản:** `admin`
- **Mật khẩu:** `admin123`

---

## 📁 Cấu trúc Project

```
cafe-shop/
├── 📄 database.sql              ← Import vào phpMyAdmin
├── 📄 index.php                 ← Trang chủ
├── 📄 menu.php                  ← Thực đơn
├── 📄 product.php               ← Chi tiết sản phẩm
├── 📄 cart.php                  ← Giỏ hàng
├── 📄 cart-action.php           ← Xử lý giỏ hàng
├── 📄 checkout.php              ← Thanh toán
├── 📄 order-success.php         ← Đặt hàng thành công
├── 📄 login.php / register.php  ← Đăng nhập / Đăng ký
├── 📄 logout.php / profile.php  ← Đăng xuất / Hồ sơ
│
├── 📁 config/
│   ├── config.php              ← Kết nối DB, hằng số
│   └── session.php             ← Quản lý session
│
├── 📁 includes/
│   ├── functions.php           ← Hàm dùng chung
│   ├── header.php              ← HTML head
│   ├── navbar.php              ← Thanh điều hướng
│   └── footer.php              ← Footer
│
├── 📁 assets/
│   ├── css/style.css           ← CSS tùy chỉnh
│   └── js/main.js              ← JavaScript
│
├── 📁 uploads/                 ← Ảnh sản phẩm upload
│
└── 📁 admin/                   ← Trang quản trị
    ├── login.php               ← Đăng nhập admin
    ├── logout.php
    ├── index.php               ← Dashboard
    ├── categories.php          ← Quản lý danh mục
    ├── products.php            ← Quản lý sản phẩm
    ├── orders.php              ← Quản lý đơn hàng
    ├── orders-detail.php       ← Chi tiết đơn hàng
    ├── users.php               ← Quản lý khách hàng
    ├── includes/
    │   └── admin-bootstrap.php ← Layout admin
    └── assets/css/admin.css    ← CSS admin
```

---

## 🛠️ Tính năng đã hoàn thiện

### Khách hàng
- ✅ Trang chủ với hero banner, sản phẩm nổi bật, danh mục, khuyến mãi
- ✅ Thực đơn lọc theo danh mục, tìm kiếm sản phẩm
- ✅ Chi tiết sản phẩm, chọn size S/M/L (giá tự động thay đổi)
- ✅ Giỏ hàng với AJAX cập nhật, xóa sản phẩm
- ✅ Thanh toán với form đầy đủ, chọn tiền mặt / chuyển khoản
- ✅ Đăng ký / Đăng nhập / Đăng xuất
- ✅ Hồ sơ khách hàng + lịch sử đơn hàng

### Admin
- ✅ Dashboard thống kê tổng quan
- ✅ CRUD Danh mục (thêm/sửa/xóa)
- ✅ CRUD Sản phẩm với upload ảnh
- ✅ Quản lý đơn hàng, cập nhật trạng thái
- ✅ Quản lý khách hàng

---

## ❓ Lỗi thường gặp

| Lỗi | Giải pháp |
|-----|-----------|
| Không kết nối được DB | Kiểm tra Laragon đang chạy MySQL và DB đã import |
| Trang trắng | Bật `display_errors` trong php.ini hoặc xem error log |
| Ảnh không hiện | Thư mục `uploads/` cần quyền ghi (chmod 755) |
| Lỗi 404 | Kiểm tra `BASE_URL` trong `config/config.php` |
