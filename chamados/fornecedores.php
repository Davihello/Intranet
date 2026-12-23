<?php
require __DIR__ . '/inc/bootstrap.php';
require_login();
$pdo = db();
$erro = '';
$edit = ['id' => 0, 'nome' => '', 'categoria' => '', 'contato' => '', 'site' => '', 'ativo' => 1];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $acao = $_POST['acao'] ?? 'salvar';
  $id = (int)($_POST['id'] ?? 0);
  if ($acao === 'excluir') {
    try { $pdo->prepare('DELETE FROM fornecedores WHERE id=?')->execute([$id]); flash('Fornecedor excluído.'); log_acao('fornecedor excluído', "id $id"); }
    catch (PDOException $e) { flash('Este fornecedor tem chamados registrados. Desative-o em vez de excluir.', 'erro'); }
    redirect('fornecedores.php');
  }
  if ($acao === 'alternar') {
    $pdo->prepare('UPDATE fornecedores SET ativo = 1 - ativo WHERE id=?')->execute([$id]);
    log_acao('fornecedor ativado/desativado', "id $id");
    redirect('fornecedores.php');
  }
  $edit = ['id' => $id, 'nome' => trim($_POST['nome'] ?? ''), 'categoria' => trim($_POST['categoria'] ?? ''),
           'contato' => trim($_POST['contato'] ?? ''), 'site' => trim($_POST['site'] ?? ''), 'ativo' => 1];
  if ($edit['nome'] === '') $erro = 'Informe o nome do fornecedor.';
  elseif ($edit['site'] !== '' && !preg_match('#^https?://#i', $edit['site'])) $erro = 'O site deve começar com http:// ou https://';
  else {
    $v = [$edit['nome'], $edit['categoria'] ?: null, $edit['contato'] ?: null, $edit['site'] ?: null];
    try {
      if ($id) { $pdo->prepare('UPDATE fornecedores SET nome=?, categoria=?, contato=?, site=? WHERE id=?')->execute([...$v, $id]); flash('Fornecedor atualizado.'); }
      else { $pdo->prepare('INSERT INTO fornecedores (nome, categoria, contato, site) VALUES (?,?,?,?)')->execute($v); flash('Fornecedor cadastrado.'); }
      log_acao($id ? 'fornecedor editado' : 'fornecedor criado', $edit['nome']);
      redirect('fornecedores.php');
    } catch (PDOException $e) { $erro = 'Já existe um fornecedor com esse nome.'; }
  }
} elseif (!empty($_GET['edit'])) {
  $st = $pdo->prepare('SELECT * FROM fornecedores WHERE id=?'); $st->execute([(int)$_GET['edit']]);
  $edit = $st->fetch() ?: $edit;
}

$lista = $pdo->query("SELECT f.*, COUNT(c.id) total, COALESCE(SUM(c.status IN ('aberto','andamento')),0) pendentes
  FROM fornecedores f LEFT JOIN chamados c ON c.fornecedor_id = f.id GROUP BY f.id ORDER BY f.ativo DESC, f.nome")->fetchAll();

$title = 'Fornecedores'; $bodyClass = 'wide';
include __DIR__ . '/inc/header.php';
?>
<h1>Cadastro de fornecedores</h1>
<?php if ($erro): ?><div class="flash erro"><?= h($erro) ?></div><?php endif; ?>
<form method="post" class="form inline-form">
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
  <label>Nome <input name="nome" value="<?= h($edit['nome']) ?>" required placeholder="Ex.: MV"></label>
  <label>Categoria <input name="categoria" value="<?= h($edit['categoria']) ?>" placeholder="Ex.: Sistema hospitalar"></label>
  <label>Contato <input name="contato" value="<?= h($edit['contato']) ?>" placeholder="Telefone ou e-mail"></label>
  <label>Site de chamados <input name="site" value="<?= h($edit['site']) ?>" placeholder="https://…"></label>
  <div class="actions">
    <button class="btn"><?= $edit['id'] ? 'Salvar fornecedor' : 'Cadastrar fornecedor' ?></button>
    <?php if ($edit['id']): ?><a class="btn ghost" href="fornecedores.php">Cancelar edição</a><?php else: ?><button type="reset" class="btn ghost">Limpar</button><?php endif; ?>
  </div>
</form>

<div class="table-wrap">
<table class="tbl">
  <thead><tr><th>Fornecedor</th><th>Categoria</th><th>Contato</th><th>Chamados</th><th>Pendentes</th><th>Situação</th><th>Ações</th></tr></thead>
  <tbody>
  <?php foreach ($lista as $f): ?>
    <tr class="<?= $f['ativo'] ? '' : 'inativo' ?>">
      <td><b><?= $f['site'] ? '<a href="' . h($f['site']) . '" target="_blank" rel="noopener">' . h($f['nome']) . '</a>' : h($f['nome']) ?></b></td>
      <td><?= h($f['categoria'] ?: '—') ?></td>
      <td><?= h($f['contato'] ?: '—') ?></td>
      <td><a href="chamados.php?fornecedor=<?= (int)$f['id'] ?>"><?= (int)$f['total'] ?></a></td>
      <td><?= (int)$f['pendentes'] ?></td>
      <td><?= $f['ativo'] ? 'Ativo' : 'Inativo' ?></td>
      <td class="acoes">
        <?php if ($f['ativo']): ?><a class="btn-mini ok" href="chamado_form.php?fornecedor=<?= (int)$f['id'] ?>">+ Chamado</a><?php endif; ?>
        <a class="btn-mini" href="?edit=<?= (int)$f['id'] ?>">Editar</a>
        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
          <button class="btn-mini" name="acao" value="alternar"><?= $f['ativo'] ? 'Desativar' : 'Ativar' ?></button>
          <button class="btn-mini danger" name="acao" value="excluir" data-confirm="Excluir este fornecedor?">Excluir</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
