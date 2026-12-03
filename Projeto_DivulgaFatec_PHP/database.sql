-- DivulgaFatec: modelo da Figura 01 (prova LP4).
-- Cada publicação aponta para um autor, um tipo e uma divulgação.
-- Cada autor aponta para uma classificação.
-- Cada divulgação aponta para um convidado.

CREATE DATABASE IF NOT EXISTS divulgacao_publicacoes
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE divulgacao_publicacoes;

DROP TABLE IF EXISTS publicacoes;
DROP TABLE IF EXISTS autores;
DROP TABLE IF EXISTS divulgacoes;
DROP TABLE IF EXISTS convidados;
DROP TABLE IF EXISTS tipos_publicacao;
DROP TABLE IF EXISTS classificacoes;

CREATE TABLE classificacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(60) NOT NULL UNIQUE
);

CREATE TABLE tipos_publicacao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(60) NOT NULL UNIQUE
);

CREATE TABLE convidados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE
);

CREATE TABLE divulgacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_evento VARCHAR(160) NOT NULL,
    local_evento VARCHAR(160) NOT NULL,
    data_evento DATETIME NOT NULL,
    descricao TEXT,
    convidado_id INT NOT NULL,
    CONSTRAINT fk_divulgacao_convidado FOREIGN KEY (convidado_id)
        REFERENCES convidados(id)
);

CREATE TABLE autores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    classificacao_id INT NOT NULL,
    CONSTRAINT fk_autor_classificacao FOREIGN KEY (classificacao_id)
        REFERENCES classificacoes(id)
);

CREATE TABLE publicacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(180) NOT NULL,
    descricao TEXT,
    data_publicacao DATE NOT NULL,
    autor_id INT NOT NULL,
    tipo_publicacao_id INT NOT NULL,
    divulgacao_id INT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_publicacao_autor FOREIGN KEY (autor_id)
        REFERENCES autores(id),
    CONSTRAINT fk_publicacao_tipo FOREIGN KEY (tipo_publicacao_id)
        REFERENCES tipos_publicacao(id),
    CONSTRAINT fk_publicacao_divulgacao FOREIGN KEY (divulgacao_id)
        REFERENCES divulgacoes(id)
);

INSERT INTO classificacoes (nome) VALUES
('Autor'),
('Coautor'),
('Revisor');

INSERT INTO tipos_publicacao (nome) VALUES
('Livro'),
('Artigo'),
('Revista'),
('TCC');

INSERT INTO convidados (nome, email) VALUES
('Marina Alves', 'marina@email.com'),
('Pedro Nunes', 'pedro@email.com');

INSERT INTO divulgacoes (nome_evento, local_evento, data_evento, descricao, convidado_id) VALUES
('Lançamento do livro', 'Auditório Central', '2026-11-20 19:00:00', 'Sessão de autógrafos e apresentação da obra.', 1),
('Apresentação do artigo', 'Laboratório 2', '2026-11-25 14:00:00', 'Apresentação do artigo para a turma.', 2);

INSERT INTO autores (nome, email, classificacao_id) VALUES
('Ana Souza', 'ana@email.com', 1),
('Carlos Lima', 'carlos@email.com', 3);

INSERT INTO publicacoes (titulo, descricao, data_publicacao, autor_id, tipo_publicacao_id, divulgacao_id) VALUES
('Tecnologia no Cotidiano', 'Uma publicação sobre tecnologia e sociedade.', '2026-10-10', 1, 1, 1),
('Desenvolvimento Web', 'Introdução ao desenvolvimento de aplicações web.', '2026-10-15', 2, 2, 2);
