CREATE DATABASE IF NOT EXISTS catalogo_libros CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catalogo_libros;

CREATE TABLE IF NOT EXISTS categorias (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS libros (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(180) NOT NULL,
  autor VARCHAR(150) NOT NULL,
  categoria_id INT UNSIGNED NOT NULL,
  anio SMALLINT UNSIGNED NULL,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_libros_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT IGNORE INTO categorias (id, nombre) VALUES
(1, 'Ingeniería'), (2, 'Educación'), (3, 'Salud');

INSERT IGNORE INTO usuarios (nombre, usuario, password_hash) VALUES
('Administrador de prueba', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
('Editor de prueba', 'editor', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.');

INSERT INTO libros (titulo, autor, categoria_id, anio)
SELECT datos.titulo, datos.autor, datos.categoria_id, datos.anio
FROM (
  SELECT 'Introducción a los sistemas de información' titulo, 'James A. O’Brien' autor, 1 categoria_id, 2011 anio UNION ALL
  SELECT 'Fundamentos de bases de datos', 'Abraham Silberschatz', 1, 2019 UNION ALL
  SELECT 'Clean Code', 'Robert C. Martin', 1, 2008 UNION ALL
  SELECT 'Estructuras de datos y algoritmos', 'Alfred V. Aho', 1, 1983 UNION ALL
  SELECT 'Diseño de software', 'Roger S. Pressman', 1, 2014 UNION ALL
  SELECT 'Cómo aprendemos', 'Benedict Carey', 2, 2014 UNION ALL
  SELECT 'Pedagogía del oprimido', 'Paulo Freire', 2, 1970 UNION ALL
  SELECT 'Aprendizaje visible', 'John Hattie', 2, 2009 UNION ALL
  SELECT 'Anatomía y fisiología humana', 'Elaine N. Marieb', 3, 2018 UNION ALL
  SELECT 'Salud pública: conceptos y práctica', 'Liam J. Donaldson', 3, 2004
) AS datos
WHERE NOT EXISTS (SELECT 1 FROM libros WHERE libros.titulo = datos.titulo);
