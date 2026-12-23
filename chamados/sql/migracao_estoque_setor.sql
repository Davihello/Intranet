-- SETOR OBRIGATÓRIO NAS MOVIMENTAÇÕES DO ESTOQUE
-- Cria a tabela "setores" (lista suspensa) e ADICIONA a coluna "setor" no histórico de movimentações.
-- Nenhum dado existente é alterado ou apagado: as movimentações antigas ficam com o setor em branco.
-- A lista abaixo é só um ponto de partida: o super administrador ajusta (inclui, renomeia, desativa) em Estoque > Setores.
-- Execute UMA vez (se rodar de novo, o ALTER mostra apenas o aviso "Duplicate column name"). Faça backup antes.
USE chamados_externos;

CREATE TABLE IF NOT EXISTS setores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(80) NOT NULL UNIQUE,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE estoque_movimentacoes ADD COLUMN setor VARCHAR(80) NULL AFTER motivo, ADD INDEX idx_mov_setor (setor);

INSERT IGNORE INTO setores (nome) VALUES
 ('Administração'),('Almoxarifado'),('Ambulatório'),('Centro Cirúrgico'),('CME (Esterilização)'),
 ('Direção'),('Emergência'),('Ensino e Pesquisa'),('Enfermaria / Internação'),('Faturamento'),
 ('Farmácia'),('Higienização'),('Laboratório'),('Manutenção'),('Nutrição'),
 ('Radiologia e Imagem'),('Recepção / Registro'),('Recursos Humanos'),('Segurança'),
 ('Tecnologia da Informação (TI)'),('UTI');
