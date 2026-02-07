-- =============================================
-- AnyPlace - Base de datos MySQL
-- Proyecto final - Aplicación de reservas y pedidos
-- =============================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Crear base de datos
DROP DATABASE IF EXISTS anyplace;
CREATE DATABASE anyplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE anyplace;

-- ---------------------------------------------
-- Tabla: users (usuarios y administradores de restaurantes)
-- ---------------------------------------------
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('cliente', 'restaurante') NOT NULL DEFAULT 'cliente',
    phone VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Tabla: restaurants (restaurantes, 1 por usuario rol restaurante)
-- ---------------------------------------------
CREATE TABLE restaurants (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    type VARCHAR(100) DEFAULT NULL COMMENT 'Ej: Mariscos, Pizzería',
    city VARCHAR(100) NOT NULL,
    address VARCHAR(500) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    email VARCHAR(255) DEFAULT NULL,
    hours VARCHAR(100) DEFAULT NULL COMMENT 'Ej: 11:00 - 23:00',
    capacity INT UNSIGNED DEFAULT 0,
    image_url VARCHAR(500) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    status ENUM('Activo', 'Pendiente', 'Inactivo') NOT NULL DEFAULT 'Activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_city (city),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Tabla: dishes (platos / menú por restaurante)
-- ---------------------------------------------
CREATE TABLE dishes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    INDEX idx_restaurant (restaurant_id)
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Tabla: tables (mesas por restaurante)
-- ---------------------------------------------
CREATE TABLE `tables` (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT UNSIGNED NOT NULL,
    number INT UNSIGNED NOT NULL COMMENT 'Número de mesa',
    capacity INT UNSIGNED NOT NULL DEFAULT 4,
    state ENUM('Libre', 'Reservada', 'Ocupada') NOT NULL DEFAULT 'Libre',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    UNIQUE KEY uk_restaurant_table (restaurant_id, number),
    INDEX idx_restaurant_state (restaurant_id, state)
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Tabla: orders (pedidos / reservas)
-- ---------------------------------------------
CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL COMMENT 'Cliente que hace el pedido',
    restaurant_id INT UNSIGNED NOT NULL,
    table_id INT UNSIGNED DEFAULT NULL COMMENT 'Mesa asignada si aplica',
    status ENUM('pendiente', 'confirmado', 'en_preparacion', 'entregado', 'cancelado') NOT NULL DEFAULT 'pendiente',
    total DECIMAL(10, 2) DEFAULT 0.00,
    notes TEXT DEFAULT NULL,
    reservation_date DATE DEFAULT NULL COMMENT 'Para reservas de mesa',
    reservation_time TIME DEFAULT NULL,
    reservation_people INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    FOREIGN KEY (table_id) REFERENCES `tables`(id) ON DELETE SET NULL,
    INDEX idx_restaurant (restaurant_id),
    INDEX idx_user (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Tabla: order_details (líneas del pedido)
-- ---------------------------------------------
CREATE TABLE order_details (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    dish_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    unit_price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (dish_id) REFERENCES dishes(id) ON DELETE CASCADE,
    INDEX idx_order (order_id)
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------
-- Datos iniciales (para pruebas)
-- Contraseña por defecto: password
-- ---------------------------------------------
INSERT INTO users (name, email, password, role, phone) VALUES
('Administrador Principal', 'admin@anyplace.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'restaurante', '0998887777'),
('Juan Pérez', 'juan@client.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente', '0987654321'),
('María García', 'maria@client.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente', '0991122333');

INSERT INTO restaurants (user_id, name, type, city, address, phone, email, hours, capacity, image_url, description, status) VALUES
(1, 'La Nueva Parrilla', 'Comida típica', 'Quito', 'Av. Principal 123', '099888777', 'contacto@lanuevaparrilla.com', '11:00 - 23:00', 48, 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd', 'Especializados en carnes a la parrilla con recetas tradicionales.', 'Activo');

INSERT INTO `tables` (restaurant_id, number, capacity, state) VALUES
(1, 1, 4, 'Libre'),
(1, 2, 2, 'Reservada'),
(1, 3, 6, 'Ocupada');

INSERT INTO dishes (restaurant_id, name, description, price) VALUES
(1, 'Parrillada mixta', 'Carnes a la parrilla con guarniciones', 15.00),
(1, 'Seco de chivo', 'Plato tradicional ecuatoriano', 12.50),
(1, 'Costillas BBQ', 'Costillas en salsa barbacoa', 13.00);
