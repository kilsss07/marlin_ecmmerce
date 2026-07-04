-- =====================================================
-- FIX & MIGRATION: Marlin E-Commerce
-- Jalankan sekali di phpMyAdmin → tab SQL
-- =====================================================

USE `marlin_ecommerce`;

-- 1. Fix nama gambar: spasi → underscore
UPDATE products SET gambar = REPLACE(gambar, ' ', '_');

-- 2. Tambah kolom metode_pengambilan ke tabel orders (nilai default: pickup)
ALTER TABLE `orders`
  ADD COLUMN IF NOT EXISTS `metode_pengambilan` ENUM('kirim','pickup') NOT NULL DEFAULT 'pickup' AFTER `status`;
