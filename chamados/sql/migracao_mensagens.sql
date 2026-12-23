-- MENSAGENS IMPORTANTES + ANIVERSÁRIO DO USUÁRIO
-- Cria duas tabelas novas (avisos e avisos_lidos) e ADICIONA a coluna "aniversario" (dia e mês, sem o ano) em usuarios.
-- Nenhum dado existente é alterado ou apagado. Execute UMA vez (se rodar de novo, o ALTER mostra só o aviso
-- "Duplicate column name"). Faça um backup antes (ferramentas/backup_banco.bat).
USE chamados_externos;

ALTER TABLE usuarios ADD COLUMN aniversario CHAR(5) NULL AFTER perfil;   -- formato MM-DD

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
