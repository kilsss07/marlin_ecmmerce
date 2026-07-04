-- ============================================================
-- fix_semua.sql — Jalankan di phpMyAdmin → Database marlin_ecommerce → tab SQL
-- ============================================================

USE `marlin_ecommerce`;

-- Fix 1: Nama gambar dengan spasi → underscore
UPDATE products SET gambar = REPLACE(gambar, ' ', '_');

-- Fix 2: Kolom metode_pengambilan (jalankan jika belum ada)
ALTER TABLE `orders`
  ADD COLUMN IF NOT EXISTS `metode_pengambilan`
  ENUM('kirim','pickup') NOT NULL DEFAULT 'pickup' AFTER `status`;

-- Verifikasi hasil (lihat semua gambar setelah fix)
SELECT id, nama_produk, gambar FROM products ORDER BY id;
