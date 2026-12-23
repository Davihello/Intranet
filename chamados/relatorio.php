<?php
require __DIR__ . '/inc/bootstrap.php';
require_login();
$pdo = db();

/* ---------- funções de apoio ---------- */
function metricas(PDO $pdo, string $ini, string $fim, string $ref): array {
  $st = $pdo->prepare("SELECT
    COALESCE(SUM(data_abertura BETWEEN ? AND ?),0) abertos,
    COALESCE(SUM(data_abertura BETWEEN ? AND ? AND status='cancelado'),0) cancelados,
    COALESCE(SUM(data_abertura BETWEEN ? AND ? AND status='resolvido'),0) abertos_resolvidos,
    COALESCE(SUM(status='resolvido' AND data_resolucao BETWEEN ? AND ?),0) fechados,
    AVG(CASE WHEN status='resolvido' AND data_resolucao BETWEEN ? AND ? THEN DATEDIFF(data_resolucao, data_abertura) END) tempo_medio,
    COALESCE(SUM(status<>'cancelado' AND data_abertura <= ? AND (data_resolucao IS NULL OR data_resolucao > ?)),0) pendentes
    FROM chamados");
  $st->execute([$ini, $fim, $ini, $fim, $ini, $fim, $ini, $fim, $ini, $fim, $ref, $ref]);
  $r = $st->fetch();
  foreach (['abertos', 'cancelados', 'abertos_resolvidos', 'fechados', 'pendentes'] as $k) $r[$k] = (int)$r[$k];
  $r['tempo_medio'] = $r['tempo_medio'] !== null ? (float)$r['tempo_medio'] : null;
  return $r;
}
function plural(int $n, string $um, string $varios): string { return $n . ' ' . ($n === 1 ? $um : $varios); }
function comp_int(int $a, int $b): string {
  $d = $a - $b;
  if ($d === 0) return 'igual ao mês anterior';
  return ($d > 0 ? '+' : '−') . abs($d) . ' vs. mês anterior';
}
function comp_dec(?float $a, ?float $b): string {
  if ($a === null || $b === null) return 'sem comparação';
  $d = round($a - $b, 1);
  if ($d == 0) return 'igual ao mês anterior';
  return ($d > 0 ? '+' : '−') . number_format(abs($d), 1, ',', '.') . ' dia(s) vs. mês anterior';
}
function fmt_dec(?float $v): string { return $v === null ? '—' : number_format($v, 1, ',', '.'); }

/* ---------- período ---------- */
$mIn = $_GET['mes'] ?? '';
$mes = is_string($mIn) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mIn) ? $mIn : date('Y-m');
$ini = $mes . '-01';
$fim = date('Y-m-t', strtotime($ini));
$hoje = date('Y-m-d');
$ref = $fim < $hoje ? $fim : $hoje;                       // se o mês ainda não acabou, vale a data de hoje
$antIni = date('Y-m-01', strtotime("$ini -1 month"));
$antFim = date('Y-m-t', strtotime($antIni));
$mesTxt = mes_br($mes);

$atual = metricas($pdo, $ini, $fim, $ref);
$ant = metricas($pdo, $antIni, $antFim, $antFim);
$saldo = $atual['fechados'] - $atual['abertos'];
$validos = $atual['abertos'] - $atual['cancelados'];
$taxa = $validos > 0 ? round(100 * $atual['abertos_resolvidos'] / $validos) : null;

