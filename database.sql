-- Crear base de datos con soporte para tildes y caracteres especiales
CREATE DATABASE IF NOT EXISTS sistema_ventas
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE sistema_ventas;

-- Tabla de Usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'empleado', 'cliente') DEFAULT 'cliente',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabla de Categorías
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    descripcion TEXT
) ENGINE=InnoDB;

-- Tabla de Productos
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    nombre VARCHAR(120) NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_producto_categoria
        FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Datos iniciales de prueba
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Juan Pérez', 'juan@ejemplo.com', '123456', 'admin'),
('María Gómez', 'maria@ejemplo.com', '123456', 'empleado');

INSERT INTO categorias (nombre, descripcion) VALUES
('Electrónica', 'Dispositivos, accesorios y computación'),
('Oficina', 'Papelería y mobiliario de escritorio');

INSERT INTO productos (categoria_id, nombre, precio, stock) VALUES
(1, 'Teclado Mecánico RGB', 185.50, 15),
(1, 'Mouse Inalámbrico', 65.00, 30),
(2, 'Silla Ergonómica', 450.00, 8);
