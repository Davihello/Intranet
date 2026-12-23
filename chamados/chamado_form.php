<?php
require __DIR__ . '/inc/bootstrap.php';
require_login();
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$c = ['fornecedor_id' => (int)($_GET['fornecedor'] ?? 0), 'protocolo' => '', 'solicitacao' => '', 'status' => 'aberto',
      'data_abertura' => date('Y-m-d'), 'data_resolucao' => '', 'observacao' => '', 'resolucao' => ''];
if ($id) {
  $st = $pdo->prepare('SELECT * FROM chamados WHERE id=?'); $st->execute([$id]);
  $c = $st->fetch() ?: redirect('chamados.php');
}
// Duplicar: novo chamado com os mesmos dados (fornecedor, solicitação e observação)
$dup = (int)($_GET['duplicar'] ?? 0);
if (!$id && $dup) {
  $st = $pdo->prepare('SELECT fornecedor_id, solicitacao, observacao FROM chamados WHERE id=?'); $st->execute([$dup]);
  if ($o = $st->fetch()) { $c['fornecedor_id'] = (int)$o['fornecedor_id']; $c['solicitacao'] = $o['solicitacao']; $c['observacao'] = (string)$o['observacao']; }
  else $dup = 0;
}
$statusAnterior = $c['status'];   // status gravado antes desta edição
// Vindo do botão "Resolver" da lista: já abre com o status Resolvido para informar a resolução
if ($id && ($_GET['resolver'] ?? '') === '1' && $_SERVER['REQUEST_METHOD'] !== 'POST' && !in_array($c['status'], ['resolvido', 'cancelado'], true)) {
  $c['status'] = 'resolvido'; $c['data_resolucao'] = date('Y-m-d');
}
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $c = array_merge($c, [
    'fornecedor_id' => (int)($_POST['fornecedor_id'] ?? 0),
    'protocolo' => trim($_POST['protocolo'] ?? ''),
    'solicitacao' => trim($_POST['solicitacao'] ?? ''),
    'status' => $_POST['status'] ?? 'aberto',
    'data_abertura' => $_POST['data_abertura'] ?? '',
    'data_resolucao' => $_POST['data_resolucao'] ?? '',
    'observacao' => trim($_POST['observacao'] ?? ''),
    'resolucao' => is_string($_POST['resolucao'] ?? null) ? trim($_POST['resolucao']) : '',
  ]);
  $okData = function ($d) { if (!is_string($d)) return false; $x = DateTime::createFromFormat('Y-m-d', $d); return $x && $x->format('Y-m-d') === $d; };
  if (!$c['fornecedor_id'] || $c['solicitacao'] === '') $erro = 'Escolha o fornecedor e descreva a solicitação.';
  elseif (!isset(STATUS[$c['status']])) $erro = 'Status inválido.';
  elseif (!$okData($c['data_abertura'])) $erro = 'Informe uma data de abertura válida.';
  elseif ($c['data_abertura'] > date('Y-m-d')) $erro = 'A data de abertura não pode ser futura.';
  elseif ($c['status'] === 'resolvido' && $okData($c['data_resolucao']) && $c['data_resolucao'] < $c['data_abertura']) $erro = 'A data de resolução não pode ser anterior à data de abertura.';
  elseif ($c['status'] === 'resolvido' && $okData($c['data_resolucao']) && $c['data_resolucao'] > date('Y-m-d')) $erro = 'A data de resolução não pode ser futura.';
  elseif ($c['status'] === 'resolvido' && $statusAnterior !== 'resolvido' && $c['resolucao'] === '') $erro = 'Descreva como o problema foi resolvido.';
  elseif (mb_strlen($c['resolucao']) > 5000) $erro = 'A resolução pode ter no máximo 5.000 caracteres.';
  else {
    if ($c['status'] === 'resolvido') { if (!$okData($c['data_resolucao'])) $c['data_resolucao'] = date('Y-m-d'); }
    else $c['data_resolucao'] = null;
    $vals = [$c['fornecedor_id'], $c['protocolo'] ?: null, $c['solicitacao'], $c['status'], $c['data_abertura'], $c['data_resolucao'], $c['observacao'] ?: null, $c['resolucao'] ?: null];
    if ($id) {
      $pdo->prepare('UPDATE chamados SET fornecedor_id=?, protocolo=?, solicitacao=?, status=?, data_abertura=?, data_resolucao=?, observacao=?, resolucao=? WHERE id=?')->execute([...$vals, $id]);
      flash('Chamado atualizado.');
      log_acao('chamado editado', "id $id");
    } else {
      $pdo->prepare('INSERT INTO chamados (fornecedor_id, protocolo, solicitacao, status, data_abertura, data_resolucao, observacao, resolucao, criado_por) VALUES (?,?,?,?,?,?,?,?,?)')
          ->execute([...$vals, $_SESSION['user']['usuario']]);
      flash('Chamado cadastrado.');
      log_acao('chamado criado', 'fornecedor id ' . $c['fornecedor_id'] . ($c['protocolo'] ? ' · protocolo ' . $c['protocolo'] : ''));
    }
    redirect('chamados.php');
  }
}
$fornecedores = $pdo->prepare('SELECT id, nome, site FROM fornecedores WHERE ativo=1 OR id=? ORDER BY nome');
$fornecedores->execute([$c['fornecedor_id']]);
$fornecedores = $fornecedores->fetchAll();

