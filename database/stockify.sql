CREATE DATABASE IF NOT EXISTS stockify_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stockify_db;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS stock_movements;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS suppliers;
DROP TABLE IF EXISTS categories;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(500) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE suppliers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NULL,
  phone VARCHAR(40) NULL,
  address VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_supplier_name(name)
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  sku VARCHAR(80) NOT NULL UNIQUE,
  description VARCHAR(1000) NULL,
  category_id INT UNSIGNED NOT NULL,
  supplier_id INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 0,
  minimum_stock INT UNSIGNED NOT NULL DEFAULT 5,
  unit_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_product_name(name),
  INDEX idx_product_category(category_id),
  INDEX idx_product_supplier(supplier_id),
  CONSTRAINT fk_products_category FOREIGN KEY(category_id) REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_products_supplier FOREIGN KEY(supplier_id) REFERENCES suppliers(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE stock_movements (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id INT UNSIGNED NOT NULL,
  movement_type ENUM('IN','OUT') NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  notes VARCHAR(500) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_movement_product(product_id),
  INDEX idx_movement_date(created_at),
  CONSTRAINT fk_movements_product FOREIGN KEY(product_id) REFERENCES products(id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories(name,description) VALUES
('Electronics','Electronic devices and accessories'),
('Office Supplies','Office and stationery items'),
('Furniture','Office furniture');

INSERT INTO suppliers(name,email,phone,address) VALUES
('Tech Source','sales@techsource.example','01000000001','Alexandria, Egypt'),
('Office Hub','contact@officehub.example','01000000002','Cairo, Egypt'),
('Modern Furnishings','info@modernfurnishings.example','01000000003','Giza, Egypt');

INSERT INTO products(name,sku,description,category_id,supplier_id,quantity,minimum_stock,unit_price) VALUES
('Wireless Mouse','STK-MOU-001','Wireless optical mouse',1,1,42,10,450.00),
('USB-C Hub','STK-HUB-002','Multiport USB-C hub',1,1,7,8,1250.00),
('A4 Paper Pack','STK-PAP-003','500 sheets A4 paper',2,2,120,20,180.00),
('Office Chair','STK-CHR-004','Ergonomic office chair',3,3,4,5,3900.00),
('Keyboard','STK-KEY-005','USB keyboard',1,1,25,8,620.00);

INSERT INTO stock_movements(product_id,movement_type,quantity,notes) VALUES
(1,'IN',42,'Opening stock'),
(2,'IN',7,'Opening stock'),
(3,'IN',120,'Opening stock'),
(4,'IN',4,'Opening stock'),
(5,'IN',25,'Opening stock');
