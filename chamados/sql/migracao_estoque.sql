-- MÓDULO ESTOQUE DA TI
-- Este script SÓ CRIA TABELAS NOVAS (CREATE TABLE IF NOT EXISTS). Não altera, não apaga e não move
-- nenhum dado das tabelas existentes (chamados, fornecedores, usuarios). Pode ser executado mais de uma vez.
-- Faça um backup antes, por segurança (ferramentas/backup_banco.bat).
USE chamados_externos;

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
  usuario VARCHAR(50) NOT NULL,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_mov_equipamento FOREIGN KEY (equipamento_id) REFERENCES estoque_equipamentos(id) ON DELETE RESTRICT,
  INDEX idx_mov_equipamento (equipamento_id),
  INDEX idx_mov_data (criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
