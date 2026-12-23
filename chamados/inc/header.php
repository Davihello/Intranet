<?php
$cur = basename($_SERVER['SCRIPT_NAME']);
$menuAtivo = strncmp($cur, 'estoque', 7) === 0 ? 'estoque.php' : $cur;   // páginas do estoque acendem o item Estoque
$user = $_SESSION['user'] ?? null;
$f = flash();
$links = ['index.php' => 'Painel', 'chamados.php' => 'Chamados', 'chamado_form.php' => 'Novo chamado', 'fornecedores.php' => 'Fornecedores', 'estoque.php' => 'Estoque', 'relatorio.php' => 'Relatório'];
if (is_admin()) { $links['usuarios.php'] = 'Usuários'; $links['mensagens.php'] = 'Mensagens'; $links['auditoria.php'] = 'Auditoria'; }
require_once __DIR__ . '/datas.php';
$hojeAviso = null;   // o super administrador pode pré-visualizar com ?aviso_teste=AAAA-MM-DD
if (is_admin() && is_string($_GET['aviso_teste'] ?? null) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['aviso_teste'])) $hojeAviso = $_GET['aviso_teste'];
$aviso = AVISOS_ATIVOS ? aviso_do_dia($hojeAviso) : null;
$natal = ARVORE_NATAL && periodo_natalino($hojeAviso);
require_once __DIR__ . '/mensagens.php';
$modoTv = in_array('tv', explode(' ', (string)($bodyClass ?? '')), true);   // na TV não aparece janela que bloqueia a tela
$msgsUsuario = []; $niverUsuario = null;
if ($user) { $pdoH = db(); $msgsUsuario = mensagens_para_usuario($pdoH, (int)$user['id']); if (!$modoTv) $niverUsuario = aniversario_hoje($pdoH, (int)$user['id'], $hojeAviso); }
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title ?? APP_NAME) ?> · <?= h(APP_NAME) ?></title>
<link rel="icon" type="image/png" href="<?= asset_v('assets/img/favicon.png') ?>">
<link rel="stylesheet" href="<?= asset_v('assets/css/style.css') ?>">
<link rel="stylesheet" href="<?= asset_v('assets/css/avisos.css') ?>">
<link rel="stylesheet" href="<?= asset_v('assets/css/busca.css') ?>">
<link rel="stylesheet" href="<?= asset_v('assets/css/status.css') ?>">
<link rel="stylesheet" href="<?= asset_v('assets/css/mensagens.css') ?>">
<?= $extraHead ?? '' ?>
</head>
<body class="<?= h($bodyClass ?? '') ?>">
<header class="topbar">
  <div class="topbar-in">
    <?php brand(); ?>
    <div class="topbar-dir">
    <?php if ($user): ?>
    <div class="userbox">
      <span><b><?= h($user['nome']) ?></b> · <?= h(PERFIL[$user['perfil']] ?? '') ?></span>
      <a class="btn-mini" href="senha.php">Alterar senha</a>
      <a class="btn-mini" href="logout.php">Sair</a>
    </div>
    <?php endif; ?>
    <?php if ($natal): ?>
    <svg class="arvore" viewBox="0 0 48 56" width="38" height="44" role="img" aria-label="Árvore de Natal">
      <title>Feliz Natal!</title>
      <rect x="21" y="50" width="6" height="5" fill="#8b5a2b"/>
      <polygon points="24,30 5,50 43,50" fill="#2a7d44"/>
      <polygon points="24,20 10,38 38,38" fill="#2f8f4e"/>
      <polygon points="24,12 14,26 34,26" fill="#37a05a"/>
      <polygon points="24.0,2.0 25.8,6.6 30.7,6.8 26.9,9.9 28.1,14.7 24.0,12.0 19.9,14.7 21.1,9.9 17.3,6.8 22.2,6.6" fill="#f2c94c"/>
      <circle class="luz" cx="22" cy="22" r="1.7" fill="#e5484d"/><circle class="luz" cx="27" cy="24" r="1.7" fill="#f2c94c"/>
      <circle class="luz" cx="18" cy="33" r="1.7" fill="#fff"/><circle class="luz" cx="30" cy="31" r="1.7" fill="#e5484d"/><circle class="luz" cx="24" cy="36" r="1.7" fill="#f2c94c"/>
      <circle class="luz" cx="14" cy="45" r="1.7" fill="#f2c94c"/><circle class="luz" cx="24" cy="42" r="1.7" fill="#fff"/><circle class="luz" cx="33" cy="46" r="1.7" fill="#e5484d"/>
    </svg>
    <?php endif; ?>
    </div>
  </div>
</header>
<?php if ($user): ?>
<div class="navbar"><nav class="nav">
  <?php foreach ($links as $href => $label): ?><a href="<?= $href ?>" class="<?= $menuAtivo === $href ? 'on' : '' ?>"><?= h($label) ?></a><?php endforeach; ?>
  <form class="busca" action="busca.php" method="get" role="search">
    <input type="search" id="busca-q" name="q" maxlength="100" placeholder="Buscar chamado: protocolo, código ou palavra (tecla /)" aria-label="Buscar chamado" value="<?= $cur === 'busca.php' && is_string($_GET['q'] ?? null) ? h($_GET['q']) : '' ?>">
    <button type="submit">Buscar</button>
  </form>
