-- SportPlex
-- Importe este arquivo no MySQL antes de abrir o site.
-- Exemplo: mysql -u root -proot < database.sql

CREATE DATABASE IF NOT EXISTS sportplex
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sportplex;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS pagamentos;
DROP TABLE IF EXISTS assinaturas;
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS reservas_gourmet;
DROP TABLE IF EXISTS inscricoes;
DROP TABLE IF EXISTS reservas;
DROP TABLE IF EXISTS ocupacoes;
DROP TABLE IF EXISTS eventos;
DROP TABLE IF EXISTS produtos;
DROP TABLE IF EXISTS comidas;
DROP TABLE IF EXISTS planos;
DROP TABLE IF EXISTS aulas;
DROP TABLE IF EXISTS quadras;
DROP TABLE IF EXISTS usuarios;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE quadras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    modalidade VARCHAR(50) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    descricao VARCHAR(255) NOT NULL,
    icone VARCHAR(30) NOT NULL,
    disponivel TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    quadra_id INT NOT NULL,
    data_reserva DATE NOT NULL,
    horario TIME NOT NULL,
    duracao INT NOT NULL,
    participantes INT NOT NULL,
    equipamentos VARCHAR(255) NOT NULL DEFAULT '',
    valor DECIMAL(10,2) NOT NULL,
    forma_pagamento VARCHAR(40) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Confirmada',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (quadra_id) REFERENCES quadras(id)
);

CREATE TABLE aulas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    professor VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    dias VARCHAR(80) NOT NULL,
    horarios VARCHAR(80) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    vagas INT NOT NULL,
    icone VARCHAR(30) NOT NULL
);

CREATE TABLE inscricoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    aula_id INT NOT NULL,
    data_aula DATE NOT NULL,
    horario TIME NOT NULL,
    participantes INT NOT NULL DEFAULT 1,
    valor DECIMAL(10,2) NOT NULL,
    forma_pagamento VARCHAR(40) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Confirmada',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (aula_id) REFERENCES aulas(id)
);

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    icone VARCHAR(30) NOT NULL
);

CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    produto_id INT NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    forma_pagamento VARCHAR(40) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pago',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id)
);

CREATE TABLE comidas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    categoria VARCHAR(50) NOT NULL
);

CREATE TABLE reservas_gourmet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    data_reserva DATE NOT NULL,
    horario TIME NOT NULL,
    comidas VARCHAR(255) NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    forma_pagamento VARCHAR(40) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Confirmada',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE planos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(30) NOT NULL UNIQUE,
    nome VARCHAR(80) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    descricao VARCHAR(255) NOT NULL,
    beneficios TEXT NOT NULL
);

CREATE TABLE assinaturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    plano_id INT NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    forma_pagamento VARCHAR(40) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Ativa',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (plano_id) REFERENCES planos(id)
);

CREATE TABLE eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    data_evento DATE NOT NULL,
    horario TIME NOT NULL,
    icone VARCHAR(30) NOT NULL,
    descricao VARCHAR(255) NOT NULL
);

CREATE TABLE ocupacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL,
    ocupacao INT NOT NULL,
    capacidade INT NOT NULL,
    pessoas INT NOT NULL
);

CREATE TABLE pagamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    origem VARCHAR(30) NOT NULL,
    referencia_id INT NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    forma VARCHAR(40) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Simulado',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Conta de demonstração: aluno@sportplex.com / sportplex
INSERT INTO usuarios (nome, email, senha) VALUES
('Aluno SportPlex', 'aluno@sportplex.com', '$2y$12$RrWeGqTw/4zvhipSGuf2aOd9BVOQhRJMfpB3lVM0doeJFi7l4qXjq');

