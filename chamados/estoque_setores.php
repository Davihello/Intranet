<?php
// Cadastro dos setores que aparecem na lista suspensa das movimentações do estoque (só super administrador).
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/estoque.php';
require_admin();
$pdo = db();
$erro = '';
$edit = ['id' => 0, 'nome' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $acao = $_POST['acao'] ?? 'salvar';
  $id = (int)($_POST['id'] ?? 0);

  if ($acao === 'excluir') {
    $q = $pdo->prepare('SELECT nome FROM setores WHERE id=?'); $q->execute([$id]); $nome0 = (string)$q->fetchColumn();
    $u = $pdo->prepare('SELECT COUNT(*) FROM estoque_movimentacoes WHERE setor=?'); $u->execute([$nome0]);
    if ($nome0 === '') flash('Setor não encontrado.', 'erro');
    elseif ((int)$u->fetchColumn() > 0) flash('Este setor já aparece no histórico do estoque. Desative-o em vez de excluir.', 'erro');
    else { $pdo->prepare('DELETE FROM setores WHERE id=?')->execute([$id]); log_acao('estoque: setor excluído', $nome0); flash('Setor excluído.'); }
    redirect('estoque_setores.php');
  }
  if ($acao === 'alternar') {
    $pdo->prepare('UPDATE setores SET ativo = 1 - ativo WHERE id=?')->execute([$id]);
    log_acao('estoque: setor ativado/desativado', "id $id");
    redirect('estoque_setores.php');
  }

  $edit = ['id' => $id, 'nome' => is_string($_POST['nome'] ?? null) ? trim($_POST['nome']) : ''];
  if ($edit['nome'] === '') $erro = 'Informe o nome do setor.';
  elseif (mb_strlen($edit['nome']) > 80) $erro = 'O nome pode ter no máximo 80 caracteres.';
  else {
    try {
      if ($id) {
        $q = $pdo->prepare('SELECT nome FROM setores WHERE id=?'); $q->execute([$id]); $antigo = (string)$q->fetchColumn();
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE setores SET nome=? WHERE id=?')->execute([$edit['nome'], $id]);
        if ($antigo !== '' && $antigo !== $edit['nome']) $pdo->prepare('UPDATE estoque_movimentacoes SET setor=? WHERE setor=?')->execute([$edit['nome'], $antigo]);   // o histórico acompanha o novo nome
        $pdo->commit();
        log_acao('estoque: setor renomeado', $antigo . ' → ' . $edit['nome']);
        flash('Setor atualizado (o histórico passou a usar o novo nome).');
      } else {
        $pdo->prepare('INSERT INTO setores (nome) VALUES (?)')->execute([$edit['nome']]);
        log_acao('estoque: setor criado', $edit['nome']);
        flash('Setor cadastrado.');
      }
      redirect('estoque_setores.php');
    } catch (PDOException $ex) {
      if ($pdo->inTransaction()) $pdo->rollBack();
      if ($ex->getCode() === '23000') $erro = 'Já existe um setor com esse nome.'; else throw $ex;
    }
  }
} elseif (!empty($_GET['edit'])) {
  $st = $pdo->prepare('SELECT id, nome FROM setores WHERE id=?'); $st->execute([(int)$_GET['edit']]);
  $edit = $st->fetch() ?: $edit;
}

$lista = $pdo->query('SELECT s.*, (SELECT COUNT(*) FROM estoque_movimentacoes m WHERE m.setor = s.nome) usos FROM setores s ORDER BY s.ativo DESC, s.nome')->fetchAll();
$title = 'Setores do estoque'; $bodyClass = 'wide';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/estoque.css?v=<?= (int)@filemtime(__DIR__ . '/assets/css/estoque.css') ?>">
<h1>Setores do hospital</h1>
<?php if ($erro): ?><div class="flash erro"><?= h($erro) ?></div><?php endif; ?>
<form method="post" class="form inline-form">
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
  <label>Nome do setor <input name="nome" value="<?= h($edit['nome']) ?>" required maxlength="80" placeholder="Ex.: Centro de Imagem"></label>
  <div class="actions">
    <button class="btn"><?= $edit['id'] ? 'Salvar setor' : 'Cadastrar setor' ?></button>
    <?php if ($edit['id']): ?><a class="btn ghost" href="estoque_setores.php">Cancelar edição</a><?php endif; ?>
    <a class="btn ghost" href="estoque.php">Voltar ao estoque</a>
  </div>
</form>
<p class="hint">Esta lista aparece como lista suspensa (obrigatória) ao dar entrada ou baixa no estoque. Ao renomear um setor, o histórico passa a usar o novo nome. Setores que já aparecem no histórico não podem ser excluídos: desative-os.</p>

<div class="table-wrap"><table class="tbl">
  <thead><tr><th>Setor</th><th>Movimentações</th><th>Situação</th><th>Ações</th></tr></thead>
  <tbody>
  <?php foreach ($lista as $s): ?>
    <tr class="<?= $s['ativo'] ? '' : 'inativo' ?>">
      <td class="left"><b><?= h($s['nome']) ?></b></td>
      <td><a href="estoque_historico.php?setor=<?= h(urlencode($s['nome'])) ?>"><?= (int)$s['usos'] ?></a></td>
      <td><?= $s['ativo'] ? 'Ativo' : 'Desativado' ?></td>
      <td class="acoes">
        <a class="btn-mini" href="?edit=<?= (int)$s['id'] ?>">Editar</a>
        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
          <button class="btn-mini" name="acao" value="alternar"><?= $s['ativo'] ? 'Desativar' : 'Ativar' ?></button>
          <button class="btn-mini danger" name="acao" value="excluir" data-confirm="Excluir este setor?">Excluir</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php include __DIR__ . '/inc/footer.php'; ?>
