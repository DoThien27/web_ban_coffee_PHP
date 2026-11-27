-- ====================================================
-- Coffee Shop Database
-- Database: coffee_shop
-- ====================================================

CREATE DATABASE IF NOT EXISTS `cafe-shop`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `cafe-shop`;

-- ====================================================
-- Table: admins
-- ====================================================
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================================
-- Table: users
-- ====================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(15),
  `password` VARCHAR(255) NOT NULL,
  `address` TEXT,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================================
-- Table: categories
-- ====================================================
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `icon` VARCHAR(50) DEFAULT 'bi-cup-hot',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================================
-- Table: products
-- ====================================================
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `price` DECIMAL(10,0) NOT NULL DEFAULT 0,
  `image` VARCHAR(255) DEFAULT 'default.jpg',
  `description` TEXT,
  `stock` INT NOT NULL DEFAULT 100,
  `is_featured` TINYINT(1) DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================================
-- Table: orders
-- ====================================================
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `customer_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(15) NOT NULL,
  `address` TEXT NOT NULL,
  `note` TEXT,
  `total_amount` DECIMAL(12,0) NOT NULL DEFAULT 0,
  `payment_method` ENUM('cash','transfer') DEFAULT 'cash',
  `status` ENUM('pending','confirmed','preparing','delivering','completed','cancelled') DEFAULT 'pending',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================================
-- Table: order_items
-- ====================================================
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `product_name` VARCHAR(200) NOT NULL,
  `size` VARCHAR(10) DEFAULT 'M',
  `quantity` INT NOT NULL DEFAULT 1,
  `price` DECIMAL(10,0) NOT NULL DEFAULT 0,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================================
-- Sample Data: Admins
-- Password: admin123
-- ====================================================
INSERT INTO `admins` (`username`, `password`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ====================================================
-- Sample Data: Categories
-- ====================================================
INSERT INTO `categories` (`name`, `description`, `icon`) VALUES
('Cà Phê Truyền Thống', 'Cà phê phin đặc trưng Việt Nam, đậm đà và thơm ngon', 'bi-cup-hot'),
('Cà Phê Máy', 'Espresso, Cappuccino, Latte - phong cách Ý hiện đại', 'bi-cup'),
('Trà', 'Trà xanh, trà đào, trà sữa các loại thơm mát', 'bi-flower1'),
('Đá Xay', 'Thức uống đá xay mát lạnh, nhiều vị hấp dẫn', 'bi-snow'),
('Bánh Ngọt', 'Bánh ngọt tươi, kết hợp hoàn hảo cùng cà phê', 'bi-cake');

-- ====================================================
-- Sample Data: Products
-- ====================================================
INSERT INTO `products` (`category_id`, `name`, `price`, `image`, `description`, `stock`, `is_featured`) VALUES
-- Cà Phê Truyền Thống (category_id = 1)
(1, 'Cà Phê Đen', 25000, 'cf-den.jpg', 'Cà phê phin đen nguyên chất, đậm đà hương vị đặc trưng Việt Nam. Được pha từ hạt cà phê Robusta tuyển chọn.', 100, 1),
(1, 'Cà Phê Sữa', 30000, 'cf-sua.jpg', 'Cà phê phin kết hợp cùng sữa đặc thơm ngon, ngọt dịu. Thức uống quen thuộc của người Việt.', 100, 1),
(1, 'Bạc Xỉu', 32000, 'bac-xiu.jpg', 'Cà phê sữa nhiều sữa ít cà phê, vị ngọt thanh, thích hợp cho người không quen uống đắng.', 100, 0),
(1, 'Cà Phê Trứng', 45000, 'cf-trung.jpg', 'Cà phê trứng đặc sản Hà Nội, lòng đỏ trứng đánh kem mịn phủ lên cà phê đậm đà.', 80, 1),
-- Cà Phê Máy (category_id = 2)
(2, 'Espresso', 35000, 'espresso.jpg', 'Cà phê espresso chuẩn Ý, đậm đặc và thơm nồng. Nền tảng của mọi thức uống cà phê hiện đại.', 100, 0),
(2, 'Cappuccino', 55000, 'cappuccino.jpg', 'Espresso, sữa hấp và bọt sữa mịn theo tỷ lệ 1:1:1 chuẩn Ý. Vị béo thơm, cân bằng hoàn hảo.', 100, 1),
(2, 'Caffe Latte', 55000, 'latte.jpg', 'Espresso với lượng sữa hấp nhiều hơn, vị nhẹ nhàng và béo ngậy. Thích hợp buổi sáng.', 100, 0),
(2, 'Caramel Macchiato', 65000, 'caramel-macchiato.jpg', 'Espresso, vanila, sữa và siro caramel. Hương vị ngọt ngào với lớp caramel đặc trưng.', 100, 1),
-- Trà (category_id = 3)
(3, 'Trà Đào Cam Sả', 45000, 'tra-dao.jpg', 'Trà xanh hòa quyện cùng đào tươi, cam và sả thơm mát. Giải nhiệt tuyệt vời.', 100, 1),
(3, 'Trà Sữa Trân Châu', 50000, 'tra-sua.jpg', 'Trà sữa thơm ngon với trân châu đen dẻo dai. Bùng nổ hương vị trong từng ngụm.', 100, 1),
(3, 'Trà Xanh Matcha', 55000, 'matcha.jpg', 'Matcha Nhật Bản nguyên chất pha cùng sữa tươi. Vị chát nhẹ, màu xanh đẹp mắt.', 100, 0),
-- Đá Xay (category_id = 4)
(4, 'Đá Xay Cà Phê', 55000, 'daxay-cf.jpg', 'Cà phê Espresso đá xay mịn, béo ngậy và mát lạnh. Lý tưởng cho ngày hè oi bức.', 100, 0),
(4, 'Đá Xay Chocolate', 60000, 'daxay-choco.jpg', 'Chocolate Bỉ đá xay kem tươi, ngọt ngào và mát lạnh. Thức uống yêu thích của trẻ em.', 100, 1),
(4, 'Đá Xay Dâu Tây', 60000, 'daxay-dau.jpg', 'Dâu tây tươi xay cùng sữa và kem, màu hồng đẹp mắt, vị chua ngọt dễ chịu.', 80, 0),
-- Bánh Ngọt (category_id = 5)
(5, 'Bánh Tiramisu', 55000, 'tiramisu.jpg', 'Bánh Tiramisu Ý kinh điển với mascarpone và cà phê espresso. Vị đắng ngọt hài hòa.', 50, 1),
(5, 'Bánh Croissant', 35000, 'croissant.jpg', 'Bánh sừng bò kiểu Pháp, lớp vỏ giòn rụm bên ngoài, mềm xốp bên trong. Tuyệt vời khi ăn kèm cà phê.', 50, 0),
(5, 'Cheesecake Dâu', 65000, 'cheesecake.jpg', 'Cheesecake phủ coulis dâu tươi, vị béo ngậy xen lẫn chua ngọt nhẹ nhàng.', 40, 1);
