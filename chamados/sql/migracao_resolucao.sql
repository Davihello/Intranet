-- RESOLUÇÃO DO PROBLEMA nos chamados resolvidos.
-- Só ADICIONA uma coluna nova (resolucao) na tabela chamados. Nenhum dado existente é alterado ou apagado;
-- os chamados atuais ficam com a resolução em branco. Execute UMA vez (uma segunda execução apenas
-- mostra o aviso "Duplicate column name", sem causar dano). Faça um backup antes (ferramentas/backup_banco.bat).
USE chamados_externos;

ALTER TABLE chamados ADD COLUMN resolucao TEXT NULL AFTER observacao;
