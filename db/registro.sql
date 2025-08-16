CREATE DATABASE IF NOT EXISTS registro_ayuntamiento;
USE registro_ayuntamiento;

-- Tabla para capturistas
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL
);

-- Tabla principal de registros
CREATE TABLE registros (
    folio INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    curp VARCHAR(18) NOT NULL UNIQUE,
    telefono VARCHAR(15) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    pass_correo VARCHAR(50) NOT NULL,
    usuario_llavemx VARCHAR(50) NOT NULL,
    pass_llavemx VARCHAR(50) NOT NULL,
    tiene_correo TINYINT(1) DEFAULT 0,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    capturista_id INT,
    FOREIGN KEY (capturista_id) REFERENCES usuarios(id)
);

-- Insertar usuario capturista inicial (usuario: admin, contraseña: admin123)
INSERT INTO usuarios (username, password, nombre_completo) 
VALUES ('admin', '$2y$10$N7Imvk/gH7vG7zI3ZDXqDeJQkQjN3ZAbY7WnN7LmR5w5uV1JvRt0a', 'Administrador Principal');