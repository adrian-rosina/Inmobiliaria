-- Base de datos práctica Inmobiliaria (DAW) — entrega
-- Importar: phpMyAdmin (Importar) o consola: mysql -u root -p < inmobiliaria.sql
-- Incluye: 3 usuarios, 10 pisos (Valladolid), 5 ventas. Pisos 1-5 vendidos (sin foto).
-- Pisos 6-10 en venta (fotos: img/pisos/i6.jpg … i10.jpg).

DROP DATABASE IF EXISTS inmobiliaria;
CREATE DATABASE inmobiliaria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inmobiliaria;

CREATE TABLE usuario (
  usuario_id INT(5) NOT NULL AUTO_INCREMENT,
  nombres VARCHAR(35) NOT NULL,
  correo VARCHAR(100) NOT NULL,
  clave VARCHAR(255) NOT NULL,
  tipo_usuario VARCHAR(20) NOT NULL,
  PRIMARY KEY (usuario_id),
  UNIQUE KEY uq_correo (correo)
);

-- Pisos: se añade vendido (0=disponible, 1=vendido) para no borrar el registro al comprar.
CREATE TABLE pisos (
  Codigo_piso INT NOT NULL AUTO_INCREMENT,
  calle VARCHAR(40) NOT NULL,
  numero INT NOT NULL,
  piso INT NOT NULL,
  puerta VARCHAR(5) NOT NULL,
  cp INT NOT NULL,
  metros INT NOT NULL,
  zona VARCHAR(15) DEFAULT NULL,
  precio FLOAT NOT NULL,
  imagen VARCHAR(100) NOT NULL,
  usuario_id INT(5) DEFAULT NULL,
  vendido TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (Codigo_piso),
  CONSTRAINT fk_piso_usuario FOREIGN KEY (usuario_id) REFERENCES usuario (usuario_id)
    ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE comprados (
  usuario_comprador INT(5) NOT NULL,
  Codigo_piso INT NOT NULL,
  Precio_final FLOAT NOT NULL,
  PRIMARY KEY (usuario_comprador, Codigo_piso),
  CONSTRAINT fk_comp_comprador FOREIGN KEY (usuario_comprador) REFERENCES usuario (usuario_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_comp_piso FOREIGN KEY (Codigo_piso) REFERENCES pisos (Codigo_piso)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- Datos de prueba para entrega (3 usuarios, 10 pisos, 5 ventas en comprados).
-- Contraseña de los 3 usuarios: 123456 (hash bcrypt).
INSERT INTO usuario (nombres, correo, clave, tipo_usuario) VALUES
('Administrador', 'administrador@gmail.com', '$2y$12$1N3Pef9rCfFSVPI00w5g0uPnHGqZCQEfUQsTseuigp9iVOSSQasLW', 'administrador'),
('Comprador', 'comprador@gmail.com', '$2y$12$1N3Pef9rCfFSVPI00w5g0uPnHGqZCQEfUQsTseuigp9iVOSSQasLW', 'comprador'),
('Vendedor', 'vendedor@gmail.com', '$2y$12$1N3Pef9rCfFSVPI00w5g0uPnHGqZCQEfUQsTseuigp9iVOSSQasLW', 'vendedor');

-- 10 pisos en Valladolid. Los 5 primeros vendidos (imagen sin_foto). Del 6 al 10: fotos en img/pisos/.
INSERT INTO pisos (calle, numero, piso, puerta, cp, metros, zona, precio, imagen, usuario_id, vendido) VALUES
('Paseo Zorrilla', 78, 3, 'B', 47007, 72, 'Centro', 189000, 'sin_foto.svg', 3, 1),
('Acera de Recoletas', 15, 2, 'A', 47004, 54, 'Centro', 142500, 'sin_foto.svg', 3, 1),
('Calle Santiago', 22, 5, 'D', 47001, 91, 'Centro', 215000, 'sin_foto.svg', 3, 1),
('Duque de la Victoria', 30, 1, 'Izq', 47002, 67, 'La Campana', 138000, 'sin_foto.svg', 3, 1),
('Calle Recondo', 8, 4, 'F', 47003, 74, 'Centro', 165000, 'sin_foto.svg', 3, 1),
('Calle Gamazo', 4, 1, 'B', 47004, 81, 'Centro', 152000, 'pisos/i6.jpg', 3, 0),
('Teresa Gil', 12, 3, 'C', 47005, 63, 'Delicias', 118000, 'pisos/i7.jpg', NULL, 0),
('Calle Constitucion', 45, 2, 'A', 47006, 58, 'Circular', 124900, 'pisos/i8.jpg', 3, 0),
('Avda Salamanca', 120, 7, 'A', 47008, 88, 'Huerta Rey', 198000, 'pisos/i9.jpg', NULL, 0),
('Macias Picavea', 6, 0, 'A', 47011, 49, 'Pajarillos', 97500, 'pisos/i10.jpg', 3, 0);

-- 5 ventas (comprador = usuario 2; precio final negociado)
INSERT INTO comprados (usuario_comprador, Codigo_piso, Precio_final) VALUES
(2, 1, 187500),
(2, 2, 140800),
(2, 3, 212000),
(2, 4, 136500),
(2, 5, 163200);
