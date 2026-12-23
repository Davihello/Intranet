<?php
require __DIR__ . '/inc/bootstrap.php';
require_login();
$pdo = db();

// Ações (resolver, reabrir, excluir)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $id = (int)($_POST['id'] ?? 0);
  $acao = $_POST['acao'] ?? '';
  if ($acao === 'resolver') {
    $pdo->prepare("UPDATE chamados SET status='resolvido', data_resolucao=CURDATE() WHERE id=?")->execute([$id]);
    flash('Chamado marcado como resolvido.');
    log_acao('chamado resolvido', "id $id");
  } elseif ($acao === 'andamento') {
    $pdo->prepare("UPDATE chamados SET status='andamento', data_resolucao=NULL WHERE id=?")->execute([$id]);
    flash('Chamado marcado como em andamento.');
    log_acao('chamado em andamento', "id $id");
  } elseif ($acao === 'reabrir') {
    $pdo->prepare("UPDATE chamados SET status='aberto', data_resolucao=NULL WHERE id=?")->execute([$id]);
    flash('Chamado reaberto.');
    log_acao('chamado reaberto', "id $id");
  } elseif ($acao === 'excluir') {
    $q0 = $pdo->prepare('SELECT f.nome, c.protocolo FROM chamados c JOIN fornecedores f ON f.id = c.fornecedor_id WHERE c.id=?'); $q0->execute([$id]); $i0 = $q0->fetch();
    $pdo->prepare('DELETE FROM chamados WHERE id=?')->execute([$id]);
    flash('Chamado excluído.');
    log_acao('chamado excluído', "id $id" . ($i0 ? ' · ' . $i0['nome'] . ' · protocolo ' . ($i0['protocolo'] ?: '-') : ''));
  }
  redirect('chamados.php' . (!empty($_POST['voltar']) ? '?' . $_POST['voltar'] : ''));
}

// Filtros
$q = trim($_GET['q'] ?? '');
$fornecedor = (int)($_GET['fornecedor'] ?? 0);
$status = $_GET['status'] ?? '';
$mes = preg_match('/^\d{4}-\d{2}$/', $_GET['mes'] ?? '') ? $_GET['mes'] : '';
$de = is_string($_GET['de'] ?? null) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['de']) ? $_GET['de'] : '';
$ate = is_string($_GET['ate'] ?? null) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['ate']) ? $_GET['ate'] : '';

