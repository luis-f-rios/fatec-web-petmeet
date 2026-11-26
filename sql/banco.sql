DROP DATABASE IF EXISTS adocao_animais;
CREATE DATABASE adocao_animais;
USE adocao_animais;

CREATE TABLE niveis_usuario (
    id   TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome VARCHAR(30) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_nivel_nome (nome)
) ENGINE=InnoDB;

CREATE TABLE usuarios (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome       VARCHAR(100) NOT NULL,
    login      VARCHAR(50)  NOT NULL,
    senha_hash CHAR(64)     NOT NULL,
    salt       CHAR(64)     NOT NULL,
    email      VARCHAR(120) NOT NULL,
    telefone   VARCHAR(20)  NULL,
    nivel_id   TINYINT UNSIGNED NOT NULL,
    criado_em  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuario_login (login),
    UNIQUE KEY uq_usuario_email (email),
    CONSTRAINT fk_usuario_nivel FOREIGN KEY (nivel_id) REFERENCES niveis_usuario (id)
) ENGINE=InnoDB;

CREATE TABLE animais (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome          VARCHAR(60) NOT NULL,
    especie       ENUM('cachorro','gato','outro') NOT NULL,
    raca          VARCHAR(60) NULL,
    sexo          ENUM('M','F') NOT NULL,
    porte         ENUM('pequeno','medio','grande') NOT NULL,
    idade_meses   SMALLINT UNSIGNED NULL,
    descricao     TEXT NULL,
    status        ENUM('disponivel','em_processo','adotado') NOT NULL DEFAULT 'disponivel',
    cadastrado_por INT UNSIGNED NOT NULL,
    data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_animal_status (status),
    CONSTRAINT fk_animal_usuario FOREIGN KEY (cadastrado_por) REFERENCES usuarios (id)
) ENGINE=InnoDB;

CREATE TABLE animal_imagens (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    animal_id    INT UNSIGNED NOT NULL,
    nome_arquivo VARCHAR(255) NOT NULL,
    legenda      VARCHAR(150) NULL,
    enviado_em   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_imagem_animal (animal_id),
    CONSTRAINT fk_imagem_animal FOREIGN KEY (animal_id) REFERENCES animais (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE solicitacoes_adocao (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    animal_id        INT UNSIGNED NOT NULL,
    adotante_id      INT UNSIGNED NOT NULL,
    mensagem         TEXT NULL,
    status           ENUM('pendente','aprovada','recusada') NOT NULL DEFAULT 'pendente',
    data_solicitacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_sol_status (status),
    CONSTRAINT fk_sol_animal FOREIGN KEY (animal_id) REFERENCES animais (id) ON DELETE CASCADE,
    CONSTRAINT fk_sol_adotante FOREIGN KEY (adotante_id) REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO niveis_usuario (id, nome) VALUES
(1, 'Administrador'), (2, 'Voluntário'), (3, 'Adotante');

INSERT INTO usuarios (nome, login, senha_hash, salt, email, nivel_id)
VALUES ('Administrador', 'admin', SHA2(CONCAT('Admin@123', SHA2('admin', 256)), 256), SHA2('admin', 256), 'admin@adocao.local', 1);