/* ---------- pendentes na data de referência ---------- */
$st = $pdo->prepare("SELECT c.id, c.protocolo, c.solicitacao, c.data_abertura, f.nome fornecedor
  FROM chamados c JOIN fornecedores f ON f.id = c.fornecedor_id
  WHERE c.status <> 'cancelado' AND c.data_abertura <= ? AND (c.data_resolucao IS NULL OR c.data_resolucao > ?)
  ORDER BY c.data_abertura, c.id");
$st->execute([$ref, $ref]);
$pend = $st->fetchAll();
$refDt = new DateTime($ref);
$faixas = ['0 a 15 dias' => 0, '16 a 30 dias' => 0, '31 a 60 dias' => 0, 'Mais de 60 dias' => 0];
$acima30 = 0;
foreach ($pend as $i => $p) {
  $d = (new DateTime($p['data_abertura']))->diff($refDt)->days;
  $pend[$i]['dias'] = $d;
  if ($d > 30) $acima30++;
  if ($d <= 15) $faixas['0 a 15 dias']++;
  elseif ($d <= 30) $faixas['16 a 30 dias']++;
  elseif ($d <= 60) $faixas['31 a 60 dias']++;
  else $faixas['Mais de 60 dias']++;
}

/* ---------- por fornecedor ---------- */
$st = $pdo->prepare("SELECT f.nome,
    COALESCE(SUM(c.data_abertura BETWEEN ? AND ?),0) abertos,
    COALESCE(SUM(c.status='resolvido' AND c.data_resolucao BETWEEN ? AND ?),0) fechados,
    COALESCE(SUM(c.status<>'cancelado' AND c.data_abertura <= ? AND (c.data_resolucao IS NULL OR c.data_resolucao > ?)),0) pendentes,
    AVG(CASE WHEN c.status='resolvido' AND c.data_resolucao BETWEEN ? AND ? THEN DATEDIFF(c.data_resolucao, c.data_abertura) END) tempo
  FROM fornecedores f LEFT JOIN chamados c ON c.fornecedor_id = f.id
  GROUP BY f.id, f.nome
  HAVING abertos > 0 OR fechados > 0 OR pendentes > 0
  ORDER BY pendentes DESC, abertos DESC, f.nome");
$st->execute([$ini, $fim, $ini, $fim, $ref, $ref, $ini, $fim]);
$porForn = $st->fetchAll();

/* ---------- evolução dos últimos 6 meses ---------- */
$tr = [];
for ($i = 5; $i >= 0; $i--) $tr[date('Y-m', strtotime("$ini -$i month"))] = ['a' => 0, 'f' => 0];
$trIni = array_key_first($tr) . '-01';
$q = $pdo->prepare("SELECT DATE_FORMAT(data_abertura,'%Y-%m') m, COUNT(*) FROM chamados WHERE data_abertura BETWEEN ? AND ? GROUP BY m");
$q->execute([$trIni, $fim]);
foreach ($q->fetchAll(PDO::FETCH_KEY_PAIR) as $k => $v) if (isset($tr[$k])) $tr[$k]['a'] = (int)$v;
$q = $pdo->prepare("SELECT DATE_FORMAT(data_resolucao,'%Y-%m') m, COUNT(*) FROM chamados WHERE status='resolvido' AND data_resolucao BETWEEN ? AND ? GROUP BY m");
$q->execute([$trIni, $fim]);
foreach ($q->fetchAll(PDO::FETCH_KEY_PAIR) as $k => $v) if (isset($tr[$k])) $tr[$k]['f'] = (int)$v;
$maxTr = max(1, ...array_values(array_map(fn($x) => max($x['a'], $x['f']), $tr)));

/* ---------- detalhamento ---------- */
$st = $pdo->prepare("SELECT c.*, f.nome fornecedor FROM chamados c JOIN fornecedores f ON f.id = c.fornecedor_id
  WHERE c.data_abertura BETWEEN ? AND ? ORDER BY c.data_abertura, c.id");
$st->execute([$ini, $fim]);
$listaAbertos = $st->fetchAll();
$st = $pdo->prepare("SELECT c.*, f.nome fornecedor, DATEDIFF(c.data_resolucao, c.data_abertura) dias
  FROM chamados c JOIN fornecedores f ON f.id = c.fornecedor_id
  WHERE c.status = 'resolvido' AND c.data_resolucao BETWEEN ? AND ? ORDER BY c.data_resolucao, c.id");
$st->execute([$ini, $fim]);
$listaFechados = $st->fetchAll();

/* ---------- resumo em texto ---------- */
$resumo = [];
$resumo[] = 'Em ' . $mesTxt . ' foram abertos ' . plural($atual['abertos'], 'chamado', 'chamados') . ' (' . comp_int($atual['abertos'], $ant['abertos']) . ') e fechados '
  . plural($atual['fechados'], 'chamado', 'chamados') . ' (' . comp_int($atual['fechados'], $ant['fechados']) . ')'
  . ($saldo > 0 ? ', fechando mais do que abrindo.' : ($saldo < 0 ? ', abrindo mais do que fechando.' : '.'));
if ($atual['pendentes'] === 0) $resumo[] = 'Não há chamados pendentes em ' . data_br($ref) . '.';
else $resumo[] = 'Há ' . plural($atual['pendentes'], 'chamado pendente', 'chamados pendentes') . ' em ' . data_br($ref)
  . ($acima30 > 0 ? ', sendo ' . $acima30 . ' com mais de 30 dias em aberto.' : ', nenhum com mais de 30 dias em aberto.');
if ($atual['tempo_medio'] !== null) $resumo[] = 'Tempo médio de resolução dos chamados fechados no mês: ' . fmt_dec($atual['tempo_medio']) . ' dias (' . comp_dec($atual['tempo_medio'], $ant['tempo_medio']) . ').';
else $resumo[] = 'Nenhum chamado foi fechado no mês.';
if ($porForn && (int)$porForn[0]['pendentes'] > 0) $resumo[] = 'Fornecedor com mais pendências: ' . $porForn[0]['nome'] . ' (' . (int)$porForn[0]['pendentes'] . ').';

/* ---------- lista de meses para o seletor ---------- */
$meses = $pdo->query("SELECT DISTINCT DATE_FORMAT(data_abertura,'%Y-%m') FROM chamados
  UNION SELECT DATE_FORMAT(data_resolucao,'%Y-%m') FROM chamados WHERE data_resolucao IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
$meses[] = date('Y-m'); $meses[] = $mes;
$meses = array_unique($meses); rsort($meses);

if (isset($_GET['csv'])) {   // exporta os indicadores do mês
  log_acao('exportou indicadores do relatório (CSV)', $mes);
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="relatorio_' . $mes . '.csv"');
  echo "\xEF\xBB\xBF";
  $o = fopen('php://output', 'w');
  fputcsv($o, ['Relatório mensal de chamados externos', $mesTxt], ';');
  fwrite($o, "\n");
  fputcsv($o, ['Indicador', $mesTxt, mes_br(substr($antIni, 0, 7))], ';');
  fputcsv($o, ['Abertos no mês', $atual['abertos'], $ant['abertos']], ';');
  fputcsv($o, ['Fechados no mês', $atual['fechados'], $ant['fechados']], ';');
  fputcsv($o, ['Saldo (fechados - abertos)', $saldo, $ant['fechados'] - $ant['abertos']], ';');
  fputcsv($o, ['Pendentes em ' . data_br($ref), $atual['pendentes'], $ant['pendentes']], ';');
  fputcsv($o, ['Tempo médio de resolução (dias)', fmt_dec($atual['tempo_medio']), fmt_dec($ant['tempo_medio'])], ';');
  fputcsv($o, ['Taxa de resolução dos abertos no mês (%)', $taxa === null ? '' : $taxa], ';');
  fwrite($o, "\n");
  fputcsv($o, ['Fornecedor', 'Abertos', 'Fechados', 'Pendentes', 'Tempo médio (dias)'], ';');
  foreach ($porForn as $fn) fputcsv($o, [csv_seguro($fn['nome']), (int)$fn['abertos'], (int)$fn['fechados'], (int)$fn['pendentes'], fmt_dec($fn['tempo'] !== null ? (float)$fn['tempo'] : null)], ';');
  fwrite($o, "\n");
  fputcsv($o, ['Idade dos pendentes', 'Chamados'], ';');
  foreach ($faixas as $nome => $n) fputcsv($o, [$nome, $n], ';');
  exit;
}

$title = 'Relatório mensal'; $bodyClass = 'wide';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/relatorio.css">
<div class="rel">
<h1>Relatório mensal de chamados externos · <?= h($mesTxt) ?></h1>

<form method="get" class="filters noprint">
  <select name="mes" data-autosubmit>
    <?php foreach ($meses as $mm): ?><option value="<?= h($mm) ?>" <?= $mm === $mes ? 'selected' : '' ?>><?= h(mes_br($mm)) ?></option><?php endforeach; ?>
  </select>
  <button type="button" class="btn" onclick="window.print()">Imprimir / salvar em PDF</button>
  <a class="btn ghost" href="chamados.php?mes=<?= h($mes) ?>&amp;csv=1">Exportar chamados do mês (CSV)</a>
  <a class="btn ghost" href="?mes=<?= h($mes) ?>&amp;csv=1">Exportar indicadores (CSV)</a>
</form>
<p class="rel-periodo">Período: <?= data_br($ini) ?> a <?= data_br($fim) ?> · comparação com <?= h(mes_br(substr($antIni, 0, 7))) ?></p>

<div class="cards">
  <div class="card"><span class="num"><?= $atual['abertos'] ?></span><span>Abertos no mês</span><small class="sub"><?= h(comp_int($atual['abertos'], $ant['abertos'])) ?></small></div>
  <div class="card ok"><span class="num"><?= $atual['fechados'] ?></span><span>Fechados no mês</span><small class="sub"><?= h(comp_int($atual['fechados'], $ant['fechados'])) ?></small></div>
  <div class="card"><span class="num"><?= $saldo > 0 ? '+' : '' ?><?= $saldo ?></span><span>Saldo do mês</span><small class="sub">fechados − abertos</small></div>
  <div class="card warn"><span class="num"><?= $atual['pendentes'] ?></span><span>Pendentes em <?= data_br($ref) ?></span><small class="sub"><?= h(comp_int($atual['pendentes'], $ant['pendentes'])) ?></small></div>
  <div class="card"><span class="num"><?= h(fmt_dec($atual['tempo_medio'])) ?></span><span>Tempo médio (dias)</span><small class="sub"><?= h(comp_dec($atual['tempo_medio'], $ant['tempo_medio'])) ?></small></div>
  <div class="card"><span class="num"><?= $taxa === null ? '—' : $taxa . '%' ?></span><span>Taxa de resolução</span><small class="sub"><?= $atual['abertos_resolvidos'] ?> de <?= $validos ?> abertos no mês</small></div>
</div>

<h2>Resumo para a reunião</h2>
<ul class="resumo"><?php foreach ($resumo as $r): ?><li><?= h($r) ?></li><?php endforeach; ?></ul>

<h2>Abertos × fechados · últimos 6 meses</h2>
<div class="trend">
<?php foreach ($tr as $ym => $v): ?>
  <div class="trend-col">
    <div class="trend-pair">
      <span class="tb tb-a" style="height:<?= round(90 * $v['a'] / $maxTr) ?>%"><i><?= $v['a'] ?></i></span>
      <span class="tb tb-f" style="height:<?= round(90 * $v['f'] / $maxTr) ?>%"><i><?= $v['f'] ?></i></span>
    </div>
    <span class="trend-lbl"><?= h(mes_br($ym)) ?></span>
  </div>
<?php endforeach; ?>
</div>
<p class="legend"><i class="sw sw-a"></i> Abertos no mês <i class="sw sw-ok"></i> Fechados no mês (resolvidos, qualquer que seja a data de abertura)</p>

<div class="two">
  <div>
    <h2>Por fornecedor</h2>
    <?php if (!$porForn): ?><p class="empty">Sem movimentação no período.</p><?php else: ?>
    <div class="table-wrap"><table class="tbl"><thead><tr><th>Fornecedor</th><th>Abertos</th><th>Fechados</th><th>Pendentes</th><th>Tempo médio (dias)</th></tr></thead><tbody>
    <?php foreach ($porForn as $fn): ?>
      <tr><td class="left"><b><?= h($fn['nome']) ?></b></td><td><?= (int)$fn['abertos'] ?></td><td><?= (int)$fn['fechados'] ?></td><td><?= (int)$fn['pendentes'] ?></td><td><?= h(fmt_dec($fn['tempo'] !== null ? (float)$fn['tempo'] : null)) ?></td></tr>
    <?php endforeach; ?></tbody></table></div>
    <?php endif; ?>
  </div>
  <div>
    <h2>Idade dos chamados pendentes</h2>
    <div class="table-wrap"><table class="tbl"><thead><tr><th>Faixa</th><th>Chamados</th></tr></thead><tbody>
    <?php foreach ($faixas as $nome => $n): ?>
      <tr><td class="left"><?= h($nome) ?></td><td><span class="pill <?= ($n > 0 && $nome !== '0 a 15 dias' && $nome !== '16 a 30 dias') ? 'late' : '' ?>"><?= $n ?></span></td></tr>
    <?php endforeach; ?></tbody></table></div>
    <p class="hint">Contado até <?= data_br($ref) ?>, em dias corridos desde a abertura.</p>
  </div>
</div>

<h2>Pendentes mais antigos</h2>
<?php if (!$pend): ?><p class="empty">Nenhum chamado pendente.</p><?php else: ?>
<div class="table-wrap"><table class="tbl"><thead><tr><th>Fornecedor</th><th>Protocolo</th><th>Solicitação</th><th>Aberto em</th><th>Dias</th></tr></thead><tbody>
<?php foreach (array_slice($pend, 0, 10) as $p): ?>
  <tr><td><b><?= h($p['fornecedor']) ?></b></td><td><?= h($p['protocolo'] ?: '—') ?></td><td class="left"><?= h(mb_strimwidth($p['solicitacao'], 0, 110, '…')) ?></td><td><?= data_br($p['data_abertura']) ?></td><td><span class="pill <?= $p['dias'] > 30 ? 'late' : '' ?>"><?= (int)$p['dias'] ?></span></td></tr>
<?php endforeach; ?></tbody></table></div>
<?php if (count($pend) > 10): ?><p class="hint">Mostrando 10 de <?= count($pend) ?> pendentes. A lista completa está em Chamados &gt; Pendentes.</p><?php endif; ?>
<?php endif; ?>

<h2>Chamados abertos em <?= h($mesTxt) ?> (<?= count($listaAbertos) ?>)</h2>
<?php if (!$listaAbertos): ?><p class="empty">Nenhum chamado aberto no mês.</p><?php else: ?>
<div class="table-wrap"><table class="tbl"><thead><tr><th>Fornecedor</th><th>Protocolo</th><th>Solicitação</th><th>Aberto em</th><th>Status</th></tr></thead><tbody>
<?php foreach ($listaAbertos as $c): ?>
  <tr><td><b><?= h($c['fornecedor']) ?></b></td><td><?= h($c['protocolo'] ?: '—') ?></td><td class="left"><?= h(mb_strimwidth($c['solicitacao'], 0, 140, '…')) ?></td><td><?= data_br($c['data_abertura']) ?></td><td><span class="status s-<?= h($c['status']) ?>"><?= h(STATUS[$c['status']]) ?></span></td></tr>
<?php endforeach; ?></tbody></table></div>
<?php endif; ?>

<h2>Chamados fechados em <?= h($mesTxt) ?> (<?= count($listaFechados) ?>)</h2>
<?php if (!$listaFechados): ?><p class="empty">Nenhum chamado fechado no mês.</p><?php else: ?>
<div class="table-wrap"><table class="tbl"><thead><tr><th>Fornecedor</th><th>Protocolo</th><th>Solicitação</th><th>Aberto em</th><th>Resolvido em</th><th>Dias</th><th>Resolução</th></tr></thead><tbody>
<?php foreach ($listaFechados as $c): ?>
  <tr><td><b><?= h($c['fornecedor']) ?></b></td><td><?= h($c['protocolo'] ?: '—') ?></td><td class="left"><?= h(mb_strimwidth($c['solicitacao'], 0, 140, '…')) ?></td><td><?= data_br($c['data_abertura']) ?></td><td><?= data_br($c['data_resolucao']) ?></td><td><?= (int)$c['dias'] ?></td><td class="left"><?= h(mb_strimwidth((string)($c['resolucao'] ?? ''), 0, 180, '…') ?: '—') ?></td></tr>
<?php endforeach; ?></tbody></table></div>
<?php endif; ?>

<p class="gerado">Relatório gerado em <?= date('d/m/Y H:i') ?> por <?= h($_SESSION['user']['nome']) ?>.</p>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
