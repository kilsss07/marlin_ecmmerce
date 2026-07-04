-- =====================================================
-- fix_final.sql — Perbaikan skema database final
-- Jalankan sekali melalui phpMyAdmin atau MySQL CLI
-- =====================================================

USE `marlin_ecommerce`;

-- 1. Tambah kolom created_at ke tabel users jika belum ada
ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

-- 2. Buat tabel order_items untuk laporan penjualan yang akurat
--    (snapshot produk saat checkout, tidak bergantung pada tabel cart)
CREATE TABLE IF NOT EXISTS `order_items` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `order_id`     INT NOT NULL,
  `product_id`   INT NOT NULL,
  `nama_produk`  VARCHAR(150) NOT NULL,
  `harga`        DECIMAL(12,0) NOT NULL DEFAULT 0,
  `qty`          INT NOT NULL DEFAULT 1,
  `subtotal`     DECIMAL(14,0) NOT NULL DEFAULT 0,
  `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`)    REFERENCES `orders`(`id`)   ON DELETE CASCADE,
  FOREIGN KEY (`product_id`)  REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
