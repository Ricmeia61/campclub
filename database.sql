<<<<<<< HEAD
-- Campclub v0.0.3 - cria um banco NOVO (campclub003). Os bancos antigos não são tocados.
CREATE DATABASE IF NOT EXISTS campclub003 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campclub003;
=======
-- Campclub v0.0.8 - cria um banco NOVO (campclub007). Os bancos antigos não são tocados.
CREATE DATABASE IF NOT EXISTS campclub007 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campclub007;
>>>>>>> 530b0f4 (Atualização completa do CampClub)

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  idade TINYINT UNSIGNED NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  telefone VARCHAR(20) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL,
  perfil ENUM('adm','morador','comerciante') NOT NULL,
  status ENUM('em_analise','aceito','recusado') NOT NULL DEFAULT 'em_analise',
  associado_status ENUM('nao','em_analise','aceito','recusado') NOT NULL DEFAULT 'nao',
  numero_cadastro INT NULL UNIQUE,
  alto_escalao ENUM('nao','solicitado','liberado','bloqueado') NOT NULL DEFAULT 'nao',
  trocar_senha TINYINT(1) NOT NULL DEFAULT 0,
  tentativas INT NOT NULL DEFAULT 0,
  bloqueado_ate DATETIME NULL,
<<<<<<< HEAD
=======
  totp_segredo VARCHAR(32) NULL,
  totp_codigos TEXT NULL,
  totp_ultimo BIGINT NOT NULL DEFAULT 0,
>>>>>>> 530b0f4 (Atualização completa do CampClub)
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS censo (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL UNIQUE,
  quadra VARCHAR(20) NOT NULL,
  lote VARCHAR(20) NOT NULL,
  tipo_moradia ENUM('casa','apartamento') NOT NULL,
  mais_de_uma_casa TINYINT(1) NOT NULL DEFAULT 0,
  qtd_casas INT NOT NULL DEFAULT 1,
  qtd_pessoas INT NOT NULL,
  atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comercios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL UNIQUE,
  nome_comercio VARCHAR(120) NOT NULL,
  ramo VARCHAR(80) NOT NULL,
  cnpj VARCHAR(14) NULL,
  endereco VARCHAR(200) NOT NULL,
  descricao VARCHAR(1000) NULL,
  atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- tipo: 'documento' (comprovantes etc.) ou 'foto_comercio' (foto opcional da loja/barraquinha)
CREATE TABLE IF NOT EXISTS documentos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  tipo ENUM('documento','foto_comercio') NOT NULL DEFAULT 'documento',
  nome_original VARCHAR(150) NOT NULL,
  arquivo VARCHAR(80) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS anuncios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(120) NOT NULL,
  texto VARCHAR(1000) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

<<<<<<< HEAD
-- Login ADM: usuário ADM0, senha inicial ADM (o sistema OBRIGA a trocar no primeiro acesso)
INSERT IGNORE INTO usuarios (nome,email,telefone,senha_hash,perfil,status,trocar_senha)
VALUES ('Administrador','ADM0','00000000000','$2b$10$nU9VwCafcrZcJYGk4qUSE.H3.GVAiBpXPhLjjCIrr5h2z5iTNcFdK','adm','aceito',1);
=======
-- Administrador: criado por criar_admin.php (sem senha padrão)
>>>>>>> 530b0f4 (Atualização completa do CampClub)
