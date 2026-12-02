CREATE DATABASE IF NOT EXISTS ecomarket CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecomarket;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL, role ENUM('consumer','producer','admin') NOT NULL DEFAULT 'consumer',
 location VARCHAR(190) NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY, producer_id INT NOT NULL, name VARCHAR(160) NOT NULL,
 category VARCHAR(100) NOT NULL, description TEXT, price DECIMAL(10,2) NOT NULL,
 stock INT NOT NULL DEFAULT 0, image_url VARCHAR(500) NULL, origin_info TEXT NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (producer_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE orders (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, total DECIMAL(10,2) NOT NULL,
 status ENUM('pending','accepted','preparing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
 delivery_address TEXT NOT NULL, customer_note TEXT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE order_items (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NOT NULL,
 producer_id INT NOT NULL, quantity INT NOT NULL, unit_price DECIMAL(10,2) NOT NULL,
 subtotal DECIMAL(10,2) NOT NULL,
 FOREIGN KEY (order_id) REFERENCES orders(id), FOREIGN KEY (product_id) REFERENCES products(id),
 FOREIGN KEY (producer_id) REFERENCES users(id)
) ENGINE=InnoDB;
-- Después de registrar tu cuenta, convierte su rol en administrador:
-- UPDATE users SET role='admin' WHERE email='tu-correo@ejemplo.com';
-- Datos de ejemplo (reemplaza producer_id por el ID de una cuenta con rol producer):
-- INSERT INTO products (producer_id,name,category,description,price,stock,origin_info)
-- VALUES (2,'Miel artesanal','Alimentos','Miel producida localmente.',120.00,15,'Productor local; cosecha artesanal.');
