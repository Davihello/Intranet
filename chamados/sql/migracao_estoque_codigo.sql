-- CÓDIGO DO FORNECEDOR no Estoque da TI (campo digitado manualmente).
-- Só ADICIONA uma coluna nova (codigo_fornecedor) na tabela estoque_equipamentos. Nenhum dado existente é alterado ou apagado;
-- os equipamentos atuais ficam com o código em branco. Execute UMA vez (se rodar de novo, só aparece o aviso
-- "Duplicate column name", sem dano). Faça um backup antes (ferramentas/backup_banco.bat).
-- Se você ainda NÃO tinha rodado o migracao_estoque.sql, a versão nova dele já cria esta coluna: nesse caso não precisa deste script.
USE chamados_externos;

ALTER TABLE estoque_equipamentos ADD COLUMN codigo_fornecedor VARCHAR(60) NULL AFTER nome;
