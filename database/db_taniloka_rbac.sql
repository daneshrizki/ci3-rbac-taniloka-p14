-- ============================================================================
-- TaniLoka Inventory — Starterkit CodeIgniter 3 berbasis RBAC
-- Basis data  : db_taniloka_rbac  (MySQL / MariaDB, InnoDB, utf8mb4)
-- Isi         : 4 tabel inti RBAC + 3 tabel topik (categories, products, stock_movements)
-- Data contoh : produk, harga, dan mutasi stok adalah DATA CONTOH untuk pengujian.
-- Aman dijalankan ulang: skrip ini menghapus lalu membuat ulang semua tabel (data kembali ke awal).
-- Akun demo   : lihat README.md (admin@mail.com / admin123, operator@mail.com / operator123)
-- ============================================================================
CREATE DATABASE IF NOT EXISTS `db_taniloka_rbac` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_taniloka_rbac`;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `stock_movements`, `products`, `categories`, `role_access_menu`, `menus`, `users`, `roles`;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------- INTI RBAC ----------
CREATE TABLE `roles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_name` VARCHAR(50) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_name` (`role_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login` DATETIME DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `menus` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `menu_name` VARCHAR(50) NOT NULL,
  `url` VARCHAR(50) NOT NULL,
  `icon` VARCHAR(60) NOT NULL DEFAULT 'fas fa-circle',
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_menus_url` (`url`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `role_access_menu` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` INT UNSIGNED NOT NULL,
  `menu_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_role_menu` (`role_id`, `menu_id`),
  KEY `idx_ram_menu` (`menu_id`),
  CONSTRAINT `fk_ram_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ram_menu` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- TOPIK: INVENTORI TOKO PERTANIAN ----------
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(80) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_name` (`category_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `sku` VARCHAR(30) NOT NULL,
  `product_name` VARCHAR(120) NOT NULL,
  `unit` VARCHAR(20) NOT NULL DEFAULT 'pcs',
  `price` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `stock` INT NOT NULL DEFAULT 0,
  `min_stock` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_sku` (`sku`),
  KEY `idx_products_category` (`category_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `stock_movements` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `movement_type` ENUM('masuk','keluar','koreksi') NOT NULL,
  `qty_change` INT NOT NULL,
  `stock_before` INT NOT NULL,
  `stock_after` INT NOT NULL,
  `note` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_sm_product` (`product_id`),
  KEY `idx_sm_user` (`user_id`),
  KEY `idx_sm_created` (`created_at`),
  CONSTRAINT `fk_sm_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sm_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- DATA AWAL ----------
INSERT INTO `roles` (`id`,`role_name`,`description`,`created_at`) VALUES
(1,'Administrator','Mengelola seluruh konfigurasi sistem, manajemen role, hak akses menu, akun pengguna, dan master data (produk dan kategori).','2026-12-01 08:00:00'),
(2,'Operator','Petugas gudang/toko yang melihat daftar produk dan mencatat mutasi stok (masuk, keluar, koreksi) tanpa mengubah master data.','2026-12-01 08:00:00');
-- Password di bawah ini sudah di-hash Bcrypt (password_hash PHP). Kata sandi asli ada di README.md.
INSERT INTO `users` (`id`,`role_id`,`name`,`email`,`password`,`is_active`,`last_login`,`created_at`) VALUES
(1,1,'Administrator TaniLoka','admin@mail.com','$2y$10$AZQlZrUFNo5ynHl35W1frO7gI/HKFgXEGge8A9mNvGBsLOpxA9mxq',1,NULL,'2026-12-01 08:00:00'),
(2,2,'Operator Gudang','operator@mail.com','$2y$10$tRAZWVxB9yJ7q5IZbBrX8uW7c0uWcmX4LRW15VWj2NIVTU/TOrFl2',1,NULL,'2026-12-01 08:00:00'),
(3,2,'Operator Nonaktif','nonaktif@mail.com','$2y$10$tRAZWVxB9yJ7q5IZbBrX8uW7c0uWcmX4LRW15VWj2NIVTU/TOrFl2',0,NULL,'2026-12-01 08:00:00');
INSERT INTO `menus` (`id`,`menu_name`,`url`,`icon`,`sort_order`,`is_active`) VALUES
(1,'Dashboard','dashboard','fas fa-gauge-high',1,1),
(2,'Data Produk','produk','fas fa-box',2,1),
(3,'Kategori Produk','kategori','fas fa-tags',3,1),
(4,'Mutasi Stok','stok','fas fa-right-left',4,1),
(5,'Manajemen Role','roles','fas fa-user-shield',5,1),
(6,'Manajemen User','users','fas fa-users',6,1),
(7,'Profil Saya','profile','fas fa-id-card',7,1);
INSERT INTO `role_access_menu` (`role_id`,`menu_id`) VALUES
(1,1),
(1,2),
(1,3),
(1,4),
(1,5),
(1,6),
(1,7),
(2,1),
(2,2),
(2,4),
(2,7);
INSERT INTO `categories` (`id`,`category_name`,`description`,`created_at`) VALUES
(1,'Pupuk','Pupuk kimia dan organik untuk tanaman pangan dan hortikultura.','2026-12-01 08:05:00'),
(2,'Benih','Benih padi, jagung, dan sayuran.','2026-12-01 08:05:00'),
(3,'Pestisida','Insektisida, herbisida, dan fungisida.','2026-12-01 08:05:00'),
(4,'Alat Pertanian','Peralatan kerja lahan dan penyemprotan.','2026-12-01 08:05:00'),
(5,'Pakan Ternak','Pakan ayam dan ternak kecil.','2026-12-01 08:05:00');
INSERT INTO `products` (`id`,`category_id`,`sku`,`product_name`,`unit`,`price`,`stock`,`min_stock`,`created_at`) VALUES
(1,1,'PPK-001','Pupuk Urea Non-Subsidi 50 kg','sak',385000.00,28,10,'2026-12-01 08:10:00'),
(2,1,'PPK-002','Pupuk NPK Phonska 50 kg','sak',295000.00,8,10,'2026-12-01 08:10:00'),
(3,1,'PPK-003','Pupuk Organik Kompos 25 kg','sak',65000.00,18,8,'2026-12-01 08:10:00'),
(4,2,'BNH-001','Benih Padi Inpari 32 (5 kg)','pak',78000.00,0,10,'2026-12-01 08:10:00'),
(5,2,'BNH-002','Benih Jagung Hibrida 1 kg','pak',120000.00,25,6,'2026-12-01 08:10:00'),
(6,2,'BNH-003','Benih Cabai Rawit 10 g','pak',25000.00,20,15,'2026-12-01 08:10:00'),
(7,3,'PST-001','Insektisida Sipermetrin 100 ml','botol',85000.00,7,8,'2026-12-01 08:10:00'),
(8,3,'PST-002','Herbisida Glifosat 1 liter','botol',95000.00,15,8,'2026-12-01 08:10:00'),
(9,3,'PST-003','Fungisida Mankozeb 500 g','pak',78000.00,0,6,'2026-12-01 08:10:00'),
(10,4,'ALT-001','Cangkul Baja Gagang Kayu','pcs',95000.00,9,5,'2026-12-01 08:10:00'),
(11,4,'ALT-002','Sprayer Gendong 16 Liter','pcs',285000.00,3,3,'2026-12-01 08:10:00'),
(12,5,'PKN-001','Pakan Ayam Starter 50 kg','sak',395000.00,11,6,'2026-12-01 08:10:00');
INSERT INTO `stock_movements` (`product_id`,`user_id`,`movement_type`,`qty_change`,`stock_before`,`stock_after`,`note`,`created_at`) VALUES
(1,1,'masuk',40,0,40,'Stok awal produk','2026-12-05 08:10:00'),
(2,1,'masuk',30,0,30,'Stok awal produk','2026-12-05 08:12:00'),
(3,1,'masuk',24,0,24,'Stok awal produk','2026-12-05 08:15:00'),
(4,1,'masuk',36,0,36,'Stok awal produk','2026-12-05 08:20:00'),
(5,1,'masuk',20,0,20,'Stok awal produk','2026-12-05 08:22:00'),
(6,1,'masuk',60,0,60,'Stok awal produk','2026-12-05 08:25:00'),
(7,1,'masuk',18,0,18,'Stok awal produk','2026-12-05 08:30:00'),
(8,1,'masuk',24,0,24,'Stok awal produk','2026-12-05 08:32:00'),
(9,1,'masuk',10,0,10,'Stok awal produk','2026-12-05 08:35:00'),
(10,1,'masuk',12,0,12,'Stok awal produk','2026-12-05 08:40:00'),
(11,1,'masuk',8,0,8,'Stok awal produk','2026-12-05 08:42:00'),
(12,1,'masuk',20,0,20,'Stok awal produk','2026-12-05 08:45:00'),
(4,2,'keluar',-14,36,22,'Penjualan harian','2026-12-07 09:10:00'),
(1,2,'keluar',-12,40,28,'Penjualan harian','2026-12-07 10:25:00'),
(2,2,'keluar',-10,30,20,'Penjualan harian','2026-12-08 09:30:00'),
(6,2,'keluar',-22,60,38,'Penjualan harian','2026-12-08 12:10:00'),
(7,2,'keluar',-7,18,11,'Penjualan harian','2026-12-09 10:05:00'),
(3,2,'keluar',-6,24,18,'Penjualan harian','2026-12-09 10:50:00'),
(10,2,'keluar',-3,12,9,'Penjualan harian','2026-12-09 15:15:00'),
(9,2,'keluar',-6,10,4,'Penjualan harian','2026-12-10 09:55:00'),
(5,2,'keluar',-5,20,15,'Penjualan harian','2026-12-10 11:40:00'),
(1,2,'keluar',-9,28,19,'Penjualan harian','2026-12-10 14:05:00'),
(12,2,'keluar',-5,20,15,'Penjualan harian','2026-12-11 10:20:00'),
(8,2,'keluar',-9,24,15,'Penjualan harian','2026-12-11 11:25:00'),
(2,2,'keluar',-8,20,12,'Penjualan harian','2026-12-11 13:20:00'),
(1,1,'masuk',20,19,39,'Penerimaan dari supplier','2026-12-12 09:40:00'),
(4,2,'keluar',-12,22,10,'Penjualan harian','2026-12-12 10:35:00'),
(11,2,'keluar',-3,8,5,'Penjualan harian','2026-12-12 11:00:00'),
(5,1,'masuk',10,15,25,'Penerimaan dari supplier','2026-12-13 09:05:00'),
(6,2,'keluar',-18,38,20,'Penjualan harian','2026-12-13 14:30:00'),
(2,2,'keluar',-4,12,8,'Penjualan harian','2026-12-13 15:45:00'),
(1,2,'keluar',-11,39,28,'Penjualan harian','2026-12-14 11:15:00'),
(7,2,'keluar',-4,11,7,'Penjualan harian','2026-12-14 13:50:00'),
(9,2,'keluar',-4,4,0,'Penjualan harian','2026-12-15 10:45:00'),
(4,2,'keluar',-10,10,0,'Penjualan harian','2026-12-15 16:00:00'),
(12,2,'keluar',-4,15,11,'Penjualan harian','2026-12-16 09:25:00'),
(11,2,'keluar',-2,5,3,'Penjualan harian','2026-12-16 14:40:00');
