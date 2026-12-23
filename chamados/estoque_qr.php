<?php
// Página aberta ao ler o QR Code de um equipamento: entrada e baixa com poucos toques (setor obrigatório).
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/estoque.php';
require_login();
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM estoque_equipamentos WHERE id=?'); $st->execute([$id]);
$e = $st->fetch();
if (!$e) { flash('Equipamento não encontrado.', 'erro'); redirect('estoque.php'); }
$ativo = (int)$e['ativo'] === 1;
$setores = setores_ativos($pdo);
$erro = ''; $setorPost = ''; $motivoPost = ''; $qtdPost = '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $acao = $_POST['acao'] ?? '';
  if ($acao === 'mov') {
    $tipo = is_string($_POST['tipo'] ?? null) ? $_POST['tipo'] : '';
    $qtdPost = is_string($_POST['quantidade'] ?? null) ? trim($_POST['quantidade']) : '1';
    $motivoPost = is_string($_POST['motivo'] ?? null) ? trim($_POST['motivo']) : '';
    $setorPost = is_string($_POST['setor'] ?? null) ? trim($_POST['setor']) : '';
    $r = aplicar_mov($pdo, $id, $tipo, ctype_digit($qtdPost) ? (int)$qtdPost : 0, $motivoPost, $setorPost);
    if ($r['ok']) {
      $_SESSION['ultimo_mov'] = ['mov' => $r['mov'], 'eq' => $id, 'tipo' => $tipo, 'qtd' => (int)$qtdPost, 'setor' => $setorPost, 'quando' => time()];
      flash(($tipo === 'entrada' ? 'Entrada registrada' : 'Baixa registrada') . ' · ' . $setorPost . ': ' . $r['anterior'] . ' → ' . $r['novo'] . '.');
      redirect('estoque_qr.php?id=' . $id);   // evita registrar de novo se a página for recarregada
    }
    $erro = $r['erro'];
  } elseif ($acao === 'desfazer') {
    $u = $_SESSION['ultimo_mov'] ?? null;
    if ($u && (int)$u['eq'] === $id && time() - (int)$u['quando'] <= 600) {
      $r = aplicar_mov($pdo, $id, $u['tipo'] === 'entrada' ? 'saida' : 'entrada', (int)$u['qtd'], 'Desfazer a movimentação nº ' . (int)$u['mov'], (string)($u['setor'] ?? ''));
      if ($r['ok']) { unset($_SESSION['ultimo_mov']); flash('Movimentação desfeita. Saldo atual: ' . $r['novo'] . '.'); redirect('estoque_qr.php?id=' . $id); }
      $erro = $r['erro'];
    } else { $erro = 'Não é mais possível desfazer (limite de 10 minutos).'; }
  }
  $st->execute([$id]); $e = $st->fetch();   // saldo atualizado para a tela
}

$u = $_SESSION['ultimo_mov'] ?? null;
$podeDesfazer = $u && (int)$u['eq'] === $id && time() - (int)$u['quando'] <= 600;
$ult = $pdo->prepare('SELECT * FROM estoque_movimentacoes WHERE equipamento_id=? ORDER BY id DESC LIMIT 4'); $ult->execute([$id]);
$ultimas = $ult->fetchAll();
$qtd = (int)$e['quantidade']; $min = (int)$e['estoque_minimo'];
$corSaldo = $qtd === 0 ? 'q-zero' : ($min > 0 && $qtd <= $min ? 'q-baixo' : '');

$title = 'Movimentação rápida'; $bodyClass = 'narrow';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/estoque.css?v=<?= (int)@filemtime(__DIR__ . '/assets/css/estoque.css') ?>">
<h1><?= h($e['nome']) ?></h1>
<p class="count">ID <?= (int)$e['id'] ?><?= !empty($e['codigo_fornecedor']) ? ' · Cód. fornecedor ' . h($e['codigo_fornecedor']) : '' ?><?= $min ? ' · mínimo ' . $min : '' ?></p>
<?php if ($erro): ?><div class="flash erro"><?= h($erro) ?></div><?php endif; ?>

