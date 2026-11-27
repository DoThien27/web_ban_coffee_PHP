# ☕ Café Aroma — Website Bán Cà Phê (PHP & MySQL)

Ứng dụng web thương mại điện tử bán cà phê, trà và bánh ngọt xây dựng bằng **PHP thuần + MySQL (PDO)** với giao diện hiện đại theo phong cách **Modern Artisanal Roastery**.

---

## 📸 Giao diện ứng dụng

### Trang chủ
![Trang chủ Café Aroma](screenshots/home.png)

### Thực đơn & Bộ lọc sản phẩm
![Thực đơn Café Aroma](screenshots/menu.png)

### Chi tiết sản phẩm (Chọn Size S / M / L)
![Chi tiết sản phẩm Café Aroma](screenshots/product.png)

### Trang đăng nhập Quản trị viên (Admin)
![Đăng nhập Admin Café Aroma](screenshots/admin-login.png)

---

## 🛠️ Công nghệ sử dụng

- **Backend:** PHP 8.2+ (PDO, Session-based Auth & Cart)
- **Database:** MySQL / MariaDB (`utf8mb4_unicode_ci`)
- **Frontend:** HTML5, CSS3 (Custom Design System), JavaScript (AJAX Cart & Search), Bootstrap 5.3, Bootstrap Icons
- **Typography:** `Fraunces` & `Plus Jakarta Sans`

---

## 🚀 Hướng dẫn cài đặt & chạy dự án

### 1. Import cơ sở dữ liệu
1. Mở **XAMPP** hoặc **Laragon** và khởi động **MySQL** (và **Apache** nếu chạy qua `htdocs`/`www`).
2. Import file `database.sql` thông qua **phpMyAdmin** hoặc dòng lệnh MySQL:
   ```bash
   mysql -u root < database.sql
   ```
   File `database.sql` sẽ tự tạo database `cafe-shop` cùng các bảng:
   - `admins`, `users`, `categories`, `products`, `orders`, `order_items`
   - Dữ liệu mẫu: **5 danh mục**, **17 sản phẩm** và **1 tài khoản admin**.

### 2. Kiểm tra cấu hình (`config/config.php`)
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cafe-shop');
define('BASE_URL', 'http://localhost:8080/cafe-shop');
```

### 3. Chạy ứng dụng
- **Cách 1 (PHP Built-in Server):** Chạy lệnh tại thư mục cha của `cafe-shop`:
  ```bash
  php -S localhost:8080
  ```
- **Cách 2 (XAMPP / Laragon):** Đặt thư mục `cafe-shop` vào `htdocs/` hoặc `www/` và cập nhật lại `BASE_URL` cho khớp cổng Apache.

---

## 🔗 Đường dẫn truy cập

| Trang | URL |
|---|---|
| 🏠 Trang chủ | `http://localhost:8080/cafe-shop/index.php` |
| 📋 Thực đơn | `http://localhost:8080/cafe-shop/menu.php` |
| 🛒 Giỏ hàng | `http://localhost:8080/cafe-shop/cart.php` |
| 🔐 Đăng nhập / Đăng ký | `http://localhost:8080/cafe-shop/login.php` · `register.php` |
| ⚙️ Quản trị (Admin) | `http://localhost:8080/cafe-shop/admin/login.php` |

- **Tài khoản Admin mặc định:** `admin` / `admin123`

---

## ✨ Tính năng chính

### Khách hàng
- **Trang chủ & Thực đơn:** Lọc theo danh mục, tìm kiếm trực tiếp theo tên món.
- **Chi tiết sản phẩm:** Chọn kích cỡ **S (-15%) / M (Chuẩn) / L (+20%)** với giá tự động cập nhật theo size.
- **Giỏ hàng AJAX:** Thêm sản phẩm nhanh, tăng/giảm số lượng và xóa món không cần tải lại trang.
- **Thanh toán & Tài khoản:** Hỗ trợ thanh toán tiền mặt hoặc chuyển khoản, đăng ký/đăng nhập, xem hồ sơ và lịch sử đơn hàng.

### Quản trị viên (Admin)
- **Dashboard:** Thống kê đơn hàng, doanh thu hôm nay / tổng doanh thu, sản phẩm, khách hàng và biểu đồ doanh thu 7 ngày.
- **Quản lý Danh mục & Sản phẩm:** Thêm, sửa, xóa kèm upload hình ảnh.
- **Quản lý Đơn hàng & Khách hàng:** Xem chi tiết đơn hàng và cập nhật trạng thái xử lý.

---

## 📁 Cấu trúc thư mục

```text
cafe-shop/
├── admin/                  # Trang quản trị (Dashboard, CRUD sản phẩm/danh mục/đơn hàng/khách hàng)
├── assets/
│   ├── css/style.css       # Giao diện chính
│   └── js/main.js          # AJAX giỏ hàng, tìm kiếm, hiệu ứng
├── config/
│   ├── config.php          # Kết nối PDO & hằng số cấu hình
│   └── session.php         # Khởi tạo session
├── includes/               # Header, Navbar, Footer & Helper functions
├── screenshots/            # Ảnh chụp giao diện minh họa
├── uploads/                # Thư mục lưu ảnh sản phẩm upload
├── database.sql            # Schema & dữ liệu mẫu MySQL
└── *.php                   # Các trang khách hàng (index, menu, product, cart, checkout, auth, profile)
```
