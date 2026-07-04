-- =====================================================
-- Database: marlin_ecommerce
-- Dibuat untuk Marlin Store E-Commerce
-- =====================================================

CREATE DATABASE IF NOT EXISTS `marlin_ecommerce`
  CHARACTER SET utf8
  COLLATE utf8_general_ci;

USE `marlin_ecommerce`;

-- =====================================================
-- Tabel: users
-- =====================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id`       INT AUTO_INCREMENT PRIMARY KEY,
  `nama`     VARCHAR(100) NOT NULL,
  `email`    VARCHAR(100) DEFAULT NULL,
  `no_wa`    VARCHAR(20)  NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role`     ENUM('admin','user') NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Admin default (email: admin@marlin.com | password: admin123)
INSERT IGNORE INTO `users` (`id`, `nama`, `email`, `no_wa`, `password`, `role`)
VALUES (1, 'Admin Marlin', 'admin@marlin.com', '085773174533', 'admin123', 'admin');

-- =====================================================
-- Tabel: products
-- =====================================================
CREATE TABLE IF NOT EXISTS `products` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `nama_produk` VARCHAR(150) NOT NULL,
  `deskripsi`   TEXT DEFAULT NULL,
  `harga`       DECIMAL(12,0) NOT NULL DEFAULT 0,
  `stok`        INT NOT NULL DEFAULT 0,
  `gambar`      VARCHAR(255) DEFAULT NULL,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- =====================================================
-- Tabel: cart
-- =====================================================
CREATE TABLE IF NOT EXISTS `cart` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT NOT NULL,
  `product_id` INT NOT NULL,
  `qty`        INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`)    REFERENCES `users`(`id`)    ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- =====================================================
-- Tabel: orders
-- =====================================================

CREATE TABLE IF NOT EXISTS `orders` (
  `id`                  INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`             INT NOT NULL,
  `total`               DECIMAL(14,0) NOT NULL DEFAULT 0,
  `status`              ENUM('pending','paid','done','cancelled') NOT NULL DEFAULT 'pending',
  `metode_pengambilan`  ENUM('kirim','pickup') NOT NULL DEFAULT 'pickup',
  `created_at`          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
