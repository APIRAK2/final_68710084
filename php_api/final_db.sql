CREATE DATABASE IF NOT EXISTS `final_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `final_db`;

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- Structure in the supplied database dump.
CREATE TABLE IF NOT EXISTS `employees` (
  `emp_id` int(8) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(128) NOT NULL,
  PRIMARY KEY (`emp_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `products` (
  `product_id` int(11) NOT NULL AUTO_INCREMENT,
  `product_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` text DEFAULT NULL,
  `stock` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- These tables are retained from the existing application so their CRUD pages
-- continue to work with the new database. They are created empty.
CREATE TABLE IF NOT EXISTS `assets` (
  `asset_id` int(11) NOT NULL AUTO_INCREMENT,
  `asset_code` varchar(50) NOT NULL COMMENT 'รหัสครุภัณฑ์',
  `asset_name` varchar(255) NOT NULL COMMENT 'ชื่อครุภัณฑ์',
  `purchase_date` date DEFAULT NULL COMMENT 'วันที่ซื้อ',
  `price` decimal(10,2) DEFAULT NULL COMMENT 'ราคา',
  `image` varchar(100) DEFAULT NULL COMMENT 'ชื่อไฟล์หรือ Path รูปภาพ',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`asset_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `contacts` (
  `contact_id` int(11) NOT NULL AUTO_INCREMENT,
  `subject` varchar(255) NOT NULL,
  `detail` text NOT NULL,
  `fullname` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`contact_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `customers` (
  `customer_id` int(8) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(128) NOT NULL,
  PRIMARY KEY (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Product and employee records from the supplied final_db.sql dump.
INSERT INTO `employees` (`emp_id`, `first_name`, `last_name`, `address`, `phone`, `image`, `username`, `password`) VALUES
(1, 'สมชาย', 'ใจดี', '123 ถนนสุขใจ กรุงเทพฯ', '0812345678', '1740206095_yao.png', 'manee', '4321'),
(2, 'วิชัย', 'สุขสม', '456 ถนนร่มเย็น เชียงใหม่', '0823456789', '1740206105_m02.jpg', 'mali', '4321'),
(4, 'อนันต์', 'เพชรแท้', '101 ถนนหอมหวน ภูเก็ต', '0845678901', '1740206128_m01.jpg', 'admin', '1234'),
(5, 'นภาพร', 'บัวงาม', '202 ถนนสายลม นครราชสีมา', '0856789012', '1740206140_p2.PNG', 'user2', '1234'),
(7, 'นงเยาว์ ', 'สอนจะโปะ', '200 หมู่ 2 ต.หนองไม้แดง อ.เมือง จ.ชลบุรี', '0398743690', '1740207536_yao.png', 'user', '1234')
ON DUPLICATE KEY UPDATE `first_name` = VALUES(`first_name`), `last_name` = VALUES(`last_name`), `address` = VALUES(`address`), `phone` = VALUES(`phone`), `image` = VALUES(`image`), `username` = VALUES(`username`), `password` = VALUES(`password`);

INSERT INTO `products` (`product_id`, `product_name`, `description`, `price`, `image`, `stock`, `created_at`) VALUES
(1, 'เสื้อยืดคอกลม', 'เสื้อยืดผ้าฝ้าย 100% สวมใส่สบาย', 199.00, '1795703684_1793385325_s3.webp', 50, '2026-09-04 16:44:40'),
(2, 'เสื้อยืดคอกลมสีดำ', 'เสื้อยืดคอกลมสีดำ  ใส่ได้ทุกโอกาศ', 500.00, '1795703733_1793385834_s2.webp', 30, '2026-09-04 16:44:40'),
(3, 'รองเท้าผ้าใบ', 'รองเท้าผ้าใบสีชมพู ใส่ได้ทุกโอกาส', 590.00, '1795703761_1793379748_p4.webp', 20, '2026-09-04 16:44:40'),
(4, 'กระเป๋าสะบาย', 'กระเป๋าสะบาย ลายตุ๊กตา', 750.00, '1795703798_1793385308_p3.jpg', 20, '2026-11-26 14:36:38'),
(5, 'ปากกา', 'ปากกา 1 กระปุ๊กลากสี', 250.00, '1795703846_1793385502_p5.webp', 24, '2026-11-26 14:37:26'),
(6, 'กระเป๋าสะพายหลัง', 'กระเป๋าสะพายหลังสีม่วง', 589.97, '1795703884_1793385381_p1.webp', 20, '2026-11-26 14:38:04')
ON DUPLICATE KEY UPDATE `product_name` = VALUES(`product_name`), `description` = VALUES(`description`), `price` = VALUES(`price`), `image` = VALUES(`image`), `stock` = VALUES(`stock`), `created_at` = VALUES(`created_at`);

ALTER TABLE `employees` AUTO_INCREMENT = 9;
ALTER TABLE `products` AUTO_INCREMENT = 7;
