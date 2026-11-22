-- ============================================================
-- Usuários de teste (senha de ambos: 12345678)
--   ana@teste.com
--   bruno@teste.com
-- ============================================================

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS comercio_com_php;
CREATE DATABASE comercio_com_php
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_general_ci;

USE comercio_com_php;


CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    perfil ENUM('comum', 'admin') NOT NULL DEFAULT 'comum',
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(100) NOT NULL
);

CREATE TABLE roupas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    valor FLOAT NOT NULL,
    estoque INT NOT NULL,
    descricao VARCHAR(100) NOT NULL,
    imagem VARCHAR(100) NOT NULL
);

CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    item_id INT NOT NULL,
    quantidade INT NOT NULL,
    valor_unitario FLOAT NOT NULL,
    valor_total FLOAT NOT NULL,
    data_solicitacao DATETIME NOT NULL,
    status ENUM('pendente', 'cancelada') NOT NULL DEFAULT 'pendente',

    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (item_id) REFERENCES roupas(id)
);


INSERT INTO usuarios (id, nome, perfil, email, senha) VALUES
(1, 'Ana Souza', 'admin', 'ana@teste.com', '$2y$12$ufHBTIkhALEKLcNYYQSVa.0zqGnk3JycriUDbOB7PjFmd6YKTIGFO'),
(2, 'Bruno Lima', 'comum', 'bruno@teste.com', '$2y$12$/tTRhBWYOLh8ODzZven5VOU8Pf.z6HVZ2b3WQRjSI.MwC30fEV66a'),
(3, 'Diego Bié', 'comum', 'diego@teste.com', '$2y$12$/tTRhBWYOLh8ODzZven5VOU8Pf.z6HVZ2b3WQRjSI.MwC30fEV66a');

INSERT INTO roupas 
(nome, categoria, valor, estoque, descricao, imagem)
VALUES
('Cropped azul', 'blusas', 69.90, 15, 'Cropped azul - Estampa JUST KISS ME WE CAN TALK LATER', 'img/cropped.jpg'),
('Camisa oversized Y2K', 'blusas', 119.90, 0, 'Camiseta Oversized - Estampa Y2K Los Angeles 23', 'img/oversized_Y2K.png'),
('Cropped preto', 'blusas', 55.90, 32, 'Cropped preto - ArlselsM', 'img/cropped_preto.jpg'),
('Calça cargo militar', 'calças', 229.90, 10, 'Calça Cargo estilo over - Estampa camuflada militar', 'img/calca_cargo.jpg'),
('Calça flare', 'calças', 179.90, 25, 'Calça flare - Estilo Y2K', 'img/calca_flare.jpg'),
('Calça alfaiataria', 'calças', 259.90, 8, 'Calça de alfaiataria - Cinza', 'img/calca_alfaiataria.jpg'),
('Vestido de cetim', 'vestidos', 329.90, 0, 'Vestido de cetim champagne - Decote em V', 'img/vestido_cetim.jpg'),
('Vestido midi', 'vestidos', 219.90, 10, 'Vestido midi verde - Estilo verão', 'img/vestido_verao.jpg'),
('Vestido xadrez', 'vestidos', 175.50, 17, 'Vestido curto - Estampa xadrez', 'img/vestido_xadrez.jpg'),
('Saia de babados', 'saias', 99.00, 0, 'Saia branca com detalhes em babado', 'img/saia_babado.png'),
('Saia de bolinhas', 'saias', 119.90, 20, 'Saia midi - Estampa de bolinhas', 'img/saia_bolinha.jpg'),
('Saia preta', 'saias', 89.90, 34, 'Saia preta - Básica', 'img/saia_preta.jpg'),
('Short xadrez', 'shorts', 75.50, 0, 'Short curto - Estampa xadrez vermelho/branco', 'img/short_xadrez.jpg'),
('Short alfaiataria', 'shorts', 105.90, 9, 'Short de alfaiataria - Preto', 'img/short_alfaiataria.jpg'),
('Short Jeans', 'shorts', 139.90, 18, 'Short Jeans curto - cintura baixa', 'img/short_jeans.jpg'),
('Short Adidas', 'shorts', 124.50, 23, 'Short Adidas curto - Azul escuro', 'img/short_adidas.jpg');



INSERT INTO pedidos 
(usuario_id, item_id, quantidade, valor_unitario, valor_total, data_solicitacao)
VALUES
(1, 1, 2, 69.90, 139.80, '2026-11-20 14:30:00'),

(2, 3, 1, 55.90, 55.90, '2026-11-21 10:15:00'),

(1, 5, 2, 179.90, 359.80, '2026-11-22 16:45:00');