</nav></div>
<script>document.addEventListener('keydown',function(e){if(e.key==='/'&&!/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName)){var i=document.getElementById('busca-q');if(i){e.preventDefault();i.focus();i.select();}}});</script>
<?php endif; ?>
<?php if ($aviso): $avKey = substr(md5($aviso['titulo'] . ($hojeAviso ?? date('Y-m-d'))), 0, 10); ?>
<div class="aviso" id="aviso" role="status" style="--aviso:<?= h($aviso['cor']) ?>">
  <span class="dot" aria-hidden="true"></span>
  <span><b><?= h($aviso['titulo']) ?></b> · <?= h($aviso['msg']) ?></span>
  <button type="button" aria-label="Fechar aviso" onclick="try{sessionStorage.setItem('avisoFechado','<?= $avKey ?>')}catch(e){}this.parentNode.remove()">×</button>
</div>
<script>try{if(sessionStorage.getItem('avisoFechado')==='<?= $avKey ?>'){document.getElementById('aviso').remove();}}catch(e){}</script>
<?php endif; ?>
<?php
$bannersMsg = []; $modalMsg = null;
foreach ($msgsUsuario as $mm) { if ($mm['nivel'] === 'importante' && !$modoTv) { if (!$modalMsg) $modalMsg = $mm; } else { $bannersMsg[] = $mm; } }   // na TV tudo vira faixa
?>
<?php foreach ($bannersMsg as $mm): $mid = (int)$mm['id']; ?>
<div class="msg-banner" id="msg-<?= $mid ?>" role="status">
  <span class="msg-icone" aria-hidden="true">!</span><span><?= nl2br(h($mm['mensagem'])) ?></span>
  <button type="button" aria-label="Fechar mensagem" onclick="try{sessionStorage.setItem('msgFechada<?= $mid ?>','1')}catch(e){}this.parentNode.remove()">×</button>
</div>
<script>try{if(sessionStorage.getItem('msgFechada<?= $mid ?>')){document.getElementById('msg-<?= $mid ?>').remove();}}catch(e){}</script>
<?php endforeach; ?>
<?php if ($modalMsg): ?>
<div class="msg-overlay" role="dialog" aria-modal="true" aria-labelledby="msg-titulo">
  <div class="msg-caixa">
    <h2 id="msg-titulo">Mensagem importante</h2>
    <div class="msg-texto"><?= nl2br(h($modalMsg['mensagem'])) ?></div>
    <form method="post" action="aviso_ciente.php">
      <?= csrf_field() ?><input type="hidden" name="aviso" value="<?= (int)$modalMsg['id'] ?>">
      <input type="hidden" name="voltar" value="<?= h($cur . (($_SERVER['QUERY_STRING'] ?? '') !== '' ? '?' . $_SERVER['QUERY_STRING'] : '')) ?>">
      <button class="btn" autofocus>Li e estou ciente</button>
    </form>
  </div>
</div>
<?php endif; ?>
<?php if ($niverUsuario): $primeiroNome = explode(' ', trim((string)$user['nome']))[0]; ?>
<div class="niver" id="niver" hidden data-dia="<?= h($hojeAviso ?? date('Y-m-d')) ?>" role="dialog" aria-label="Feliz aniversário">
  <div class="niver-caixa">
    <div class="niver-bolo" aria-hidden="true">🎂</div>
    <h2>Parabéns, <?= h($primeiroNome) ?>!</h2>
    <p>Hoje é o seu dia! Toda a equipe deseja muita saúde, paz e alegrias.</p>
    <button type="button" class="btn" id="niver-fechar">Obrigado!</button>
  </div>
</div>
<script>
(function () {
  var el = document.getElementById('niver'); if (!el) return;
  var dia = el.getAttribute('data-dia');
  try { if (localStorage.getItem('niverVisto') === dia) { el.remove(); return; } } catch (e) {}
  el.hidden = false;
  function fechar() { el.remove(); try { localStorage.setItem('niverVisto', dia); } catch (e) {} }
  document.getElementById('niver-fechar').addEventListener('click', fechar);
  el.addEventListener('click', function (e) { if (e.target === el) fechar(); });
  if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var cores = ['#1d6ab0', '#c0a46a', '#c62828', '#2e9e57', '#7b2d8b', '#e0a100'];
  for (var i = 0; i < 46; i++) {
    var c = document.createElement('i'); c.className = 'confete';
    c.style.left = (Math.random() * 100) + '%'; c.style.background = cores[i % cores.length];
    c.style.animationDuration = (3 + Math.random() * 3) + 's'; c.style.animationDelay = (Math.random() * 1.5) + 's';
    c.style.transform = 'rotate(' + Math.round(Math.random() * 360) + 'deg)';
    el.appendChild(c);
  }
})();
</script>
<?php endif; ?>
<main class="shell">
<?php if ($f): ?><div class="flash <?= h($f[1]) ?>"><?= h($f[0]) ?></div><?php endif; ?>
