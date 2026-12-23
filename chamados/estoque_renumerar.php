<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/estoque.php';
require_admin();
$pdo = db();

// Novo número de cada equipamento: 1, 2, 3... seguindo a ordem alfabética do nome
$itens = $pdo->query('SELECT id, nome FROM estoque_equipamentos ORDER BY nome, id')->fetchAll();
$mapa = []; $n = 0; $mudam = 0;
foreach ($itens as $r) { $n++; $mapa[(int)$r['id']] = $n; if ((int)$r['id'] !== $n) $mudam++; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  if (empty($_POST['confirmo'])) { flash('Marque a confirmação para continuar.', 'erro'); redirect('estoque_renumerar.php'); }
  if (!$mudam) { flash('Os IDs já estão em ordem crescente e alfabética.'); redirect('estoque.php'); }

  $offset = max(array_keys($mapa)) + count($mapa) + 1000;   // desloca todos antes, para nenhum número se repetir no meio do processo
  try {
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    $pdo->beginTransaction();
    $pdo->exec("UPDATE estoque_equipamentos SET id = id + $offset");
    $pdo->exec("UPDATE estoque_movimentacoes SET equipamento_id = equipamento_id + $offset");
    $ue = $pdo->prepare('UPDATE estoque_equipamentos SET id = ? WHERE id = ?');
    $um = $pdo->prepare('UPDATE estoque_movimentacoes SET equipamento_id = ? WHERE equipamento_id = ?');
    foreach ($mapa as $velho => $novo) { $ue->execute([$novo, $velho + $offset]); $um->execute([$novo, $velho + $offset]); }
    $pdo->commit();
  } catch (Throwable $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    throw $ex;
  }
  $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
  try { $pdo->exec('ALTER TABLE estoque_equipamentos AUTO_INCREMENT = ' . (count($mapa) + 1)); } catch (Throwable $ex) { /* sem permissão: o próximo número só fica um pouco maior */ }

  // Guarda o "de-para" (número antigo → novo) para consulta
  $arq = __DIR__ . '/logs/renumeracao_ids_' . date('Y-m-d_His') . '.csv';
  $fh = @fopen($arq, 'w');
  if ($fh) {
    fwrite($fh, "\xEF\xBB\xBF"); fputcsv($fh, ['ID antigo', 'ID novo', 'Nome'], ';');
    foreach ($itens as $r) fputcsv($fh, [(int)$r['id'], $mapa[(int)$r['id']], csv_seguro($r['nome'])], ';');
    fclose($fh);
  }
  log_acao('estoque: IDs renumerados em ordem alfabética', count($mapa) . ' equipamentos; ' . $mudam . ' mudaram de número');
  flash('IDs renumerados em ordem alfabética: ' . $mudam . ' equipamento(s) mudaram de número. O histórico acompanhou a mudança.' . ($fh ? ' A tabela de-para foi guardada em logs/.' : ''));
  redirect('estoque.php');
}

$title = 'Renumerar IDs do estoque'; $bodyClass = 'wide';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/estoque.css">
<h1>Renumerar IDs do estoque (ordem alfabética)</h1>

<?php if (!$itens): ?>
  <p class="empty">Não há equipamentos cadastrados.</p>
<?php elseif (!$mudam): ?>
  <div class="est-info">Os IDs dos <b><?= count($itens) ?></b> equipamentos já estão em ordem crescente e alfabética. Nada a fazer.</div>
<?php else: ?>
  <div class="est-info">
    Os equipamentos serão numerados de <b>1 a <?= count($itens) ?></b> seguindo a <b>ordem alfabética do nome</b>.<br>
    <b><?= $mudam ?></b> equipamento(s) mudarão de ID. O histórico de movimentações acompanha o novo número.
  </div>
  <div class="flash erro" style="text-align:left">
    <b>Atenção:</b> etiquetas, planilhas ou anotações que usem o ID antigo deixam de valer. O "de-para" (ID antigo → ID novo) fica guardado em um arquivo na pasta <code>logs</code>.
    Faça um backup do banco antes (<code>ferramentas/backup_banco.bat</code>). Equipamentos cadastrados depois recebem o número seguinte, no fim da lista, e podem ser incluídos na ordem alfabética repetindo esta tela.
  </div>
  <h2>Prévia (primeiros equipamentos que mudam)</h2>
  <div class="table-wrap"><table class="tbl"><thead><tr><th>Nome</th><th>ID atual</th><th>ID novo</th></tr></thead><tbody>
  <?php $mostrados = 0; foreach ($itens as $r): if ((int)$r['id'] === $mapa[(int)$r['id']]) continue; if (++$mostrados > 25) break; ?>
    <tr><td class="left"><?= h($r['nome']) ?></td><td><?= (int)$r['id'] ?></td><td><b><?= $mapa[(int)$r['id']] ?></b></td></tr>
  <?php endforeach; ?></tbody></table></div>
  <?php if ($mudam > 25): ?><p class="hint">Mostrando 25 de <?= $mudam ?>.</p><?php endif; ?>
  <form method="post" class="form" style="margin-top:16px">
    <?= csrf_field() ?>
    <label style="flex-direction:row;align-items:center;gap:8px"><input type="checkbox" name="confirmo" value="1" style="width:auto"> Entendo que os IDs serão renumerados e já fiz o backup.</label>
    <div class="actions">
      <button class="btn" data-confirm="Renumerar os IDs de <?= $mudam ?> equipamento(s)? Essa ação altera os números dos equipamentos.">Renumerar em ordem alfabética</button>
      <a class="btn ghost" href="estoque.php">Cancelar</a>
    </div>
  </form>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
