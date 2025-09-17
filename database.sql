-- database.sql - FerrMundial (cabecera + detalle, claves naturales)
CREATE DATABASE IF NOT EXISTS ferrmundial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ferrmundial;

CREATE TABLE vendedores (
  documento VARCHAR(30) PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  telefono VARCHAR(50)
);

CREATE TABLE compradores (
  documento VARCHAR(30) PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  telefono VARCHAR(50)
);

CREATE TABLE materiales (
  codigo_material VARCHAR(60) PRIMARY KEY,
  nombre VARCHAR(200) NOT NULL,
  valor_unitario DECIMAL(18,2) NOT NULL DEFAULT 0
);

CREATE TABLE ventas (
  id_venta INT AUTO_INCREMENT PRIMARY KEY,
  documento_vendedor VARCHAR(30) NOT NULL,
  documento_comprador VARCHAR(30) NOT NULL,
  fecha_venta DATETIME NOT NULL,
  valor_total DECIMAL(18,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (documento_vendedor) REFERENCES vendedores(documento),
  FOREIGN KEY (documento_comprador) REFERENCES compradores(documento),
  INDEX idx_fecha_venta (fecha_venta)
);

CREATE TABLE detalle_ventas (
  id_detalle INT AUTO_INCREMENT PRIMARY KEY,
  id_venta INT NOT NULL,
  codigo_material VARCHAR(60) NOT NULL,
  cantidad INT NOT NULL,
  valor_unitario DECIMAL(18,2) NOT NULL,
  valor_total DECIMAL(18,2) NOT NULL,
  FOREIGN KEY (id_venta) REFERENCES ventas(id_venta) ON DELETE CASCADE,
  FOREIGN KEY (codigo_material) REFERENCES materiales(codigo_material),
  INDEX idx_id_venta (id_venta)
);
