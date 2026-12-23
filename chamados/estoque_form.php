<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/estoque.php';
require_admin();
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$e = ['nome' => '', 'codigo_fornecedor' => '', 'preco' => 0, 'estoque_minimo' => 0, 'quantidade' => 0];
if ($id) {
  $st = $pdo->prepare('SELECT * FROM estoque_equipamentos WHERE id=?'); $st->execute([$id]);
  $e = $st->fetch() ?: redirect('estoque.php');
  if ((int)$e['ativo'] === 2) { flash('Este equipamento foi excluído. Restaure-o na lista (filtro Excluídos) para editar.', 'erro'); redirect('estoque.php'); }
}
$erro = '';
$precoTxt = number_format((float)$e['preco'], 2, ',', '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $nome = is_string($_POST['nome'] ?? null) ? trim($_POST['nome']) : '';
  $codigo = is_string($_POST['codigo_fornecedor'] ?? null) ? trim($_POST['codigo_fornecedor']) : '';
  $minimo = max(0, (int)($_POST['estoque_minimo'] ?? 0));
  $precoTxt = is_string($_POST['preco'] ?? null) ? trim($_POST['preco']) : '';
  $preco = $precoTxt === '' ? 0.0 : parse_preco($precoTxt);
  $qtdIni = $id ? 0 : max(0, (int)($_POST['quantidade'] ?? 0));

  if ($nome === '') $erro = 'Informe o nome do equipamento.';
  elseif (mb_strlen($nome) > 120) $erro = 'O nome pode ter no máximo 120 caracteres.';
  elseif (mb_strlen($codigo) > 60) $erro = 'O código do fornecedor pode ter no máximo 60 caracteres.';
  elseif ($preco === null || $preco < 0 || $preco > 9999999) $erro = 'Informe um preço válido (exemplo: 12,90).';
  elseif ($minimo > 1000000 || $qtdIni > 1000000) $erro = 'Quantidade fora do limite permitido.';
  else {
    try {
      if ($id) {
        $mud = [];
        if ($nome !== $e['nome']) $mud[] = 'nome: ' . $e['nome'] . ' → ' . $nome;
        if ($codigo !== (string)($e['codigo_fornecedor'] ?? '')) $mud[] = 'código do fornecedor: ' . (($e['codigo_fornecedor'] ?? '') ?: '(vazio)') . ' → ' . ($codigo ?: '(vazio)');
        if (round($preco, 2) !== round((float)$e['preco'], 2)) $mud[] = 'preço: ' . fmt_preco((float)$e['preco']) . ' → ' . fmt_preco($preco);
        if ($minimo !== (int)$e['estoque_minimo']) $mud[] = 'mínimo: ' . (int)$e['estoque_minimo'] . ' → ' . $minimo;
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE estoque_equipamentos SET nome=?, codigo_fornecedor=?, preco=?, estoque_minimo=? WHERE id=?')->execute([$nome, $codigo ?: null, $preco, $minimo, $id]);
        if ($mud) registrar_mov($pdo, $id, 'edicao', 0, (int)$e['quantidade'], (int)$e['quantidade'], implode('; ', $mud));
        $pdo->commit();
        log_acao('estoque: equipamento editado', $nome);
        flash('Equipamento atualizado.');
      } else {
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO estoque_equipamentos (nome, codigo_fornecedor, quantidade, estoque_minimo, preco) VALUES (?,?,?,?,?)')->execute([$nome, $codigo ?: null, $qtdIni, $minimo, $preco]);
        $novoId = (int)$pdo->lastInsertId();
        registrar_mov($pdo, $novoId, 'cadastro', $qtdIni, 0, $qtdIni, 'Cadastro do equipamento');
        $pdo->commit();
        log_acao('estoque: equipamento cadastrado', $nome);
        flash('Equipamento cadastrado.');
      }
      redirect('estoque.php');
    } catch (PDOException $ex) {
      if ($pdo->inTransaction()) $pdo->rollBack();
      if ($ex->getCode() === '23000') $erro = 'Já existe um equipamento com esse nome (ele pode estar excluído: veja o filtro "Excluídos" no estoque).'; else throw $ex;
    }
  }
  $e = array_merge($e, ['nome' => $nome, 'codigo_fornecedor' => $codigo, 'estoque_minimo' => $minimo, 'quantidade' => $id ? $e['quantidade'] : $qtdIni]);
}

$title = $id ? 'Editar equipamento' : 'Cadastrar equipamento'; $bodyClass = 'narrow';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/estoque.css">
<h1><?= $id ? 'Editar equipamento' : 'Cadastrar equipamento' ?></h1>
<?php if ($erro): ?><div class="flash erro"><?= h($erro) ?></div><?php endif; ?>
<form method="post" class="form">
  <?= csrf_field() ?>
  <label>Nome <input name="nome" value="<?= h($e['nome']) ?>" required maxlength="120" placeholder="Ex.: Cabo HDMI 2m"></label>
  <label>Código do fornecedor <input name="codigo_fornecedor" value="<?= h((string)($e['codigo_fornecedor'] ?? '')) ?>" maxlength="60" placeholder="Digite manualmente (opcional)"></label>
  <div class="row">
    <label>Preço unitário (R$) <input name="preco" value="<?= h($precoTxt) ?>" inputmode="decimal" placeholder="0,00"></label>
    <label>Estoque mínimo <input type="number" name="estoque_minimo" min="0" max="1000000" value="<?= (int)$e['estoque_minimo'] ?>"></label>
  </div>
  <?php if ($id): ?>
    <div class="est-info">Quantidade atual: <b><?= (int)$e['quantidade'] ?></b><br><small>Para alterar a quantidade use Entrada, Saída ou Ajuste de inventário na lista do estoque.</small></div>
  <?php else: ?>
    <label>Quantidade inicial <input type="number" name="quantidade" min="0" max="1000000" value="<?= (int)$e['quantidade'] ?>"></label>
  <?php endif; ?>
  <div class="actions">
    <button class="btn"><?= $id ? 'Salvar alterações' : 'Cadastrar equipamento' ?></button>
    <a class="btn ghost" href="estoque.php">Voltar ao estoque</a>
  </div>
</form>
<?php include __DIR__ . '/inc/footer.php'; ?>
