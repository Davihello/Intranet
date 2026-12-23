<?php
// Registra o "Li e estou ciente" de uma mensagem importante e volta para a página em que a pessoa estava.
require __DIR__ . '/inc/bootstrap.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $idAviso = (int)($_POST['aviso'] ?? 0);
  $pdo = db();
  $st = $pdo->prepare('SELECT id FROM avisos WHERE id = ? AND ativo = 1'); $st->execute([$idAviso]);
  if ($st->fetchColumn()) {
    $pdo->prepare('INSERT IGNORE INTO avisos_lidos (aviso_id, usuario_id) VALUES (?,?)')->execute([$idAviso, (int)$_SESSION['user']['id']]);
    log_acao('mensagem importante: ciente', "id $idAviso");
  }
}
$v = is_string($_POST['voltar'] ?? null) ? $_POST['voltar'] : '';
if (!preg_match('/^[A-Za-z0-9_]+\.php(\?[A-Za-z0-9_=&%.+,\-\[\]]*)?$/', $v)) $v = 'index.php';
redirect($v);
