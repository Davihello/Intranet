-- Para bancos JÁ EXISTENTES (instalação antiga). Execute uma única vez.
USE chamados_externos;

ALTER TABLE usuarios
  ADD COLUMN perfil ENUM('admin','usuario') NOT NULL DEFAULT 'usuario' AFTER senha_hash,
  ADD COLUMN ativo TINYINT(1) NOT NULL DEFAULT 1 AFTER perfil,
  ADD COLUMN trocar_senha TINYINT(1) NOT NULL DEFAULT 0 AFTER ativo;

-- O primeiro usuário cadastrado (o super administrador original) mantém o perfil admin.
UPDATE usuarios SET perfil = 'admin' ORDER BY id LIMIT 1;
