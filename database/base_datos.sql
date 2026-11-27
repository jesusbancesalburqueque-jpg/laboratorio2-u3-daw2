CREATE DATABASE IF NOT EXISTS `laboratorio_eav`
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `laboratorio_eav`;
SET NAMES utf8mb4;

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `atributos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `productos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_productos_categoria` (`id_categoria`),
  CONSTRAINT `fk_productos_categoria`
    FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `valores_productos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `producto_id` int(11) NOT NULL,
  `atributo_id` int(11) NOT NULL,
  `valor` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_producto_atributo` (`producto_id`, `atributo_id`),
  KEY `fk_valores_atributo` (`atributo_id`),
  CONSTRAINT `fk_valores_atributo`
    FOREIGN KEY (`atributo_id`) REFERENCES `atributos` (`id`),
  CONSTRAINT `fk_valores_producto`
    FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categorias` (`id`, `nombre`) VALUES
(1, 'Ropa de Hombre'),
(2, 'Teléfonos'),
(3, 'Calzado'),
(4, 'Laptops'),
(5, 'Accesorios'),
(6, 'Ropa de Mujer'),
(7, 'Tablets');

INSERT INTO `atributos` (`id`, `nombre`) VALUES
(1, 'Marca'),
(2, 'Color'),
(3, 'Talla'),
(4, 'Año'),
(5, 'Sist. Operativo'),
(6, 'Almacenamiento'),
(7, 'Material'),
(8, 'RAM'),
(9, 'Pantalla'),
(10, 'Batería'),
(11, 'Modelo');

INSERT INTO `productos` (`id`, `nombre`, `id_categoria`) VALUES
(1, 'Polo Casual', 1),
(2, 'Smartphone X1', 2),
(3, 'Zapatilla Deportiva', 3),
(4, 'Laptop Pro', 4),
(5, 'Mouse Inalámbrico', 5),
(6, 'Blusa Casual', 6),
(7, 'Tablet X', 7),
(8, 'Polo Deportivo', 1),
(9, 'Camisa Formal', 1),
(10, 'Smartphone X2', 2),
(11, 'Smartphone X3', 2),
(12, 'Zapatilla Urbana', 3),
(13, 'Laptop Air', 4),
(14, 'Laptop Gamer', 4),
(15, 'Teclado Compacto', 5),
(16, 'Blusa Elegante', 6),
(17, 'Tablet Mini', 7);

INSERT INTO `valores_productos` (`id`, `producto_id`, `atributo_id`, `valor`) VALUES
(1, 1, 1, 'Lacoste'),
(2, 1, 2, 'Rojo'),
(3, 1, 3, 'L'),
(4, 2, 1, 'Samsung'),
(5, 2, 4, '2025'),
(6, 2, 5, 'Android 15'),
(7, 2, 6, '256GB'),
(8, 2, 2, 'Azul'),
(9, 3, 7, 'Cuero'),
(10, 3, 1, 'Adidas'),
(11, 4, 8, '16GB'),
(12, 4, 9, '15 pulgadas'),
(13, 5, 11, 'M185'),
(14, 5, 1, 'Logitech'),
(15, 6, 7, 'Algodón'),
(16, 6, 2, 'Azul'),
(17, 7, 9, '11 pulgadas'),
(18, 7, 10, '8000 mAh'),
(19, 8, 1, 'Lacoste'),
(20, 8, 2, 'Azul'),
(21, 8, 3, 'M'),
(22, 8, 7, 'Algodón'),
(23, 9, 1, 'Zara'),
(24, 9, 2, 'Rojo'),
(25, 9, 3, 'L'),
(26, 9, 7, 'Algodón'),
(27, 10, 1, 'Samsung'),
(28, 10, 2, 'Negro'),
(29, 10, 4, '2026'),
(30, 10, 5, 'Android 15'),
(31, 10, 6, '128GB'),
(32, 11, 1, 'Xiaomi'),
(33, 11, 2, 'Azul'),
(34, 11, 4, '2025'),
(35, 11, 5, 'Android 14'),
(36, 11, 6, '256GB'),
(37, 12, 1, 'Nike'),
(38, 12, 2, 'Negro'),
(39, 12, 3, '42'),
(40, 12, 7, 'Tela'),
(41, 13, 1, 'Lenovo'),
(42, 13, 8, '8GB'),
(43, 13, 9, '14 pulgadas'),
(44, 13, 6, '256GB'),
(45, 14, 1, 'ASUS'),
(46, 14, 8, '16GB'),
(47, 14, 9, '15 pulgadas'),
(48, 14, 6, '512GB'),
(49, 15, 1, 'Logitech'),
(50, 15, 2, 'Blanco'),
(51, 15, 11, 'K380'),
(52, 16, 1, 'Zara'),
(53, 16, 2, 'Rojo'),
(54, 16, 3, 'M'),
(55, 16, 7, 'Seda'),
(56, 17, 1, 'Samsung'),
(57, 17, 9, '10 pulgadas'),
(58, 17, 10, '6000 mAh'),
(59, 17, 6, '128GB');