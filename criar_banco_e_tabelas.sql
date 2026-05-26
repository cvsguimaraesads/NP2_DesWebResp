-- Populando categorias
INSERT INTO categorias (nome) VALUES
  ('Lingerie'),
  ('Óleos e Lubrificantes'),
  ('Perfumes'),
  ('Ambiente'),
  ('Kits'),
  ('Cosméticos');

-- Populando produtos
INSERT INTO produtos (nome, descricao, preco, imagem, categoria_id) VALUES
  ('Óleo de Massagem Sensual', 'Óleo para massagem com aroma afrodisíaco.', 89.90, 'https://lh3.googleusercontent.com/aida/ADBb0uhAnbNQV0xqqhMN2OXX-Gf97vH1Cyqt4dXruFirSsYjRaOAgTtDw874RdrsMgiTLrMaKjkkBFHa9x4K9Ln-6XIa0_Z9yF8NenM0RQA8Keef6Zj8D9mGvad3NVZx35bojrtJgvd4GBUwQS2l9zhhDISSg7nDq5DZrgkkWbKpUQPw5sm4Z0fVOHKvXGknYpU7k3RpxiwpGA3sMTAynjn-GE5aLA242bCOboygRM-1AsAAqfY8LAJ19bmbmtgUsXQwJ1JG49MmJC53', 2),
  ('Velas Aromáticas Românticas', 'Vela aromática para criar clima romântico.', 45.90, 'https://lh3.googleusercontent.com/aida/ADBb0ujeqTaznMkmjsmjvruK_HDy-YLTOpLuaozHW-_aKzTJX9Dtf6GyjGasawrDhfqySop2zsZ7c9A2mBbHKE0glcvJTSTPu3-5Xdyoh46RvUX5mimRffz5Wb5uONnq-20aTWUx78gR83YHLNoaJam0BBXXJLyCAMrfP9D1p1M_43RVkgty9fccXgYR3etUAMbDskY6y4t950RLnOKxPn0DRdfc1vARw24962f3aHoX5V2uurXYWLvaDhKUVS7Ac0xsLlmaP2P6PtQv', 4),
  ('Perfume Sensual Premium', 'Perfume com fragrância envolvente.', 149.90, 'https://lh3.googleusercontent.com/aida/ADBb0ujeqTaznMkmjsmjvruK_HDy-YLTOpLuaozHW-_aKzTJX9Dtf6GyjGasawrDhfqySop2zsZ7c9A2mBbHKE0glcvJTSTPu3-5Xdyoh46RvUX5mimRffz5Wb5uONnq-20aTWUx78gR83YHLNoaJam0BBXXJLyCAMrfP9D1p1M_43RVkgty9fccXgYR3etUAMbDskY6y4t950RLnOKxPn0DRdfc1vARw24962f3aHoX5V2uurXYWLvaDhKUVS7Ac0xsLlmaP2P6PtQv', 3),
  ('Kit Bem-Estar Completo', 'Kit especial com produtos para o bem-estar.', 199.90, 'https://lh3.googleusercontent.com/aida/ADBb0ujeqTaznMkmjsmjvruK_HDy-YLTOpLuaozHW-_aKzTJX9Dtf6GyjGasawrDhfqySop2zsZ7c9A2mBbHKE0glcvJTSTPu3-5Xdyoh46RvUX5mimRffz5Wb5uONnq-20aTWUx78gR83YHLNoaJam0BBXXJLyCAMrfP9D1p1M_43RVkgty9fccXgYR3etUAMbDskY6y4t950RLnOKxPn0DRdfc1vARw24962f3aHoX5V2uurXYWLvaDhKUVS7Ac0xsLlmaP2P6PtQv', 5),
  ('Lingerie de Luxo', 'Lingerie sofisticada e confortável.', 129.90, 'https://lh3.googleusercontent.com/aida/ADBb0ujeqTaznMkmjsmjvruK_HDy-YLTOpLuaozHW-_aKzTJX9Dtf6GyjGasawrDhfqySop2zsZ7c9A2mBbHKE0glcvJTSTPu3-5Xdyoh46RvUX5mimRffz5Wb5uONnq-20aTWUx78gR83YHLNoaJam0BBXXJLyCAMrfP9D1p1M_43RVkgty9fccXgYR3etUAMbDskY6y4t950RLnOKxPn0DRdfc1vARw24962f3aHoX5V2uurXYWLvaDhKUVS7Ac0xsLlmaP2P6PtQv', 1);
-- Criação do banco de dados
CREATE DATABASE IF NOT EXISTS sexshop DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sexshop;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de produtos
CREATE TABLE IF NOT EXISTS produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  descricao TEXT,
  preco DECIMAL(10,2) NOT NULL,
  imagem VARCHAR(255),
  categoria_id INT,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de categorias
CREATE TABLE IF NOT EXISTS categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL
);

-- Tabela de pedidos
CREATE TABLE IF NOT EXISTS pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  status VARCHAR(50) DEFAULT 'Pendente',
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabela de itens do pedido
CREATE TABLE IF NOT EXISTS pedido_itens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  produto_id INT NOT NULL,
  quantidade INT NOT NULL,
  preco_unitario DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
  FOREIGN KEY (produto_id) REFERENCES produtos(id)
);