<div class="qr-saldo <?= $corSaldo ?>"><small>Saldo em estoque</small><b><?= $qtd ?></b></div>

<?php if (!$ativo): ?>
  <div class="flash erro">Este equipamento está desativado ou excluído e não aceita movimentações.</div>
<?php elseif (!$setores): ?>
  <div class="flash erro">Nenhum setor cadastrado. Peça ao super administrador para cadastrar os setores em Estoque &gt; Setores.</div>
<?php else: ?>
  <form method="post" class="form" id="form-mov">
    <?= csrf_field() ?><input type="hidden" name="acao" value="mov">
    <label>Setor <small>(destino da baixa / origem da entrada)</small>
      <select name="setor" required>
        <option value="">Selecione o setor…</option>
        <?php foreach ($setores as $sNome): ?><option value="<?= h($sNome) ?>" <?= $setorPost === $sNome ? 'selected' : '' ?>><?= h($sNome) ?></option><?php endforeach; ?>
      </select>
    </label>
    <div class="campo"><span>Quantidade</span>
      <div class="qtd-step">
        <button type="button" class="qtd-b" data-d="-1" aria-label="Diminuir">−</button>
        <input type="number" name="quantidade" min="1" max="1000000" value="<?= h($qtdPost) ?>" inputmode="numeric" required aria-label="Quantidade">
        <button type="button" class="qtd-b" data-d="1" aria-label="Aumentar">+</button>
      </div>
    </div>
    <div class="qr-btns">
      <button class="qr-btn qr-saida" name="tipo" value="saida" <?= $qtd < 1 ? 'disabled' : '' ?>>− Baixa<span>Dar baixa</span></button>
      <button class="qr-btn qr-entrada" name="tipo" value="entrada">+ Entrada<span>Dar entrada</span></button>
    </div>
    <label>Observação (opcional) <input name="motivo" maxlength="255" value="<?= h($motivoPost) ?>" placeholder="Ex.: usado no chamado 123"></label>
  </form>

  <?php if ($podeDesfazer): ?>
  <form method="post" class="actions"><?= csrf_field() ?><input type="hidden" name="acao" value="desfazer">
    <button class="btn ghost">↩ Desfazer: <?= $u['tipo'] === 'entrada' ? 'entrada' : 'baixa' ?> de <?= (int)$u['qtd'] ?></button></form>
  <?php endif; ?>
  <div class="actions"><a class="btn ghost" href="estoque.php">Voltar ao estoque</a></div>
  <script>
  document.querySelectorAll('.qtd-b').forEach(function (b) {
    b.addEventListener('click', function () {
      var i = document.querySelector('input[name=quantidade]');
      var v = (parseInt(i.value, 10) || 1) + parseInt(b.getAttribute('data-d'), 10);
      i.value = Math.max(1, Math.min(1000000, v));
    });
  });
  </script>
<?php endif; ?>

<?php if ($ultimas): ?>
<h2>Últimas movimentações</h2>
<div class="table-wrap"><table class="tbl"><thead><tr><th>Data</th><th>Tipo</th><th>Variação</th><th>Saldo</th><th>Setor</th><th>Usuário</th></tr></thead><tbody>
<?php foreach ($ultimas as $m): ?>
  <tr><td><?= h(date('d/m H:i', strtotime($m['criado_em']))) ?></td><td><?= h(MOV_TIPOS[$m['tipo']] ?? $m['tipo']) ?></td>
  <td class="<?= $m['quantidade'] > 0 ? 'mov-pos' : ($m['quantidade'] < 0 ? 'mov-neg' : '') ?>"><?= $m['tipo'] === 'edicao' ? '—' : ($m['quantidade'] > 0 ? '+' : '') . (int)$m['quantidade'] ?></td>
  <td><?= (int)$m['saldo_anterior'] ?> → <?= (int)$m['saldo_novo'] ?></td><td><?= h((string)($m['setor'] ?? '')) ?: '—' ?></td><td><?= h($m['usuario']) ?></td></tr>
<?php endforeach; ?></tbody></table></div>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
