<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/estoque.php';
require_login();
$pdo = db();

// Ativar/desativar equipamento (só super administrador)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  if (!is_admin()) { http_response_code(403); exit('Acesso restrito ao super administrador.'); }
  $id = (int)($_POST['id'] ?? 0);
  $acao = $_POST['acao'] ?? '';
  $q0 = $pdo->prepare('SELECT id, nome, quantidade, ativo FROM estoque_equipamentos WHERE id=?'); $q0->execute([$id]);
  $eq0 = $q0->fetch();
  if ($eq0 && in_array($acao, ['excluir', 'restaurar', 'alternar'], true)) {
    $qtd0 = (int)$eq0['quantidade']; $at = (int)$eq0['ativo'];   // ativo: 1 = ativo, 0 = desativado, 2 = excluído
    if ($acao === 'excluir' && $at !== 2) {
      // "Excluir" tira o equipamento da lista, mas NÃO apaga a linha: o ID continua reservado e o histórico fica disponível
      $pdo->beginTransaction();
      $pdo->prepare('UPDATE estoque_equipamentos SET ativo = 2 WHERE id=?')->execute([$id]);
      registrar_mov($pdo, $id, 'edicao', 0, $qtd0, $qtd0, 'Equipamento excluído da lista (o ID é mantido)');
      $pdo->commit();
      log_acao('estoque: equipamento excluído', $eq0['nome'] . ' · id ' . $id);
      flash('Equipamento "' . $eq0['nome'] . '" excluído. O ID ' . $id . ' foi mantido e o histórico continua disponível (filtro "Excluídos").');
    } elseif ($acao === 'restaurar' && $at === 2) {
      $pdo->beginTransaction();
      $pdo->prepare('UPDATE estoque_equipamentos SET ativo = 1 WHERE id=?')->execute([$id]);
      registrar_mov($pdo, $id, 'edicao', 0, $qtd0, $qtd0, 'Equipamento restaurado');
      $pdo->commit();
      log_acao('estoque: equipamento restaurado', $eq0['nome'] . ' · id ' . $id);
      flash('Equipamento "' . $eq0['nome'] . '" restaurado com o mesmo ID ' . $id . '.');
    } elseif ($acao === 'alternar' && $at !== 2) {
      $pdo->prepare('UPDATE estoque_equipamentos SET ativo = 1 - ativo WHERE id=?')->execute([$id]);
      log_acao('estoque: equipamento ativado/desativado', "id $id");
      flash('Situação do equipamento atualizada.');
    }
  }
  redirect('estoque.php' . (is_string($_POST['voltar'] ?? null) && $_POST['voltar'] !== '' ? '?' . $_POST['voltar'] : ''));
}