INSERT INTO quadras (nome, modalidade, preco, descricao, icone) VALUES
('Quadra de Futsal', 'Futsal', 80.00, 'Bolas, chuteiras e coletes disponíveis', 'bolafutebol.jpg'),
('Quadra de Vôlei', 'Vôlei', 60.00, 'Bolas e rede disponíveis', 'bolavoley.jpg'),
('Quadra de Basquete', 'Basquete', 70.00, 'Bolas disponíveis', 'bolabasquete.jpg'),
('Campo Society', 'Society', 100.00, 'Bolas, chuteiras e coletes disponíveis', 'chuteira.jpg');

INSERT INTO aulas (nome, professor, descricao, dias, horarios, preco, vagas, icone) VALUES
('Pilates', 'Ana Souza', 'Exercícios de postura, equilíbrio, mobilidade e fortalecimento.', 'Segunda e quinta', '07:00,08:00', 35.00, 12, 'pilates.jpg'),
('Funcional', 'Rafael Lima', 'Treinamento para desenvolver força, coordenação e resistência.', 'Segunda e quarta', '18:00,19:00', 30.00, 10, 'treino_funcional.jpg'),
('Spinning', 'Camila Santos', 'Exercícios em bicicletas com música e intensidade variada.', 'Terça e sexta', '19:00,20:00', 30.00, 8, 'spinning.jpg'),
('Alongamento', 'Lucas Ferreira', 'Exercícios de alongamento, mobilidade e relaxamento.', 'Todos os dias', '06:30,07:30', 25.00, 15, 'alongamento.jpg');

INSERT INTO produtos (nome, preco, icone) VALUES
('Camisa Dry Fit', 89.90, 'dryfit.jpg'),
('Shorts de Treino', 59.90, 'roupatreino.jpg'),
('Chuteira Campo Sintético', 120.00, 'chuteira.jpg'),
('Chuteira de Futsal', 50.00, 'chuteirafutsal.jpg'),
('Tênis de Esteira', 100.00, 'teniscorrer.webp'),
('Bola de Futebol', 50.00, 'bolafutebol.jpg'),
('Bola de Vôlei', 50.00, 'bolavoley.jpg'),
('Bola de Basquete', 50.00, 'bolabasquete.jpg');

INSERT INTO comidas (nome, preco, categoria) VALUES
('Churrasco', 50.00, 'Prato principal'),
('Comida brasileira', 40.00, 'Prato principal'),
('Massas', 35.00, 'Prato principal'),
('Pizza', 30.00, 'Prato principal'),
('Hambúrguer', 25.00, 'Lanche'),
('Comida japonesa', 45.00, 'Prato principal'),
('Saladas', 20.00, 'Leve'),
('Sobremesas', 15.00, 'Sobremesa');

INSERT INTO planos (codigo, nome, preco, descricao, beneficios) VALUES
('Basico', 'Plano Básico', 29.99, 'Acesso aos recursos básicos.', 'Acesso à musculação|Equipamentos básicos|Suporte ao cliente'),
('Padrao', 'Plano Padrão', 49.99, 'Acesso à academia e aulas selecionadas.', 'Acesso à musculação, natação e aulas em grupo|Participação em aulas|Suporte ao cliente'),
('Premium', 'Plano Premium', 79.99, 'Acesso completo à SportPlex.', 'Acesso completo|Todas as atividades|Benefícios exclusivos');

INSERT INTO eventos (nome, data_evento, horario, icone, descricao) VALUES
('Torneio de Futsal', '2026-09-20', '14:00:00', 'torneiofutsal.jpg', 'Inscrições abertas todos os dias'),
('Campeonato de Vôlei', '2026-09-27', '16:00:00', 'torneiovolei.jpg', 'Inscrições abertas todos os dias'),
('Jogo Amistoso de Basquete', '2026-09-28', '10:00:00', 'torneiobasquete.jpg', 'Inscrições abertas todos os dias');

INSERT INTO ocupacoes (nome, ocupacao, capacidade, pessoas) VALUES
('Musculação', 75, 40, 30),
('Cardio', 50, 30, 15),
('Sala de Funcional', 35, 20, 7),
('Piscina', 60, 25, 15);
