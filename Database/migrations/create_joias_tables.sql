-- Tabela de Categorias de Joias
CREATE TABLE IF NOT EXISTS categorias_joias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    ativo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de Joias
CREATE TABLE IF NOT EXISTS joias (
    id_joia INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT NOT NULL,
    id_empresa INT NOT NULL,
    nome VARCHAR(200) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    peso_gramas DECIMAL(8,2) NOT NULL COMMENT 'Peso em gramas',
    pureza VARCHAR(10) DEFAULT '925' COMMENT 'Pureza da prata (925, 950, etc)',
    tamanho VARCHAR(50) COMMENT 'Tamanho (para anéis, pulseiras)',
    estoque INT DEFAULT 0,
    codigo_barras VARCHAR(50),
    imagem_principal VARCHAR(255),
    imagem_2 VARCHAR(255),
    imagem_3 VARCHAR(255),
    imagem_4 VARCHAR(255),
    destaque TINYINT(1) DEFAULT 0 COMMENT 'Produto em destaque',
    ativo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_categoria) REFERENCES categorias_joias(id_categoria),
    FOREIGN KEY (id_empresa) REFERENCES empresa(id_empresa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de Carrinho
CREATE TABLE IF NOT EXISTS carrinho (
    id_carrinho INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100) NOT NULL,
    id_joia INT NOT NULL,
    quantidade INT DEFAULT 1,
    preco_unitario DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_joia) REFERENCES joias(id_joia) ON DELETE CASCADE,
    INDEX idx_session (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de Pedidos de Joias
CREATE TABLE IF NOT EXISTS pedidos_joias (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    id_cliente INT,
    numero_pedido VARCHAR(50) UNIQUE NOT NULL,
    nome_cliente VARCHAR(200) NOT NULL,
    email_cliente VARCHAR(200),
    telefone_cliente VARCHAR(20),
    endereco_entrega TEXT,
    subtotal DECIMAL(10,2) NOT NULL,
    desconto DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    forma_pagamento VARCHAR(50),
    status_pedido ENUM('pendente', 'confirmado', 'em_producao', 'enviado', 'entregue', 'cancelado') DEFAULT 'pendente',
    observacoes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_empresa) REFERENCES empresa(id_empresa),
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de Itens do Pedido
CREATE TABLE IF NOT EXISTS itens_pedido_joias (
    id_item INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    id_joia INT NOT NULL,
    nome_joia VARCHAR(200) NOT NULL,
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pedido) REFERENCES pedidos_joias(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (id_joia) REFERENCES joias(id_joia)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Inserir categorias padrão
INSERT INTO categorias_joias (nome, descricao) VALUES
('Anéis', 'Anéis em prata 925 com diversos modelos e tamanhos'),
('Colares', 'Colares e correntes em prata 925'),
('Brincos', 'Brincos e argolas em prata 925'),
('Pulseiras', 'Pulseiras e braceletes em prata 925'),
('Pingentes', 'Pingentes e berloques em prata 925'),
('Conjuntos', 'Conjuntos completos de joias em prata 925');