$title = $id ? 'Editar chamado' : 'Novo chamado'; $bodyClass = 'narrow';
include __DIR__ . '/inc/header.php';
?>
<h1><?= $id ? 'Editar chamado externo' : 'Cadastre novo chamado externo' ?></h1>
<?php if ($erro): ?><div class="flash erro"><?= h($erro) ?></div><?php endif; ?>
<?php if ($dup && !$id): ?><div class="flash">Dados copiados do chamado nº <?= (int)$dup ?>. Informe o novo protocolo, confira a data e salve.</div><?php endif; ?>
<form method="post" class="form" id="form-chamado">
  <?= csrf_field() ?>
  <label>Fornecedor
    <select name="fornecedor_id" required>
      <option value="">Selecione…</option>
      <?php foreach ($fornecedores as $f): ?><option value="<?= (int)$f['id'] ?>" data-site="<?= h($f['site']) ?>" <?= (int)$c['fornecedor_id'] === (int)$f['id'] ? 'selected' : '' ?>><?= h($f['nome']) ?></option><?php endforeach; ?>
    </select>
    <a id="site-forn" href="#" target="_blank" rel="noopener" hidden>Abrir o site de chamados deste fornecedor ↗</a>
  </label>
  <label>Protocolo do fornecedor <input name="protocolo" value="<?= h($c['protocolo']) ?>" placeholder="Nº do chamado no site deles (opcional)"></label>
  <label>Solicitação <textarea name="solicitacao" rows="4" required placeholder="Descreva o que foi solicitado"><?= h($c['solicitacao']) ?></textarea></label>
  <div class="row">
    <label>Data de abertura <input type="date" name="data_abertura" value="<?= h($c['data_abertura']) ?>" required></label>
    <label>Status
      <select name="status" id="status">
        <?php foreach (STATUS as $k => $v): ?><option value="<?= $k ?>" <?= $c['status'] === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?>
      </select>
    </label>
    <label id="wrap-resolucao">Data de resolução <input type="date" name="data_resolucao" value="<?= h($c['data_resolucao']) ?>"></label>
  </div>
  <label id="wrap-solucao" data-obrigatoria="<?= $statusAnterior !== 'resolvido' ? '1' : '0' ?>">Resolução do problema <textarea name="resolucao" id="resolucao" rows="3" maxlength="5000" placeholder="Descreva o que foi feito para resolver (ex.: troca da peça, orientação do fornecedor, reinício do serviço…)"><?= h($c['resolucao'] ?? '') ?></textarea></label>
  <label>Observações <textarea name="observacao" rows="2" placeholder="Contato, previsão, retorno do fornecedor…"><?= h($c['observacao']) ?></textarea></label>
  <div class="actions">
    <button class="btn"><?= $id ? 'Salvar alterações' : 'Cadastrar chamado' ?></button>
    <button type="reset" class="btn ghost">Limpar</button>
    <a class="btn ghost" href="chamados.php">Ver lista de chamados</a>
    <?php if ($id): ?><a class="btn ghost" href="chamado_form.php?duplicar=<?= (int)$id ?>">Duplicar</a><a class="btn ghost" href="chamado_imprimir.php?id=<?= (int)$id ?>" target="_blank" rel="noopener">Imprimir ficha</a><?php endif; ?>
  </div>
</form>
<script>
(function () {
  var s = document.querySelector('select[name=fornecedor_id]'), a = document.getElementById('site-forn');
  if (!s || !a) return;
  function sync() {
    var o = s.options[s.selectedIndex], u = o ? o.getAttribute('data-site') : '';
    if (u && /^https?:\/\//i.test(u)) { a.href = u; a.hidden = false; } else { a.hidden = true; }
  }
  s.addEventListener('change', sync); sync();
})();
(function () {
  var st = document.getElementById('status'), w = document.getElementById('wrap-solucao'), ta = document.getElementById('resolucao');
  if (!st || !w || !ta) return;
  function syncR() {
    var res = st.value === 'resolvido';
    w.style.display = res ? '' : 'none';
    ta.required = res && w.getAttribute('data-obrigatoria') === '1';
  }
  st.addEventListener('change', syncR); syncR();
  <?php if (($_GET['resolver'] ?? '') === '1'): ?>if (st.value === 'resolvido') ta.focus();<?php endif; ?>

})();
</script>
<?php include __DIR__ . '/inc/footer.php'; ?>
