<?php
require __DIR__ . '/inc/bootstrap.php';
if (!empty($_SESSION['user'])) redirect('index.php');
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $ip = $_SERVER['REMOTE_ADDR'] ?? '0';
  $login = is_string($_POST['usuario'] ?? null) ? trim($_POST['usuario']) : '';
  $senhaPost = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';
  if (login_bloqueado($ip)) {
    $erro = 'Muitas tentativas de acesso. Aguarde 15 minutos e tente novamente.';
    log_acao('login bloqueado (muitas tentativas)', $login);
  } else {
    $st = db()->prepare('SELECT * FROM usuarios WHERE usuario = ? AND ativo = 1');
    $st->execute([$login]);
    $u = $st->fetch();
    if ($u && password_verify($senhaPost, $u['senha_hash'])) {
      session_regenerate_id(true);
      $_SESSION['user'] = ['id' => $u['id'], 'usuario' => $u['usuario'], 'nome' => $u['nome'], 'perfil' => $u['perfil']];
      $_SESSION['ultimo_acesso'] = time();
      login_sucesso($ip);
      log_acao('login');
      $depois = (string)($_SESSION['depois_login'] ?? ''); unset($_SESSION['depois_login']);
      redirect($u['trocar_senha'] ? 'senha.php' : (preg_match('/^estoque_qr\.php\?id=\d+$/', $depois) ? $depois : 'index.php'));
    }
    login_falha($ip);
    log_acao('login falhou', $login);
    $erro = 'Usuário ou senha incorretos, ou acesso desativado.';
  }
}
$title = 'Entrar'; $bodyClass = 'narrow';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/login.css">
<?php if (file_exists(__DIR__ . '/assets/img/logo.png')): ?>
<div class="login-logo"><img src="<?= asset_v('assets/img/logo.png') ?>" alt="<?= h(HOSPITAL) ?>"></div>
<?php endif; ?>
<h1>Acesso ao sistema</h1>
<?php if ($erro): ?><div class="flash erro"><?= h($erro) ?></div><?php endif; ?>
<form method="post" class="form" id="form-login">
  <?= csrf_field() ?>
  <label>Usuário <input name="usuario" required autofocus autocomplete="username" placeholder="Usuário"></label>
  <label>Senha <input name="senha" type="password" required autocomplete="current-password" placeholder="Senha"></label>
  <div class="actions"><button class="btn">Entrar</button></div>
</form>
<div id="login-progresso" class="login-prog" role="progressbar" aria-label="Entrando no sistema" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-live="polite" hidden>
  <div class="login-prog-topo"><span>Entrando no sistema…</span><b id="login-pct">0%</b></div>
  <div class="login-prog-trilho"><div id="login-barra" class="login-prog-barra"></div></div>
</div>
<script>
(function () {
  var form = document.getElementById('form-login');
  if (!form) return;
  var box = document.getElementById('login-progresso'), bar = document.getElementById('login-barra'),
      pct = document.getElementById('login-pct'), btn = form.querySelector('button'), DURACAO = 1300;
  function reiniciar() { form.dataset.enviando = ''; box.hidden = true; bar.style.width = '0%'; pct.textContent = '0%'; if (btn) btn.disabled = false; }
  window.addEventListener('pageshow', function (e) { if (e.persisted) reiniciar(); });   // voltar pelo navegador
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (form.dataset.enviando) return;
    form.dataset.enviando = '1';
    if (btn) btn.disabled = true;
    box.hidden = false;
    var inicio = performance.now();
    function passo(agora) {
      var t = Math.min(1, (agora - inicio) / DURACAO);
      var p = t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;   // começa e termina devagar
      var v = Math.round(p * 100);
      bar.style.width = v + '%'; pct.textContent = v + '%'; box.setAttribute('aria-valuenow', v);
      if (t < 1) requestAnimationFrame(passo);
      else setTimeout(function () { form.submit(); }, 180);
    }
    requestAnimationFrame(passo);
  });
})();
</script>
<?php include __DIR__ . '/inc/footer.php'; ?>
