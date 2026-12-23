-- Cria um usuario do MySQL exclusivo para o sistema (no lugar do "root" sem senha).
-- Execute no phpMyAdmin (aba SQL) logado como root. Troque a senha ANTES de executar.
-- Depois, edite o config.php:  DB_USER = 'chamados_app'  e  DB_PASS = '(a senha escolhida)'.

CREATE USER IF NOT EXISTS 'chamados_app'@'localhost' IDENTIFIED BY 'TROQUE_ESTA_SENHA';
GRANT SELECT, INSERT, UPDATE, DELETE ON chamados_externos.* TO 'chamados_app'@'localhost';
FLUSH PRIVILEGES;

-- Observacoes:
--  * O backup (ferramentas/backup_banco.bat) e as migracoes continuam usando o root.
--  * Para trocar a senha depois:  ALTER USER 'chamados_app'@'localhost' IDENTIFIED BY 'nova_senha';
