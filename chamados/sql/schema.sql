CREATE DATABASE IF NOT EXISTS chamados_externos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE chamados_externos;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  nome VARCHAR(100) NOT NULL,
  senha_hash VARCHAR(255) NOT NULL,
  perfil ENUM('admin','usuario') NOT NULL DEFAULT 'usuario',
  aniversario CHAR(5) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  trocar_senha TINYINT(1) NOT NULL DEFAULT 0,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS fornecedores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL UNIQUE,
  categoria VARCHAR(60) NULL,
  contato VARCHAR(150) NULL,
  site VARCHAR(255) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS chamados (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fornecedor_id INT NOT NULL,
  protocolo VARCHAR(60) NULL,
  solicitacao TEXT NOT NULL,
  status ENUM('aberto','andamento','resolvido','cancelado') NOT NULL DEFAULT 'aberto',
  data_abertura DATE NOT NULL,
  data_resolucao DATE NULL,
  observacao TEXT NULL,
  resolucao TEXT NULL,
  criado_por VARCHAR(50) NULL,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_chamado_fornecedor FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id) ON DELETE RESTRICT,
  INDEX idx_status (status),
  INDEX idx_abertura (data_abertura),
  INDEX idx_fornecedor (fornecedor_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO fornecedores (nome, categoria) VALUES
 ('MV','Sistema hospitalar'),('3CX','Telefonia / ramais'),('NeoLoc','Locação de equipamentos'),
 ('IDEAS','Relógio de ponto'),('Manutenção','Predial'),('Impressoras','Impressão'),
 ('Altsetup','Informática'),('Abilio','Informática'),('DDR9','Informática');



CREATE TABLE IF NOT EXISTS estoque_equipamentos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL UNIQUE,
  codigo_fornecedor VARCHAR(60) NULL,
  quantidade INT NOT NULL DEFAULT 0,
  estoque_minimo INT NOT NULL DEFAULT 0,
  preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS estoque_movimentacoes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  equipamento_id INT NOT NULL,
  tipo ENUM('cadastro','entrada','saida','ajuste','edicao') NOT NULL,
  quantidade INT NOT NULL DEFAULT 0,
  saldo_anterior INT NOT NULL DEFAULT 0,
  saldo_novo INT NOT NULL DEFAULT 0,
  motivo VARCHAR(255) NULL,
  setor VARCHAR(80) NULL,
  usuario VARCHAR(50) NOT NULL,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_mov_equipamento FOREIGN KEY (equipamento_id) REFERENCES estoque_equipamentos(id) ON DELETE RESTRICT,
  INDEX idx_mov_equipamento (equipamento_id),
  INDEX idx_mov_data (criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS setores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(80) NOT NULL UNIQUE,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO setores (nome) VALUES
 ('Administração'),('Almoxarifado'),('Ambulatório'),('Centro Cirúrgico'),('CME (Esterilização)'),
 ('Direção'),('Emergência'),('Ensino e Pesquisa'),('Enfermaria / Internação'),('Faturamento'),
 ('Farmácia'),('Higienização'),('Laboratório'),('Manutenção'),('Nutrição'),
 ('Radiologia e Imagem'),('Recepção / Registro'),('Recursos Humanos'),('Segurança'),
 ('Tecnologia da Informação (TI)'),('UTI');

CREATE TABLE IF NOT EXISTS avisos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nivel ENUM('aviso','importante') NOT NULL DEFAULT 'aviso',
  mensagem TEXT NOT NULL,
  inicio DATE NOT NULL,
  fim DATE NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_por VARCHAR(50) NULL,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS avisos_lidos (
  aviso_id INT NOT NULL,
  usuario_id INT NOT NULL,
  lido_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (aviso_id, usuario_id),
  CONSTRAINT fk_lido_aviso FOREIGN KEY (aviso_id) REFERENCES avisos(id) ON DELETE CASCADE,
  CONSTRAINT fk_lido_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
