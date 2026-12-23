<?php
// Executar UMA vez para criar o super administrador. Depois, apague este arquivo.
require __DIR__ . '/inc/bootstrap.php';
$erro = '';
try { $existe = (int)db()->query('SELECT COUNT(*) FROM usuarios')->fetchColumn() > 0; }
catch (Throwable $e) { exit('Banco não encontrado ou desatualizado. Importe sql/schema.sql (instalação nova) ou sql/migracao_usuarios.sql (banco existente). Detalhe: ' . h($e->getMessage())); }
if ($existe) exit('Super administrador já criado. Apague o arquivo setup.php do servidor.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $u = trim($_POST['usuario'] ?? ''); $n = trim($_POST['nome'] ?? ''); $s = $_POST['senha'] ?? '';
  if ($u === '' || $n === '' || strlen($s) < 8) $erro = 'Preencha todos os campos. A senha precisa de pelo menos 8 caracteres.';
  else {
    db()->prepare("INSERT INTO usuarios (usuario, nome, senha_hash, perfil) VALUES (?,?,?, 'admin')")->execute([$u, $n, password_hash($s, PASSWORD_DEFAULT)]);
    log_acao('setup: super administrador criado', $u);
    $apagado = @unlink(__FILE__);   // o setup.php se apaga sozinho
    flash($apagado ? 'Super administrador criado e setup.php removido do servidor. Faça login.' : 'Super administrador criado. Apague o arquivo setup.php do servidor e faça login.');
    redirect('login.php');
  }
}
$title = 'Configuração inicial'; $bodyClass = 'narrow';
include __DIR__ . '/inc/header.php';
?>
<h1>Criar super administrador</h1>
<?php if ($erro): ?><div class="flash erro"><?= h($erro) ?></div><?php endif; ?>
<form method="post" class="form">
  <?= csrf_field() ?>
  <label>Nome <input name="nome" required placeholder="Nome completo"></label>
  <label>Usuário <input name="usuario" required placeholder="usuario"></label>
  <label>Senha <input name="senha" type="password" required minlength="8" placeholder="Mínimo 8 caracteres"></label>
  <div class="actions"><button class="btn">Criar super administrador</button></div>
</form>
<?php include __DIR__ . '/inc/footer.php'; ?>
