-- Tabela principal de imóveis
CREATE TABLE IF NOT EXISTS imoveis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    tipo ENUM('casa', 'apartamento', 'terreno', 'comercial', 'rural') NOT NULL,
    finalidade ENUM('venda', 'aluguel', 'venda_aluguel') NOT NULL DEFAULT 'venda',
    preco DECIMAL(12, 2) NOT NULL,
    area DECIMAL(10, 2) COMMENT 'Área em m²',
    quartos INT DEFAULT 0,
    banheiros INT DEFAULT 0,
    suites INT DEFAULT 0,
    vagas_garagem INT DEFAULT 0,
    endereco VARCHAR(255),
    numero VARCHAR(20),
    complemento VARCHAR(100),
    bairro VARCHAR(100),
    cidade VARCHAR(100) NOT NULL,
    estado VARCHAR(2) NOT NULL,
    cep VARCHAR(10),
    status ENUM('disponivel', 'reservado', 'vendido', 'alugado', 'inativo') NOT NULL DEFAULT 'disponivel',
    destaque TINYINT(1) DEFAULT 0 COMMENT 'Imóvel em destaque na home',
    id_usuario INT COMMENT 'Usuário que cadastrou',
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tipo (tipo),
    INDEX idx_finalidade (finalidade),
    INDEX idx_cidade (cidade),
    INDEX idx_status (status),
    INDEX idx_preco (preco),
    INDEX idx_destaque (destaque)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de imagens dos imóveis
CREATE TABLE IF NOT EXISTS imovel_imagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_imovel INT NOT NULL,
    caminho_imagem VARCHAR(500) NOT NULL,
    ordem INT DEFAULT 0,
    principal TINYINT(1) DEFAULT 0 COMMENT 'Imagem principal do imóvel',
    data_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_imovel) REFERENCES imoveis(id) ON DELETE CASCADE,
    INDEX idx_imovel (id_imovel),
    INDEX idx_ordem (ordem)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de características dos imóveis
CREATE TABLE IF NOT EXISTS imovel_caracteristicas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_imovel INT NOT NULL,
    caracteristica VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_imovel) REFERENCES imoveis(id) ON DELETE CASCADE,
    INDEX idx_imovel (id_imovel)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de contatos/interesse em imóveis
CREATE TABLE IF NOT EXISTS imovel_contatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_imovel INT NOT NULL,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefone VARCHAR(20),
    mensagem TEXT,
    data_contato TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    visualizado TINYINT(1) DEFAULT 0,
    FOREIGN KEY (id_imovel) REFERENCES imoveis(id) ON DELETE CASCADE,
    INDEX idx_imovel (id_imovel),
    INDEX idx_visualizado (visualizado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
