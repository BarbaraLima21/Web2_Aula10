CREATE DATABASE IF NOT EXISTS barrefertas CHARACTER SET utf8mb4;
USE barrefertas;
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200),
    email VARCHAR(200) UNIQUE,
    senha VARCHAR(255)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS ofertas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    nome VARCHAR(200),
    descricao TEXT,
    foto VARCHAR(500),
    link VARCHAR(500),
    valor DECIMAL(10,2)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS comentarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    id_oferta INT,
    comentario TEXT
) ENGINE=InnoDB;
