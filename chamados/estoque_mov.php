<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/estoque.php';
require_login();
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM estoque_equipamentos WHERE id=?'); $st->execute([$id]);
$e = $st->fetch() ?: redirect('estoque.php');

$tipos = ['entrada' => 'Entrada (adiciona ao estoque)', 'saida' => 'Saída (retira do estoque)'];
if (is_admin()) $tipos['ajuste'] = 'Ajuste de inventário (informe a quantidade contada)';
$tipo = is_string($_GET['tipo'] ?? null) && isset($tipos[$_GET['tipo']]) ? $_GET['tipo'] : 'entrada';
$erro = ''; $qtdPost = ''; $motivo = ''; $setorPost = '';
$setores = setores_ativos($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $tipo = is_string($_POST['tipo'] ?? null) && isset($tipos[$_POST['tipo']]) ? $_POST['tipo'] : '';
  $qtdPost = is_string($_POST['quantidade'] ?? null) ? trim($_POST['quantidade']) : '';
  $motivo = is_string($_POST['motivo'] ?? null) ? trim($_POST['motivo']) : '';
  $setorPost = is_string($_POST['setor'] ?? null) ? trim($_POST['setor']) : '';
  $qtd = ctype_digit($qtdPost) ? (int)$qtdPost : -1;
  if ((int)$e['ativo'] !== 1) $erro = 'Este equipamento está desativado ou excluído.';
  elseif ($tipo === '') { $erro = 'Escolha o tipo de movimentação.'; $tipo = 'entrada'; }
  elseif ($qtd < 0 || $qtd > 1000000 || ($tipo !== 'ajuste' && $qtd < 1)) $erro = 'Informe uma quantidade válida.';
  elseif ($tipo === 'ajuste' && $motivo === '') $erro = 'Informe o motivo do ajuste.';
  elseif ($tipo !== 'ajuste' && !in_array($setorPost, $setores, true)) $erro = 'Selecione o setor.';
  elseif (mb_strlen($motivo) > 255) $erro = 'O motivo pode ter no máximo 255 caracteres.';
  else {
    try {
      $pdo->beginTransaction();
      $l = $pdo->prepare('SELECT quantidade FROM estoque_equipamentos WHERE id=? FOR UPDATE'); $l->execute([$id]);
      $atual = (int)$l->fetchColumn();
      $novo = $tipo === 'entrada' ? $atual + $qtd : ($tipo === 'saida' ? $atual - $qtd : $qtd);
      if ($novo < 0) { $pdo->rollBack(); $erro = "A saída é maior que o saldo disponível ($atual)."; }
      elseif ($novo > 100000000) { $pdo->rollBack(); $erro = 'Quantidade final acima do limite permitido.'; }
      else {
        $pdo->prepare('UPDATE estoque_equipamentos SET quantidade=? WHERE id=?')->execute([$novo, $id]);
        registrar_mov($pdo, $id, $tipo, $novo - $atual, $atual, $novo, $motivo, $tipo === 'ajuste' ? '' : $setorPost);
        $pdo->commit();
        log_acao('estoque: ' . $tipo, $e['nome'] . ' · ' . $atual . ' → ' . $novo . ($tipo === 'ajuste' ? '' : ' · setor ' . $setorPost));
        flash(['entrada' => 'Entrada registrada.', 'saida' => 'Saída registrada.', 'ajuste' => 'Ajuste registrado.'][$tipo] . ' Saldo atual: ' . $novo . '.');
        redirect('estoque.php');
      }
    } catch (Throwable $ex) {
      if ($pdo->inTransaction()) $pdo->rollBack();
      throw $ex;
    }
  }
}
$ult = $pdo->prepare('SELECT * FROM estoque_movimentacoes WHERE equipamento_id=? ORDER BY id DESC LIMIT 5'); $ult->execute([$id]);
$ultimas = $ult->fetchAll();

$title = 'Movimentar estoque'; $bodyClass = 'narrow';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/estoque.css">
<h1>Movimentar estoque</h1>
<div class="est-info"><b><?= h($e['nome']) ?></b><br>Saldo atual: <b><?= (int)$e['quantidade'] ?></b><?= (int)$e['estoque_minimo'] ? ' · mínimo: ' . (int)$e['estoque_minimo'] : '' ?></div>
<?php if ($erro): ?><div class="flash erro"><?= h($erro) ?></div><?php endif; ?>
<form method="post" class="form">
  <?= csrf_field() ?>
  <label>Tipo de movimentação
    <select name="tipo">
      <?php foreach ($tipos as $k => $v): ?><option value="<?= $k ?>" <?= $tipo === $k ? 'selected' : '' ?>><?= h($v) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label id="wrap-setor">Setor <small>(destino da saída / origem da entrada)</small>
    <select name="setor" id="setor" required>
      <option value="">Selecione o setor…</option>
      <?php foreach ($setores as $sNome): ?><option value="<?= h($sNome) ?>" <?= $setorPost === $sNome ? 'selected' : '' ?>><?= h($sNome) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label>Quantidade <input type="number" name="quantidade" min="0" max="1000000" value="<?= h($qtdPost) ?>" required autofocus></label>
  <label>Motivo / observação <input name="motivo" maxlength="255" value="<?= h($motivo) ?>" placeholder="Ex.: usado no chamado 123, compra NF 456, contagem do inventário"></label>
  <div class="actions">
    <button class="btn">Registrar</button>
    <a class="btn ghost" href="estoque.php">Cancelar</a>
  </div>
</form>

<?php if ($ultimas): ?>
<h2>Últimas movimentações deste item</h2>
<div class="table-wrap"><table class="tbl"><thead><tr><th>Data</th><th>Tipo</th><th>Variação</th><th>Saldo</th><th>Usuário</th></tr></thead><tbody>
<?php foreach ($ultimas as $m): ?>
  <tr><td><?= h(date('d/m/Y H:i', strtotime($m['criado_em']))) ?></td><td><?= h(MOV_TIPOS[$m['tipo']] ?? $m['tipo']) ?></td>
  <td class="<?= $m['quantidade'] > 0 ? 'mov-pos' : ($m['quantidade'] < 0 ? 'mov-neg' : '') ?>"><?= $m['tipo'] === 'edicao' ? '—' : ($m['quantidade'] > 0 ? '+' : '') . (int)$m['quantidade'] ?></td>
  <td><?= (int)$m['saldo_anterior'] ?> → <?= (int)$m['saldo_novo'] ?></td><td><?= h($m['usuario']) ?></td></tr>
<?php endforeach; ?></tbody></table></div>
<?php endif; ?>
<script>
(function () {
  var t = document.querySelector('select[name=tipo]'), w = document.getElementById('wrap-setor'), s = document.getElementById('setor');
  if (!t || !w || !s) return;
  function sync() { var aj = t.value === 'ajuste'; w.style.display = aj ? 'none' : ''; s.required = !aj; }
  t.addEventListener('change', sync); sync();
})();
</script>
<?php include __DIR__ . '/inc/footer.php'; ?>
