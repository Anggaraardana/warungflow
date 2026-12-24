-- ==========================================================
-- Database Schema & Dummy Data: WarungFlow
-- Kompatibel dengan MySQL / MariaDB (XAMPP phpMyAdmin)
-- ==========================================================

CREATE DATABASE IF NOT EXISTS warungflow
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE warungflow;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS menus;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Tabel: users (Password dummy default: '123456')
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('pemilik', 'kasir') NOT NULL DEFAULT 'kasir',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel: menus
CREATE TABLE menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    kategori ENUM('Makanan', 'Minuman', 'Camilan') NOT NULL DEFAULT 'Makanan',
    harga INT NOT NULL,
    tersedia TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabel: orders
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_antrean VARCHAR(10) NOT NULL,
    nama_pelanggan VARCHAR(100) NOT NULL DEFAULT 'Umum',
    total_harga INT NOT NULL DEFAULT 0,
    status ENUM('Diproses', 'Selesai') NOT NULL DEFAULT 'Diproses',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. Tabel: order_items
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_id INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal INT NOT NULL,
    catatan VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- DATA DUMMY
INSERT INTO users (nama, username, password, role) VALUES
('Pak Budi (Owner)', 'pemilik', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pemilik'),
('Rina (Kasir)', 'kasir1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'kasir');

INSERT INTO menus (id, nama_menu, kategori, harga, tersedia) VALUES
(1, 'Nasi Goreng Spesial', 'Makanan', 15000, 1),
(2, 'Mie Goreng Jawa', 'Makanan', 14000, 1),
(3, 'Ayam Geprek + Nasi', 'Makanan', 16000, 1),
(4, 'Nasi Telur Pontianak', 'Makanan', 12000, 1),
(5, 'Es Teh Manis', 'Minuman', 4000, 1),
(6, 'Es Jeruk Peras', 'Minuman', 5000, 1),
(7, 'Kopi Hitam Panas', 'Minuman', 6000, 1),
(8, 'Tahu Crispy', 'Camilan', 10000, 1),
(9, 'Bakso Urat Komplit', 'Makanan', 17000, 0);

INSERT INTO orders (id, no_antrean, nama_pelanggan, total_harga, status, created_at) VALUES
(1, 'A01', 'Meja 1 - Andi', 34000, 'Selesai', NOW() - INTERVAL 90 MINUTE),
(2, 'A02', 'Bungkus - Siti', 31000, 'Selesai', NOW() - INTERVAL 45 MINUTE),
(3, 'A03', 'Meja 3 - Dimas', 39000, 'Diproses', NOW() - INTERVAL 10 MINUTE),
(4, 'A04', 'Meja 5 - Raka', 26000, 'Diproses', NOW() - INTERVAL 3 MINUTE);

INSERT INTO order_items (order_id, menu_id, jumlah, subtotal, catatan) VALUES
(1, 1, 2, 30000, '1 pedas sedang, 1 tidak pedas'),
(1, 5, 1, 4000, 'Es sedikit'),
(2, 3, 1, 16000, 'Sambal dipisah'),
(2, 6, 1, 5000, NULL),
(2, 8, 1, 10000, NULL),
(3, 2, 1, 14000, 'Tanpa sawi'),
(3, 1, 1, 15000, 'Ekstra pedas'),
(3, 6, 2, 10000, NULL),
(4, 4, 1, 12000, 'Telur setengah matang'),
(4, 5, 1, 4000, NULL),
(4, 8, 1, 10000, 'Cabe rawit terpisah');
