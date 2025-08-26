CREATE DATABASE noite_mais_escura;

USE noite_mais_escura;

CREATE TABLE comentarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    comentario TEXT NOT NULL,
    data_publicacao DATETIME DEFAULT CURRENT_TIMESTAMP
);

