CREATE DATABASE IF NOT EXISTS user_management_completo
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE user_management_completo;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario',
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_usuarios_nome (nome),
    INDEX idx_usuarios_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS historico_acoes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id INT UNSIGNED NULL,
    acao VARCHAR(40) NOT NULL,
    descricao VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_historico_admin
      FOREIGN KEY (admin_id) REFERENCES usuarios(id)
      ON DELETE SET NULL,
    INDEX idx_historico_criado_em (criado_em)
) ENGINE=InnoDB;
