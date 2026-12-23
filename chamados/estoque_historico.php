<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/estoque.php';
require_login();
$pdo = db();

$eq = (int)($_GET['eq'] ?? 0);
$tipo = is_string($_GET['tipo'] ?? null) && isset(MOV_TIPOS[$_GET['tipo']]) ? $_GET['tipo'] : '';
$setorF = is_string($_GET['setor'] ?? null) ? trim($_GET['setor']) : '';
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$de = is_string($_GET['de'] ?? null) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['de']) ? $_GET['de'] : '';
$ate = is_string($_GET['ate'] ?? null) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['ate']) ? $_GET['ate'] : '';

$where = []; $par = [];
if ($eq) { $where[] = 'm.equipamento_id = ?'; $par[] = $eq; }
if ($tipo) { $where[] = 'm.tipo = ?'; $par[] = $tipo; }
if ($setorF !== '') { $where[] = 'm.setor = ?'; $par[] = $setorF; }
if ($de) { $where[] = 'DATE(m.criado_em) >= ?'; $par[] = $de; }
if ($ate) { $where[] = 'DATE(m.criado_em) <= ?'; $par[] = $ate; }
if ($q !== '') { $where[] = '(e.nome LIKE ? OR m.motivo LIKE ? OR m.usuario LIKE ? OR m.setor LIKE ?)'; array_push($par, "%$q%", "%$q%", "%$q%", "%$q%"); }
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$from = "FROM estoque_movimentacoes m JOIN estoque_equipamentos e ON e.id = m.equipamento_id $w";

if (isset($_GET['csv'])) {
  $st = $pdo->prepare("SELECT m.*, e.nome, e.ativo $from ORDER BY m.id DESC"); $st->execute($par);
  log_acao('estoque: exportou histórico (CSV)');
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="estoque_historico_' . date('Y-m-d') . '.csv"');
  echo "\xEF\xBB\xBF";
  $o = fopen('php://output', 'w');
  fputcsv($o, ['Data e hora', 'Equipamento', 'Tipo', 'Variação', 'Saldo anterior', 'Saldo novo', 'Setor', 'Motivo', 'Usuário'], ';');
  foreach ($st->fetchAll() as $m) {
    fputcsv($o, [date('d/m/Y H:i', strtotime($m['criado_em'])), csv_seguro($m['nome']), MOV_TIPOS[$m['tipo']] ?? $m['tipo'], $m['tipo'] === 'edicao' ? '' : (int)$m['quantidade'],
      (int)$m['saldo_anterior'], (int)$m['saldo_novo'], csv_seguro($m['setor'] ?? ''), csv_seguro($m['motivo']), csv_seguro($m['usuario'])], ';');
  }
  exit;
}

$porPagina = 25;
$cnt = $pdo->prepare("SELECT COUNT(*) $from"); $cnt->execute($par);
$total = (int)$cnt->fetchColumn();
$paginas = max(1, (int)ceil($total / $porPagina));
$pg = min(max(1, (int)($_GET['pg'] ?? 1)), $paginas);
$st = $pdo->prepare("SELECT m.*, e.nome, e.ativo $from ORDER BY m.id DESC LIMIT $porPagina OFFSET " . (($pg - 1) * $porPagina));
$st->execute($par);
$lista = $st->fetchAll();
$equipamentos = $pdo->query('SELECT id, nome FROM estoque_equipamentos ORDER BY nome')->fetchAll();
$setoresTodos = $pdo->query('SELECT nome FROM setores ORDER BY nome')->fetchAll(PDO::FETCH_COLUMN);
$qs = $_GET; unset($qs['csv']);