$where = []; $par = [];
if ($q !== '') { $where[] = '(c.solicitacao LIKE ? OR c.protocolo LIKE ? OR c.observacao LIKE ? OR c.resolucao LIKE ?)'; array_push($par, "%$q%", "%$q%", "%$q%", "%$q%"); }
if ($fornecedor) { $where[] = 'c.fornecedor_id = ?'; $par[] = $fornecedor; }
if ($status === 'pendentes') $where[] = "c.status IN ('aberto','andamento')";
elseif (isset(STATUS[$status])) { $where[] = 'c.status = ?'; $par[] = $status; }
if ($mes) { $where[] = "DATE_FORMAT(c.data_abertura,'%Y-%m') = ?"; $par[] = $mes; }
if ($de) { $where[] = 'c.data_abertura >= ?'; $par[] = $de; }
if ($ate) { $where[] = 'c.data_abertura <= ?'; $par[] = $ate; }
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$ordens = ['fornecedor' => 'f.nome', 'data' => 'c.data_abertura', 'status' => 'c.status', 'dias' => 'dias'];
$sort = isset($ordens[$_GET['sort'] ?? '']) ? $_GET['sort'] : 'data';
$dir = ($_GET['dir'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';

$sql = "SELECT c.*, f.nome fornecedor, f.site fornecedor_site, DATEDIFF(COALESCE(c.data_resolucao, CURDATE()), c.data_abertura) dias
  FROM chamados c JOIN fornecedores f ON f.id = c.fornecedor_id $w ORDER BY {$ordens[$sort]} $dir, c.id DESC";
// Paginação (o CSV exporta todos os chamados do filtro, sem paginar)
$porPagina = 15;
$cnt = $pdo->prepare("SELECT COUNT(*) FROM chamados c $w"); $cnt->execute($par);
$total = (int)$cnt->fetchColumn();
$paginas = max(1, (int)ceil($total / $porPagina));
$pg = min(max(1, (int)($_GET['pg'] ?? 1)), $paginas);
$st = $pdo->prepare(isset($_GET['csv']) ? $sql : $sql . ' LIMIT ' . $porPagina . ' OFFSET ' . (($pg - 1) * $porPagina));
$st->execute($par);
$lista = $st->fetchAll();

// Exportar CSV com os mesmos filtros
if (isset($_GET['csv'])) {
  log_acao('exportou chamados (CSV)');
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="chamados_' . date('Y-m-d') . '.csv"');
  echo "\xEF\xBB\xBF";
  $o = fopen('php://output', 'w');
  fputcsv($o, ['Fornecedor', 'Protocolo', 'Solicitação', 'Status', 'Aberto em', 'Resolvido em', 'Dias', 'Observação', 'Resolução'], ';');
  foreach ($lista as $r) fputcsv($o, [csv_seguro($r['fornecedor']), csv_seguro($r['protocolo']), csv_seguro($r['solicitacao']), STATUS[$r['status']], data_br($r['data_abertura']), data_br($r['data_resolucao']), $r['dias'], csv_seguro($r['observacao']), csv_seguro($r['resolucao'] ?? '')], ';');
  exit;
}

$fornecedores = $pdo->query('SELECT id, nome FROM fornecedores ORDER BY nome')->fetchAll();
$meses = $pdo->query("SELECT DISTINCT DATE_FORMAT(data_abertura,'%Y-%m') m FROM chamados ORDER BY m DESC")->fetchAll(PDO::FETCH_COLUMN);
$qs = $_GET; unset($qs['csv']);
$voltar = http_build_query($qs);
function sort_link(string $k, string $label, string $sort, string $dir): string {
  $p = $_GET; unset($p['csv'], $p['pg']); $p['sort'] = $k; $p['dir'] = ($sort === $k && $dir === 'DESC') ? 'asc' : 'desc';
  $seta = $sort === $k ? ($dir === 'DESC' ? ' ▼' : ' ▲') : '';
  return '<a href="?' . h(http_build_query($p)) . '">' . h($label) . $seta . '</a>';
}

$title = 'Chamados'; $bodyClass = 'wide';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/paginacao.css">
<h1>Lista de chamados externos</h1>

<form method="get" class="filters" id="filtros">
  <input type="search" name="q" value="<?= h($q) ?>" placeholder="Filtrar por texto ou protocolo" data-debounce>
  <select name="fornecedor" data-autosubmit>
    <option value="">Todos os fornecedores</option>
    <?php foreach ($fornecedores as $f): ?><option value="<?= (int)$f['id'] ?>" <?= $fornecedor === (int)$f['id'] ? 'selected' : '' ?>><?= h($f['nome']) ?></option><?php endforeach; ?>
  </select>
  <select name="status" data-autosubmit>
    <option value="">Todos os status</option>
    <option value="pendentes" <?= $status === 'pendentes' ? 'selected' : '' ?>>Pendentes (abertos + andamento)</option>
    <?php foreach (STATUS as $k => $v): ?><option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?>
  </select>
  <select name="mes" data-autosubmit>
    <option value="">Todos os meses</option>
    <?php foreach ($meses as $m): ?><option value="<?= h($m) ?>" <?= $mes === $m ? 'selected' : '' ?>><?= h(mes_br($m)) ?></option><?php endforeach; ?>
  </select>
  <label class="periodo">Aberto de <input type="date" name="de" value="<?= h($de) ?>" data-autosubmit></label>
  <label class="periodo">até <input type="date" name="ate" value="<?= h($ate) ?>" data-autosubmit></label>
  <a class="btn ghost" href="chamados.php">Limpar</a>
  <a class="btn ghost" href="?<?= h(http_build_query($qs + ['csv' => 1])) ?>">Exportar CSV</a>
  <a class="btn" href="chamado_form.php">Novo chamado</a>
</form>

<p class="count"><?= $total ? 'Mostrando ' . (($pg - 1) * $porPagina + 1) . '–' . (($pg - 1) * $porPagina + count($lista)) . ' de ' . $total . ' chamado(s)' : '0 chamado(s) encontrado(s)' ?></p>

<?php if (!$lista): ?>
  <p class="empty">Nenhum chamado com esses filtros.</p>
<?php else: ?>
<div class="table-wrap">
<table class="tbl list">
  <thead><tr>
    <th><?= sort_link('fornecedor', 'Fornecedor', $sort, $dir) ?></th>
    <th>Protocolo</th>
    <th>Solicitação</th>
    <th><?= sort_link('data', 'Aberto em', $sort, $dir) ?></th>
    <th><?= sort_link('dias', 'Dias', $sort, $dir) ?></th>
    <th><?= sort_link('status', 'Status', $sort, $dir) ?></th>
    <th>Resolvido em</th>
    <th>Ações</th>
  </tr></thead>
  <tbody>
  <?php foreach ($lista as $r): ?>
    <tr>
      <td><b><?php $site = (string)($r['fornecedor_site'] ?? ''); if ($site !== '' && preg_match('#^https?://#i', $site)): ?><a class="forn-link" href="<?= h($site) ?>" target="_blank" rel="noopener noreferrer" title="Abrir o site de chamados de <?= h($r['fornecedor']) ?>"><?= h($r['fornecedor']) ?></a><?php else: ?><?= h($r['fornecedor']) ?><?php endif; ?></b></td>
      <td><?= h($r['protocolo'] ?: '—') ?></td>
      <td class="left"><?= nl2br(h($r['solicitacao'])) ?><?php if ($r['observacao']): ?><small class="obs"><?= h($r['observacao']) ?></small><?php endif; ?>
        <?php if ($r['status'] === 'resolvido'): $rs = (string)($r['resolucao'] ?? ''); ?>
          <?php if ($rs !== ''): ?><span class="resol" title="<?= h($rs) ?>"><b>Resolução:</b> <?= nl2br(h(mb_strimwidth($rs, 0, 280, '…'))) ?></span>
          <?php else: ?><span class="resol vazio">Resolução não informada · <a href="chamado_form.php?id=<?= (int)$r['id'] ?>">informar</a></span><?php endif; ?>
        <?php endif; ?></td>
      <td><?= data_br($r['data_abertura']) ?></td>
      <?php $pendente = in_array($r['status'], ['aberto', 'andamento'], true); $cls = !$pendente ? '' : ($r['dias'] > 30 ? 'late' : ($r['dias'] >= 15 ? 'warn' : '')); ?>
      <td><span class="pill <?= $cls ?>" <?= $cls ? 'title="Pendente há ' . (int)$r['dias'] . ' dias"' : '' ?>><?= (int)$r['dias'] ?></span></td>
      <td><span class="status s-<?= h($r['status']) ?>"><?= h(STATUS[$r['status']]) ?></span></td>
      <td><?= data_br($r['data_resolucao']) ?></td>
      <td class="acoes">
        <a class="btn-mini" href="chamado_form.php?id=<?= (int)$r['id'] ?>">Editar</a>
        <form method="post" class="inline">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="voltar" value="<?= h($voltar) ?>">
          <?php if ($r['status'] === 'resolvido'): ?>
            <button class="btn-mini" name="acao" value="reabrir">Reabrir</button>
          <?php elseif ($r['status'] !== 'cancelado'): ?>
            <?php if ($r['status'] === 'aberto'): ?><button class="btn-mini" name="acao" value="andamento">Em andamento</button><?php endif; ?>
            <a class="btn-mini ok" href="chamado_form.php?id=<?= (int)$r['id'] ?>&amp;resolver=1" title="Informe como o problema foi resolvido">Resolver</a>
          <?php endif; ?>
          <button class="btn-mini danger" name="acao" value="excluir" data-confirm="Excluir este chamado? Essa ação não pode ser desfeita.">Excluir</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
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
