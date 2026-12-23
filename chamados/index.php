<?php
require __DIR__ . '/inc/bootstrap.php';
require_login();
$pdo = db();

$tot = $pdo->query("SELECT COUNT(*) total,
  SUM(status='aberto') abertos, SUM(status='andamento') andamento,
  SUM(status='resolvido') resolvidos, SUM(status='cancelado') cancelados FROM chamados")->fetch();
$pend = (int)$tot['abertos'] + (int)$tot['andamento'];
$validos = (int)$tot['total'] - (int)$tot['cancelados'];
$taxa = $validos > 0 ? round(100 * (int)$tot['resolvidos'] / $validos) : 0;

// Últimos 12 meses (preenche meses sem chamados)
$rows = $pdo->query("SELECT DATE_FORMAT(data_abertura,'%Y-%m') mes, COUNT(*) total, SUM(status='resolvido') resolvidos, SUM(status='cancelado') cancelados
  FROM chamados WHERE data_abertura >= DATE_FORMAT(CURDATE() - INTERVAL 11 MONTH, '%Y-%m-01')
  GROUP BY mes")->fetchAll(PDO::FETCH_UNIQUE);
$meses = [];
for ($i = 11; $i >= 0; $i--) {
  $ym = date('Y-m', strtotime("first day of -$i month"));
  $meses[$ym] = ['total' => (int)($rows[$ym]['total'] ?? 0), 'resolvidos' => (int)($rows[$ym]['resolvidos'] ?? 0), 'cancelados' => (int)($rows[$ym]['cancelados'] ?? 0)];
}
$maxMes = max(1, ...array_column($meses, 'total'));

$forn = $pdo->query("SELECT f.id, f.nome, COUNT(c.id) total,
  SUM(c.status IN ('aberto','andamento')) pendentes, SUM(c.status='resolvido') resolvidos, SUM(c.status='cancelado') cancelados
  FROM fornecedores f LEFT JOIN chamados c ON c.fornecedor_id = f.id
  GROUP BY f.id, f.nome HAVING total > 0 ORDER BY pendentes DESC, total DESC")->fetchAll();

$antigos = $pdo->query("SELECT c.id, f.nome fornecedor, c.solicitacao, c.data_abertura, c.status,
  DATEDIFF(CURDATE(), c.data_abertura) dias
  FROM chamados c JOIN fornecedores f ON f.id = c.fornecedor_id
  WHERE c.status IN ('aberto','andamento') ORDER BY c.data_abertura ASC LIMIT 8")->fetchAll();

$ks = array_keys($meses); $mAt = $meses[$ks[11]]; $mAnt = $meses[$ks[10]];
$tv = isset($_GET['tv']);   // modo TV: tela limpa que se atualiza sozinha
$bodyClass = $tv ? 'wide tv' : '';
$extraHead = $tv ? '<meta http-equiv="refresh" content="120"><link rel="stylesheet" href="assets/css/tv.css">' : '';
$title = 'Painel';
include __DIR__ . '/inc/header.php';
?>
<h1>Painel de chamados externos</h1>
<?php if (!$tv): ?><p style="text-align:center;margin:-6px 0 8px"><a class="btn ghost" href="?tv=1">Modo painel</a></p><?php endif; ?>

<div class="cards">
  <a class="card" href="chamados.php"><span class="num"><?= (int)$tot['total'] ?></span><span>Total registrados</span></a>
  <a class="card warn" href="chamados.php?status=pendentes"><span class="num"><?= $pend ?></span><span>Pendentes</span></a>
  <a class="card ok" href="chamados.php?status=resolvido"><span class="num"><?= (int)$tot['resolvidos'] ?></span><span>Resolvidos</span></a>
  <div class="card"><span class="num"><?= $taxa ?>%</span><span>Taxa de resolução</span></div>
</div>

<?php $dif = $mAt['total'] - $mAnt['total'];
  $cmp = $dif === 0 ? 'igual a ' . mes_br($ks[10]) : ($dif > 0 ? '+' : '−') . abs($dif) . ' vs. ' . mes_br($ks[10]); ?>
<p class="count">Em <?= h(mes_br($ks[11])) ?> foram abertos <?= (int)$mAt['total'] ?> chamado(s) (<?= h($cmp) ?>).</p>

<h2>Abertos por mês</h2>
<div class="bars">
<?php foreach ($meses as $ym => $m): $lnk = 'chamados.php?mes=' . h($ym); $pct = round(100 * $m['total'] / $maxMes); $v = $m['total'] - $m['cancelados']; $taxaM = $v > 0 ? round(100 * $m['resolvidos'] / $v) . '%' : '—'; ?>
  <div class="bar-col">
    <a class="bar-val" href="<?= $lnk ?>"><?= $m['total'] ?></a>
    <span class="bar" style="height:<?= $pct ?>%">
      <a class="bar-all" href="<?= $lnk ?>" title="<?= h(mes_br($ym)) ?>: <?= $m['total'] ?> aberto(s), <?= $m['resolvidos'] ?> resolvido(s) · taxa de resolução: <?= $taxaM ?> — ver todos do mês" aria-label="Ver todos os chamados de <?= h(mes_br($ym)) ?>"></a>
      <?php if ($m['resolvidos'] > 0): ?><a class="bar-ok" style="height:<?= round(100 * $m['resolvidos'] / $m['total']) ?>%" href="<?= $lnk ?>&amp;status=resolvido" title="<?= h(mes_br($ym)) ?>: <?= $m['resolvidos'] ?> resolvido(s) · taxa de resolução do mês: <?= $taxaM ?> — ver só os resolvidos" aria-label="Ver só os resolvidos de <?= h(mes_br($ym)) ?>"></a><?php endif; ?>
    </span>
    <a class="bar-lbl" href="<?= $lnk ?>"><?= h(mes_br($ym)) ?></a>
  </div>
<?php endforeach; ?>
</div>
<p class="legend"><i class="sw sw-all"></i> Abertos no mês <i class="sw sw-ok"></i> Já resolvidos · clique na barra para ver o mês, ou na parte verde para ver só os resolvidos</p>

<div class="two">
  <div>
    <h2>Por fornecedor</h2>
    <?php if (!$forn): ?><p class="empty">Nenhum chamado registrado ainda. <a href="chamado_form.php">Cadastre o primeiro.</a></p><?php else: ?>
    <table class="tbl"><thead><tr><th>Fornecedor</th><th>Total</th><th>Pendentes</th><th>Resolvidos</th><th title="Resolvidos ÷ (total − cancelados)">Taxa de resolução</th></tr></thead><tbody>
    <?php foreach ($forn as $f): ?>
      <tr><td><a href="chamados.php?fornecedor=<?= (int)$f['id'] ?>"><?= h($f['nome']) ?></a></td>
      <td><?= (int)$f['total'] ?></td><td><?= (int)$f['pendentes'] ?></td><td><?= (int)$f['resolvidos'] ?></td>
      <?php $v = (int)$f['total'] - (int)$f['cancelados']; ?><td><b><?= $v > 0 ? round(100 * (int)$f['resolvidos'] / $v) . '%' : '—' ?></b></td></tr>
    <?php endforeach; ?></tbody></table>
    <?php endif; ?>
  </div>
  <div>
    <h2>Pendentes mais antigos</h2>
    <?php if (!$antigos): ?><p class="empty">Nenhum chamado pendente.</p><?php else: ?>
    <table class="tbl"><thead><tr><th>Fornecedor</th><th>Solicitação</th><th>Dias</th></tr></thead><tbody>
    <?php foreach ($antigos as $a): ?>
      <tr><td><?= h($a['fornecedor']) ?></td>
      <td class="left"><a href="chamado_form.php?id=<?= (int)$a['id'] ?>"><?= h(mb_strimwidth($a['solicitacao'], 0, 70, '…')) ?></a></td>
      <td><span class="pill <?= $a['dias'] > 30 ? 'late' : '' ?>"><?= (int)$a['dias'] ?></span></td></tr>
    <?php endforeach; ?></tbody></table>
    <?php endif; ?>
  </div>
</div>
<?php if ($tv): ?><p class="tv-rodape">Atualizado às <?= date('H:i') ?> · a página recarrega a cada 2 minutos · <a href="index.php">Sair do modo TV</a></p><?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
