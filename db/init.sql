CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(150) NOT NULL
);

INSERT INTO usuarios (nombre, correo) VALUES
('Ana Lopez', 'ana@ejemplo.com'),
('Carlos Perez', 'carlos@ejemplo.com');
