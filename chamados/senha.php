<?php
require __DIR__ . '/inc/bootstrap.php';
require_login();
$pdo = db();
$id = (int)$_SESSION['user']['id'];
$st = $pdo->prepare('SELECT senha_hash, trocar_senha FROM usuarios WHERE id=?'); $st->execute([$id]);
$me = $st->fetch();
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $atual = $_POST['atual'] ?? ''; $nova = $_POST['nova'] ?? ''; $conf = $_POST['confirma'] ?? '';
  if (!password_verify($atual, $me['senha_hash'])) $erro = 'Senha atual incorreta.';
  elseif (strlen($nova) < 8) $erro = 'A nova senha precisa de pelo menos 8 caracteres.';
  elseif ($nova !== $conf) $erro = 'A confirmação não confere com a nova senha.';
  elseif ($nova === $atual) $erro = 'Escolha uma senha diferente da atual.';
  else {
    $pdo->prepare('UPDATE usuarios SET senha_hash=?, trocar_senha=0 WHERE id=?')->execute([password_hash($nova, PASSWORD_DEFAULT), $id]);
    session_regenerate_id(true);
    log_acao('alterou a própria senha');
    flash('Senha alterada com sucesso.');
    redirect('index.php');
  }
}
$title = 'Alterar senha'; $bodyClass = 'narrow';
include __DIR__ . '/inc/header.php';
?>
<h1>Alterar senha</h1>
<?php if ($me['trocar_senha']): ?><div class="flash">Por segurança, defina uma nova senha antes de continuar.</div><?php endif; ?>
<?php if ($erro): ?><div class="flash erro"><?= h($erro) ?></div><?php endif; ?>
<form method="post" class="form">
  <?= csrf_field() ?>
  <label>Senha atual <input name="atual" type="password" required autocomplete="current-password"></label>
  <label>Nova senha <input name="nova" type="password" required minlength="8" autocomplete="new-password" placeholder="Mínimo 8 caracteres"></label>
  <label>Confirmar nova senha <input name="confirma" type="password" required minlength="8" autocomplete="new-password"></label>
  <div class="actions"><button class="btn">Salvar nova senha</button><a class="btn ghost" href="index.php">Cancelar</a></div>
</form>
<?php include __DIR__ . '/inc/footer.php'; ?>
