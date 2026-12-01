-- 1. Tabla Maestra: Usuarios
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(30) DEFAULT 'Administrador'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Tabla Maestra: Categorías
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabla Maestra Relacionada: Productos (enlazada con Categorías)
CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(120) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    imagen VARCHAR(255) NULL,
    id_categoria INT NOT NULL,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Tabla Maestra: Clientes
CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    dni_ruc VARCHAR(15) NOT NULL,
    nombre VARCHAR(120) NOT NULL,
    telefono VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Tabla Transaccional: Ventas
CREATE TABLE ventas (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_usuario INT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    subtotal DECIMAL(10,2) NOT NULL,
    igv DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Tabla Transaccional: Detalle de Ventas
CREATE TABLE detalle_ventas (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    importe DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_venta) REFERENCES ventas(id_venta),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- DATOS INICIALES PARA TECHSTORE
-- ==========================================

INSERT INTO usuarios (nombre, usuario, password, rol) VALUES 
('Administrador TechStore', 'admin', '1234', 'Administrador'),
('Carlos Mendoza', 'vendedor1', '1234', 'Vendedor');

INSERT INTO categorias (nombre) VALUES 
('Laptops'), 
('Periféricos'), 
('Monitores'), 
('Audio');

INSERT INTO productos (codigo, nombre, precio, stock, imagen, id_categoria) VALUES
('TEC001', 'Laptop Lenovo IdeaPad 15.6" Ryzen 5', 2450.00, 10, 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=500&q=80', 1),
('TEC002', 'Mouse Gamer Logitech G203 Lightsync', 115.00, 35, 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=500&q=80', 2),
('TEC003', 'Teclado Mecánico Redragon Kumara K552', 185.00, 25, 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=500&q=80', 2),
('TEC004', 'Monitor Samsung 24" Full HD 75Hz', 540.00, 14, 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=500&q=80', 3),
('TEC005', 'Audífonos HyperX Cloud Stinger Core', 195.00, 20, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&q=80', 4);

INSERT INTO clientes (dni_ruc, nombre, telefono) VALUES
('00000000', 'Cliente General', '999999999'),
('72458912', 'Valeria Quispe Torres', '987654321'),
('20601234567', 'Inversiones Digitales S.A.C.', '951753852');