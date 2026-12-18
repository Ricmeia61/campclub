-- Campclub v0.0.1 - importe no phpMyAdmin (aba "Importar") ou cole na aba SQL
CREATE DATABASE IF NOT EXISTS campclub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campclub;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  telefone VARCHAR(20) NOT NULL,
  senha_hash VARCHAR(255) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS censo (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  quadra VARCHAR(20) NOT NULL,
  lote VARCHAR(20) NOT NULL,
  tipo_moradia ENUM('casa','apartamento') NOT NULL,
  mais_de_uma_casa_no_lote TINYINT(1) NOT NULL DEFAULT 0,
  qtd_casas_no_lote INT NOT NULL DEFAULT 1,
  qtd_pessoas INT NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;
