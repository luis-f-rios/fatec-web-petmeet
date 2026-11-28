DROP DATABASE IF EXISTS db_adocao;
CREATE DATABASE db_adocao CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;/*permite acentos*/
USE db_adocao;

CREATE TABLE IF NOT EXISTS usuario(
    id_usuario INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome_usuario VARCHAR(255) NOT NULL,
    login_usuario VARCHAR(255) NOT NULL,
    senha_usuario CHAR(64) NOT NULL,/*senha_usuario=SHA-256(senha+salt), salt_usuario=SHA-256(login)*/
    salt_usuario CHAR(64) NOT NULL,
    email_usuario VARCHAR(255) NOT NULL,
    telefone_usuario VARCHAR(20),
    nivel_usuario INT NOT NULL DEFAULT 3,/*1=admin, 2=ong, 3=usuario comum*/
    UNIQUE(login_usuario),
    UNIQUE(email_usuario)
)AUTO_INCREMENT = 1;

/*criar primeiro admin*/
INSERT INTO usuario(id_usuario, nome_usuario, login_usuario, senha_usuario, salt_usuario, email_usuario, nivel_usuario) 
VALUES (1, "Administrador", "admin", SHA2(CONCAT("Admin@123", SHA2("admin", 256)), 256), SHA2("admin", 256), "admin@email.com", 1);
/*login do admin: admin, senha: Admin@123*/

CREATE TABLE IF NOT EXISTS animal(
    id_animal INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome_animal VARCHAR(255) NOT NULL,
    especie_animal VARCHAR(50) NOT NULL,
    raca_animal VARCHAR(255),
    sexo_animal VARCHAR(10) NOT NULL,
    porte_animal VARCHAR(20) NOT NULL,
    idade_animal INT,
    descricao_animal TEXT,
    descricao_ong TEXT,/*descricao que a ONG vai atualizar regularmente*/
    status_animal VARCHAR(20) NOT NULL DEFAULT "disponivel",
    imagem_animal VARCHAR(255),
    id_usuario INT NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
)AUTO_INCREMENT = 1;

CREATE TABLE IF NOT EXISTS adocao(
    id_adocao INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    mensagem_adocao TEXT,
    status_adocao VARCHAR(20) NOT NULL DEFAULT "pendente",
    data_adocao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_animal INT NOT NULL,
    id_usuario INT NOT NULL,
    UNIQUE(id_animal, id_usuario),
    FOREIGN KEY (id_animal) REFERENCES animal(id_animal) ON DELETE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON DELETE CASCADE
)AUTO_INCREMENT = 1;