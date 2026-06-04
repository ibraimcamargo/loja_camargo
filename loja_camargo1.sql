CREATE DATABASE IF NOT EXISTS loja_camargo;
USE loja_camargo;

-- 1. Tabela de Usuários (Para o Controle de Acesso/Login)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

-- 2. Tabela de Fornecedores (CRUD 1)
CREATE TABLE fornecedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cnpj VARCHAR(18),
    telefone VARCHAR(15),
    email VARCHAR(100)
);

-- 3. Tabela de Clientes (CRUD 2)
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) UNIQUE,
    telefone VARCHAR(15),
    email VARCHAR(100)
);

-- 4. Tabela de Produtos (CRUD 3)
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    estoque INT NOT NULL,
    id_fornecedor INT,
    FOREIGN KEY (id_fornecedor) REFERENCES fornecedores(id) ON DELETE SET NULL
);

-- 5. Tabela de Vendas (CRUD 4 + Movimentação de Estoque)
CREATE TABLE vendas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT,
    id_produto INT,
    quantidade INT NOT NULL,
    data_venda DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY (id_produto) REFERENCES produtos(id) ON DELETE CASCADE
);

-- Inserir um usuário padrão para você conseguir logar de primeira (Senha: admin123)
INSERT INTO usuarios (usuario, senha) VALUES ('admin', '$2y$10$7rK9O/6b3YEvpMv9zGvN9.xWjLhbM3X8vX9Y6RkF1Vv8A5Z2yX4Wy');