// Filtros
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$sit = is_string($_GET['sit'] ?? null) && in_array($_GET['sit'], ['ativos', 'zerados', 'baixo', 'inativos', 'excluidos', 'todos'], true) ? $_GET['sit'] : 'ativos';
$where = []; $par = [];
if ($q !== '') {
  if (ctype_digit($q)) { $where[] = '(nome LIKE ? OR codigo_fornecedor LIKE ? OR id = ?)'; array_push($par, "%$q%", "%$q%", (int)$q); }
  else { $where[] = '(nome LIKE ? OR codigo_fornecedor LIKE ?)'; array_push($par, "%$q%", "%$q%"); }
}
$cond = [
  'ativos'   => 'ativo = 1',
  'zerados'  => 'ativo = 1 AND quantidade = 0',
  'baixo'    => 'ativo = 1 AND quantidade > 0 AND estoque_minimo > 0 AND quantidade <= estoque_minimo',
  'inativos' => 'ativo = 0',
  'excluidos' => 'ativo = 2',
];
if (isset($cond[$sit])) $where[] = '(' . $cond[$sit] . ')';
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$ordens = ['id' => 'id', 'nome' => 'nome', 'codigo' => 'codigo_fornecedor', 'quantidade' => 'quantidade', 'preco' => 'preco'];
$sOpt = is_string($_GET['sort'] ?? null) ? $_GET['sort'] : '';
$sort = isset($ordens[$sOpt]) ? $sOpt : 'nome';
$dir = ($_GET['dir'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';
$ordem = "{$ordens[$sort]} $dir, id";

// Exportar para Excel (CSV): "completo" = tudo; "filtro" = o que está filtrado na tela
if (isset($_GET['csv'])) {
  $completo = $_GET['csv'] === 'completo';
  $st = $pdo->prepare('SELECT * FROM estoque_equipamentos ' . ($completo ? '' : $w) . ' ORDER BY ' . ($completo ? 'id' : $ordem));
  $st->execute($completo ? [] : $par);
  log_acao('estoque: exportou ' . ($completo ? 'completo' : 'com filtro') . ' (CSV)');
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="estoque_ti_' . ($completo ? 'completo_' : 'filtro_') . date('Y-m-d') . '.csv"');
  echo "\xEF\xBB\xBF";
  $o = fopen('php://output', 'w');
  fputcsv($o, ['ID', 'Nome', 'Código do fornecedor', 'Quantidade', 'Estoque mínimo', 'Preço (R$)', 'Valor em estoque (R$)', 'Situação'], ';');
  foreach ($st->fetchAll() as $e) {
    fputcsv($o, [(int)$e['id'], csv_seguro($e['nome']), csv_seguro($e['codigo_fornecedor'] ?? ''), (int)$e['quantidade'], (int)$e['estoque_minimo'],
      number_format((float)$e['preco'], 2, ',', ''), number_format($e['quantidade'] * $e['preco'], 2, ',', ''), [1 => 'Ativo', 0 => 'Inativo', 2 => 'Excluído'][(int)$e['ativo']] ?? 'Ativo'], ';');
  }
  exit;
}

// Paginação
$porPagina = 15;
$cnt = $pdo->prepare("SELECT COUNT(*) FROM estoque_equipamentos $w"); $cnt->execute($par);
$total = (int)$cnt->fetchColumn();
$paginas = max(1, (int)ceil($total / $porPagina));
$pg = min(max(1, (int)($_GET['pg'] ?? 1)), $paginas);
$st = $pdo->prepare("SELECT * FROM estoque_equipamentos $w ORDER BY $ordem LIMIT $porPagina OFFSET " . (($pg - 1) * $porPagina));
$st->execute($par);
$lista = $st->fetchAll();

// Resumo (equipamentos ativos)
$res = $pdo->query("SELECT COUNT(*) itens,
    COALESCE(SUM(quantidade = 0),0) zerados,
    COALESCE(SUM(quantidade > 0 AND estoque_minimo > 0 AND quantidade <= estoque_minimo),0) baixo,
    COALESCE(SUM(quantidade * preco),0) valor
  FROM estoque_equipamentos WHERE ativo = 1")->fetch();

$qs = $_GET; unset($qs['csv']);
$voltar = http_build_query($qs);
function ordem_link(string $k, string $label, string $sort, string $dir): string {
  $p = $_GET; unset($p['csv'], $p['pg']); $p['sort'] = $k; $p['dir'] = ($sort === $k && $dir === 'ASC') ? 'desc' : 'asc';
  $seta = $sort === $k ? ($dir === 'ASC' ? ' ▲' : ' ▼') : '';
  return '<a href="?' . h(http_build_query($p)) . '">' . h($label) . $seta . '</a>';
}

$title = 'Estoque da TI'; $bodyClass = 'wide';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/paginacao.css">
<link rel="stylesheet" href="assets/css/estoque.css">
<h1>Estoque da TI</h1>

<div class="cards">
  <a class="card" href="estoque.php"><span class="num"><?= (int)$res['itens'] ?></span><span>Equipamentos ativos</span></a>
  <a class="card warn" href="estoque.php?sit=baixo"><span class="num"><?= (int)$res['baixo'] ?></span><span>Abaixo do mínimo</span></a>
  <a class="card" href="estoque.php?sit=zerados"><span class="num"><?= (int)$res['zerados'] ?></span><span>Zerados</span></a>
  <div class="card ok"><span class="num" style="font-size:1.6rem">R$ <?= h(fmt_preco((float)$res['valor'])) ?></span><span>Valor em estoque</span></div>
</div>

<form method="get" class="filters" style="margin-top:18px">
  <input type="search" name="q" value="<?= h($q) ?>" placeholder="Filtrar por nome, código do fornecedor ou ID" data-debounce>
  <select name="sit" data-autosubmit>
    <option value="ativos" <?= $sit === 'ativos' ? 'selected' : '' ?>>Ativos</option>
    <option value="zerados" <?= $sit === 'zerados' ? 'selected' : '' ?>>Zerados</option>
    <option value="baixo" <?= $sit === 'baixo' ? 'selected' : '' ?>>Abaixo do mínimo</option>
    <option value="inativos" <?= $sit === 'inativos' ? 'selected' : '' ?>>Desativados</option>
    <option value="excluidos" <?= $sit === 'excluidos' ? 'selected' : '' ?>>Excluídos</option>
    <option value="todos" <?= $sit === 'todos' ? 'selected' : '' ?>>Todos</option>
  </select>
  <a class="btn ghost" href="estoque.php">Limpar</a>
</form>

<div class="grupo-botoes">
  <?php if (is_admin()): ?><a class="btn" href="estoque_form.php">Cadastrar equipamento</a><?php endif; ?>
  <a class="btn ghost" href="estoque_historico.php">Visualizar mudanças</a>
  <a class="btn ghost" href="estoque_etiquetas.php">Etiquetas QR</a>
  <?php if (is_admin()): ?><a class="btn ghost" href="estoque_importar.php">Importar planilha</a><?php endif; ?>
  <?php if (is_admin()): ?><a class="btn ghost" href="estoque_setores.php">Setores</a><a class="btn ghost" href="estoque_renumerar.php">Renumerar IDs (A–Z)</a><?php endif; ?>
  <a class="btn ghost" href="?csv=completo">Excel completo</a>
  <a class="btn ghost" href="?<?= h(http_build_query($qs + ['csv' => 'filtro'])) ?>">Excel com filtro</a>
</div>

<p class="count"><?= $total ? 'Mostrando ' . (($pg - 1) * $porPagina + 1) . '–' . (($pg - 1) * $porPagina + count($lista)) . ' de ' . $total . ' equipamento(s)' : '0 equipamento(s) encontrado(s)' ?></p>

<?php if (!$lista): ?>
  <p class="empty">Nenhum equipamento com esses filtros.</p>
<?php else: ?>
<div class="table-wrap">
<table class="tbl">
  <thead><tr>
    <th><?= ordem_link('id', 'ID', $sort, $dir) ?></th>
    <th><?= ordem_link('nome', 'Nome', $sort, $dir) ?></th>
    <th><?= ordem_link('codigo', 'Cód. fornecedor', $sort, $dir) ?></th>
    <th><?= ordem_link('quantidade', 'Quantidade', $sort, $dir) ?></th>
    <th>Mínimo</th>
    <th><?= ordem_link('preco', 'Preço', $sort, $dir) ?></th>
    <th>Ações</th>
  </tr></thead>
  <tbody>
  <?php foreach ($lista as $e):
    $qtd = (int)$e['quantidade']; $min = (int)$e['estoque_minimo'];
    $cls = $qtd === 0 ? 'q-zero' : ($min > 0 && $qtd <= $min ? 'q-baixo' : ''); ?>
    <tr class="<?= (int)$e['ativo'] === 1 ? '' : 'inativo' ?>">
      <td><?= (int)$e['id'] ?></td>
      <td class="left"><b><?= h($e['nome']) ?></b><?= (int)$e['ativo'] === 0 ? ' <small>(desativado)</small>' : ((int)$e['ativo'] === 2 ? ' <small>(excluído)</small>' : '') ?></td>
      <td><?= h((string)($e['codigo_fornecedor'] ?? '')) ?: '—' ?></td>
      <td class="<?= $cls ?>"><?= $qtd ?></td>
      <td><?= $min ?: '—' ?></td>
      <td>R$ <?= h(fmt_preco((float)$e['preco'])) ?></td>
      <td class="acoes">
        <?php if ((int)$e['ativo'] === 1): ?>
          <a class="btn-mini ok" href="estoque_mov.php?id=<?= (int)$e['id'] ?>&amp;tipo=entrada">Entrada</a>
          <a class="btn-mini" href="estoque_mov.php?id=<?= (int)$e['id'] ?>&amp;tipo=saida">Saída</a>
        <?php endif; ?>
        <a class="btn-mini" href="estoque_historico.php?eq=<?= (int)$e['id'] ?>">Histórico</a>
        <?php if ((int)$e['ativo'] === 1): ?><a class="btn-mini" href="estoque_etiquetas.php?ids=<?= (int)$e['id'] ?>" title="Imprimir a etiqueta com QR Code">QR</a><?php endif; ?>
        <?php if (is_admin()): $at = (int)$e['ativo']; ?>
          <?php if ($at !== 2): ?><a class="btn-mini" href="estoque_form.php?id=<?= (int)$e['id'] ?>">Editar</a><?php endif; ?>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$e['id'] ?>"><input type="hidden" name="voltar" value="<?= h($voltar) ?>">
            <?php if ($at === 2): ?>
              <button class="btn-mini ok" name="acao" value="restaurar">Restaurar</button>
            <?php else: ?>
              <?php if ($at === 0): ?><button class="btn-mini" name="acao" value="alternar">Ativar</button><?php endif; ?>
              <button class="btn-mini danger" name="acao" value="excluir" data-confirm="<?= h('Excluir "' . $e['nome'] . '" da lista? O ID ' . (int)$e['id'] . ' é mantido e o histórico continua disponível. Saldo atual: ' . $qtd . '.') ?>">Excluir</button>
            <?php endif; ?>
          </form>
        <?php endif; ?>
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
