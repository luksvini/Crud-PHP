-- Estrutura do banco usada pelo projeto (MySQL / MariaDB)
-- Importe com:  mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS _vagas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE _vagas;

CREATE TABLE IF NOT EXISTS vagas (
    id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titulo    VARCHAR(255) NOT NULL,
    descricao TEXT         NOT NULL,
    ativo     ENUM('s','n') NOT NULL DEFAULT 's',   -- 's' = ativa, 'n' = inativa
    data      DATETIME     NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
