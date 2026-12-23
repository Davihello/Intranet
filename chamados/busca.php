<?php
require __DIR__ . '/inc/bootstrap.php';
require_login();
$pdo = db();

$q = mb_substr(is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '', 0, 100);
$termos = array_slice(array_values(array_filter(preg_split('/\s+/u', $q) ?: [], fn($t) => $t !== '')), 0, 5);
$chamados = []; $total = 0; $equip = [];

// Destaca os termos encontrados (escapa o texto antes, então é seguro)
function destacar(string $texto, array $termos): string {
  if (!$termos) return h($texto);
  $re = '/(' . implode('|', array_map(fn($t) => preg_quote($t, '/'), $termos)) . ')/iu';
  $partes = preg_split($re, $texto, -1, PREG_SPLIT_DELIM_CAPTURE);
  if ($partes === false) return h($texto);
  $out = '';
  foreach ($partes as $i => $p) $out .= $i % 2 ? '<mark>' . h($p) . '</mark>' : h($p);
  return $out;
}
function like_seguro(string $t): string { return '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $t) . '%'; }

if ($termos) {
  // Atalho: um único código ou protocolo exato abre direto o chamado
  if (count($termos) === 1) {
    $t = $termos[0]; $cands = [];
    if (ctype_digit($t)) {
      $s = $pdo->prepare('SELECT id FROM chamados WHERE id = ?'); $s->execute([(int)$t]);
      foreach ($s->fetchAll(PDO::FETCH_COLUMN) as $x) $cands[(int)$x] = true;
    }
    $s = $pdo->prepare('SELECT id FROM chamados WHERE protocolo = ?'); $s->execute([$t]);
    foreach ($s->fetchAll(PDO::FETCH_COLUMN) as $x) $cands[(int)$x] = true;
    if (count($cands) === 1) redirect('chamado_form.php?id=' . array_key_first($cands));
  }

  // Todas as palavras precisam aparecer (em qualquer campo): protocolo, código, solicitação, observação ou fornecedor
  $conds = []; $par = [];
  foreach ($termos as $t) {
    $like = like_seguro($t);
    $c = '(c.solicitacao LIKE ? OR c.protocolo LIKE ? OR c.observacao LIKE ? OR c.resolucao LIKE ? OR f.nome LIKE ?';
    array_push($par, $like, $like, $like, $like, $like);
    if (ctype_digit($t)) { $c .= ' OR c.id = ?'; $par[] = (int)$t; }
    $conds[] = $c . ')';
  }
  $w = 'WHERE ' . implode(' AND ', $conds);
  $from = "FROM chamados c JOIN fornecedores f ON f.id = c.fornecedor_id $w";
  $cnt = $pdo->prepare("SELECT COUNT(*) $from"); $cnt->execute($par);
  $total = (int)$cnt->fetchColumn();
  $st = $pdo->prepare("SELECT c.id, c.protocolo, c.solicitacao, c.observacao, c.resolucao, c.status, c.data_abertura, f.nome fornecedor $from
    ORDER BY (c.id = ?) DESC, (c.protocolo = ?) DESC, c.data_abertura DESC, c.id DESC LIMIT 50");
  $st->execute(array_merge($par, [ctype_digit($q) ? (int)$q : 0, $q]));
  $chamados = $st->fetchAll();

  // Equipamentos do estoque (só aparece se o módulo Estoque estiver instalado)
  try {
    $ec = []; $ep = [];
    foreach ($termos as $t) { $ec[] = '(nome LIKE ? OR codigo_fornecedor LIKE ?)'; $l = like_seguro($t); array_push($ep, $l, $l); }
    $sql = 'SELECT id, nome, codigo_fornecedor, quantidade, estoque_minimo FROM estoque_equipamentos WHERE ativo = 1 AND ' . implode(' AND ', $ec);
    if (count($termos) === 1 && ctype_digit($termos[0])) {
      $l = like_seguro($termos[0]);
      $sql = 'SELECT id, nome, codigo_fornecedor, quantidade, estoque_minimo FROM estoque_equipamentos WHERE ativo = 1 AND (nome LIKE ? OR codigo_fornecedor LIKE ? OR id = ?)';
      $ep = [$l, $l, (int)$termos[0]];
    }
    $se = $pdo->prepare($sql . ' ORDER BY nome LIMIT 10'); $se->execute($ep);
    $equip = $se->fetchAll();
  } catch (PDOException $e) { $equip = []; }
}

$title = 'Busca'; $bodyClass = 'wide';
include __DIR__ . '/inc/header.php';
?>
<h1>Busca</h1>
<?php if (!$termos): ?>
  <p class="empty">Digite no campo do topo um <b>protocolo</b>, um <b>código</b> do chamado ou uma <b>palavra</b> (fornecedor, trecho da solicitação ou observação).</p>
<?php else: ?>
  <p class="count"><?= $total ?> chamado(s) encontrado(s) para <b><?= h($q) ?></b><?= $total > 50 ? ' · mostrando os 50 mais relevantes' : '' ?>
    <?php if ($total > 50): ?> · <a href="chamados.php?q=<?= h(urlencode($q)) ?>">ver na lista de chamados</a><?php endif; ?></p>
  <?php if (!$chamados): ?>
    <p class="empty">Nenhum chamado encontrado. Tente outra palavra ou apenas parte do protocolo.</p>
  <?php else: ?>
  <div class="table-wrap"><table class="tbl">
    <thead><tr><th>Código</th><th>Fornecedor</th><th>Protocolo</th><th>Solicitação</th><th>Aberto em</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($chamados as $c): ?>
      <tr>
        <td><b><?= (int)$c['id'] ?></b></td>
        <td><?= destacar($c['fornecedor'], $termos) ?></td>
        <td><?= $c['protocolo'] ? destacar($c['protocolo'], $termos) : '—' ?></td>
        <td class="left"><?= destacar(mb_strimwidth($c['solicitacao'], 0, 150, '…'), $termos) ?>
          <?php foreach ($termos as $t) if ($c['observacao'] && mb_stripos($c['observacao'], $t) !== false) { echo '<small class="obs">Obs.: ' . destacar(mb_strimwidth($c['observacao'], 0, 110, '…'), $termos) . '</small>'; break; } ?>
          <?php foreach ($termos as $t) if (!empty($c['resolucao']) && mb_stripos($c['resolucao'], $t) !== false) { echo '<small class="obs">Resolução: ' . destacar(mb_strimwidth($c['resolucao'], 0, 130, '…'), $termos) . '</small>'; break; } ?></td>
        <td><?= data_br($c['data_abertura']) ?></td>
        <td><span class="status s-<?= h($c['status']) ?>"><?= h(STATUS[$c['status']]) ?></span></td>
        <td class="acoes"><a class="btn-mini ok" href="chamado_form.php?id=<?= (int)$c['id'] ?>">Abrir</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>

  <?php if ($equip): ?>
  <h2>Equipamentos do estoque</h2>
  <div class="table-wrap"><table class="tbl">
    <thead><tr><th>ID</th><th>Nome</th><th>Cód. fornecedor</th><th>Quantidade</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($equip as $e): ?>
      <tr><td><?= (int)$e['id'] ?></td><td class="left"><?= destacar($e['nome'], $termos) ?></td><td><?= !empty($e['codigo_fornecedor']) ? destacar($e['codigo_fornecedor'], $termos) : '—' ?></td><td><?= (int)$e['quantidade'] ?></td>
        <td class="acoes"><a class="btn-mini" href="estoque.php?q=<?= h(urlencode($e['nome'])) ?>">Ver no estoque</a></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