$title = 'Histórico do estoque'; $bodyClass = 'wide';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/paginacao.css">
<link rel="stylesheet" href="assets/css/estoque.css">
<h1>Histórico de movimentações do estoque</h1>
<form method="get" class="filters">
  <input type="search" name="q" value="<?= h($q) ?>" placeholder="Equipamento, motivo ou usuário" data-debounce>
  <select name="eq" data-autosubmit>
    <option value="">Todos os equipamentos</option>
    <?php foreach ($equipamentos as $x): ?><option value="<?= (int)$x['id'] ?>" <?= $eq === (int)$x['id'] ? 'selected' : '' ?>><?= h($x['nome']) ?></option><?php endforeach; ?>
  </select>
  <select name="tipo" data-autosubmit>
    <option value="">Todos os tipos</option>
    <?php foreach (MOV_TIPOS as $k => $v): ?><option value="<?= $k ?>" <?= $tipo === $k ? 'selected' : '' ?>><?= h($v) ?></option><?php endforeach; ?>
  </select>
  <select name="setor" data-autosubmit>
    <option value="">Todos os setores</option>
    <?php foreach ($setoresTodos as $sn): ?><option value="<?= h($sn) ?>" <?= $setorF === $sn ? 'selected' : '' ?>><?= h($sn) ?></option><?php endforeach; ?>
  </select>
  <label class="periodo">De <input type="date" name="de" value="<?= h($de) ?>" data-autosubmit></label>
  <label class="periodo">até <input type="date" name="ate" value="<?= h($ate) ?>" data-autosubmit></label>
  <a class="btn ghost" href="estoque_historico.php">Limpar</a>
  <a class="btn ghost" href="?<?= h(http_build_query($qs + ['csv' => 1])) ?>">Exportar (Excel)</a>
  <a class="btn ghost" href="estoque.php">Voltar ao estoque</a>
</form>
<p class="count"><?= $total ? 'Mostrando ' . (($pg - 1) * $porPagina + 1) . '–' . (($pg - 1) * $porPagina + count($lista)) . ' de ' . $total . ' registro(s)' : '0 registro(s) encontrado(s)' ?></p>
<?php if (!$lista): ?>
  <p class="empty">Nenhuma movimentação com esses filtros.</p>
<?php else: ?>
<div class="table-wrap"><table class="tbl">
  <thead><tr><th>Data e hora</th><th>Equipamento</th><th>Tipo</th><th>Variação</th><th>Saldo</th><th>Setor</th><th>Motivo</th><th>Usuário</th></tr></thead>
  <tbody>
  <?php foreach ($lista as $m): ?>
    <tr>
      <td><?= h(date('d/m/Y H:i', strtotime($m['criado_em']))) ?></td>
      <td class="left"><a href="estoque_historico.php?eq=<?= (int)$m['equipamento_id'] ?>"><?= h($m['nome']) ?></a><?= (int)($m['ativo'] ?? 1) === 2 ? ' <small>(excluído)</small>' : '' ?></td>
      <td><?= h(MOV_TIPOS[$m['tipo']] ?? $m['tipo']) ?></td>
      <td class="<?= $m['quantidade'] > 0 ? 'mov-pos' : ($m['quantidade'] < 0 ? 'mov-neg' : '') ?>"><?= $m['tipo'] === 'edicao' ? '—' : ($m['quantidade'] > 0 ? '+' : '') . (int)$m['quantidade'] ?></td>
      <td><?= (int)$m['saldo_anterior'] ?> → <?= (int)$m['saldo_novo'] ?></td>
      <td><?= h((string)($m['setor'] ?? '')) ?: '—' ?></td>
      <td class="left"><?= h($m['motivo'] ?: '—') ?></td>
      <td><?= h($m['usuario']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php if ($paginas > 1):
  $base = $qs; unset($base['pg']);
  $link = fn(int $n) => '?' . h(http_build_query($base + ['pg' => $n]));
  $nums = array_unique(array_filter([1, $pg - 2, $pg - 1, $pg, $pg + 1, $pg + 2, $paginas], fn($n) => $n >= 1 && $n <= $paginas));
  sort($nums);
?>
<nav class="pager" aria-label="Paginação">
  <?php if ($pg > 1): ?><a href="<?= $link($pg - 1) ?>">« Anterior</a><?php endif; ?>
  <?php $ult = 0; foreach ($nums as $n): ?>
    <?php if ($ult && $n > $ult + 1): ?><span class="gap">…</span><?php endif; ?>
    <a href="<?= $link($n) ?>" class="<?= $n === $pg ? 'on' : '' ?>"<?= $n === $pg ? ' aria-current="page"' : '' ?>><?= $n ?></a>
    <?php $ult = $n; endforeach; ?>
  <?php if ($pg < $paginas): ?><a href="<?= $link($pg + 1) ?>">Próxima »</a><?php endif; ?>
</nav>
<?php endif; ?>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
