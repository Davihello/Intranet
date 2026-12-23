<?php
// Mensagens para os usuários (só super administrador): faixa de aviso ou mensagem importante com "Li e estou ciente".
require __DIR__ . '/inc/bootstrap.php';
require_admin();
$pdo = db();
$erro = '';
$hoje = date('Y-m-d');
$edit = ['id' => 0, 'nivel' => 'aviso', 'mensagem' => '', 'inicio' => $hoje, 'fim' => ''];
$dataOk = function ($d) { if (!is_string($d)) return false; $x = DateTime::createFromFormat('Y-m-d', $d); return $x && $x->format('Y-m-d') === $d; };

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $acao = $_POST['acao'] ?? 'salvar';
  $id = (int)($_POST['id'] ?? 0);

  if ($acao === 'alternar') {
    $pdo->prepare('UPDATE avisos SET ativo = 1 - ativo WHERE id=?')->execute([$id]);
    log_acao('mensagem ativada/desativada', "id $id");
    redirect('mensagens.php');
  }
  if ($acao === 'excluir') {
    $pdo->prepare('DELETE FROM avisos WHERE id=?')->execute([$id]);
    log_acao('mensagem excluída', "id $id");
    flash('Mensagem excluída.');
    redirect('mensagens.php');
  }

  $edit = [
    'id' => $id,
    'nivel' => ($_POST['nivel'] ?? '') === 'importante' ? 'importante' : 'aviso',
    'mensagem' => is_string($_POST['mensagem'] ?? null) ? trim($_POST['mensagem']) : '',
    'inicio' => is_string($_POST['inicio'] ?? null) ? $_POST['inicio'] : '',
    'fim' => is_string($_POST['fim'] ?? null) ? $_POST['fim'] : '',
  ];
  if ($edit['mensagem'] === '') $erro = 'Escreva a mensagem.';
  elseif (mb_strlen($edit['mensagem']) > 1000) $erro = 'A mensagem pode ter no máximo 1.000 caracteres.';
  elseif (!$dataOk($edit['inicio'])) $erro = 'Informe a data de início.';
  elseif ($edit['fim'] !== '' && !$dataOk($edit['fim'])) $erro = 'Data de término inválida.';
  elseif ($edit['fim'] !== '' && $edit['fim'] < $edit['inicio']) $erro = 'O término não pode ser antes do início.';
  else {
    if ($id) {
      $pdo->prepare('UPDATE avisos SET nivel=?, mensagem=?, inicio=?, fim=? WHERE id=?')->execute([$edit['nivel'], $edit['mensagem'], $edit['inicio'], $edit['fim'] ?: null, $id]);
      if (!empty($_POST['reabrir'])) $pdo->prepare('DELETE FROM avisos_lidos WHERE aviso_id=?')->execute([$id]);   // pede nova confirmação de todos
      log_acao('mensagem editada', "id $id");
      flash('Mensagem atualizada.' . (!empty($_POST['reabrir']) ? ' Todos precisarão confirmar de novo.' : ''));
    } else {
      $pdo->prepare('INSERT INTO avisos (nivel, mensagem, inicio, fim, criado_por) VALUES (?,?,?,?,?)')->execute([$edit['nivel'], $edit['mensagem'], $edit['inicio'], $edit['fim'] ?: null, $_SESSION['user']['usuario']]);
      log_acao('mensagem criada', $edit['nivel'] . ' · ' . mb_substr($edit['mensagem'], 0, 60));
      flash('Mensagem publicada.');
    }
    redirect('mensagens.php');
  }
} elseif (!empty($_GET['edit'])) {
  $st = $pdo->prepare('SELECT id, nivel, mensagem, inicio, fim FROM avisos WHERE id=?'); $st->execute([(int)$_GET['edit']]);
  $edit = $st->fetch() ?: $edit;
  $edit['fim'] = (string)($edit['fim'] ?? '');
}

$verLidos = (int)($_GET['lidos'] ?? 0);
$leram = $faltam = []; $msgLidos = null;
if ($verLidos) {
  $st = $pdo->prepare('SELECT * FROM avisos WHERE id=?'); $st->execute([$verLidos]); $msgLidos = $st->fetch();
  if ($msgLidos) {
    $st = $pdo->prepare('SELECT u.nome, u.usuario, l.lido_em FROM avisos_lidos l JOIN usuarios u ON u.id = l.usuario_id WHERE l.aviso_id=? ORDER BY l.lido_em'); $st->execute([$verLidos]); $leram = $st->fetchAll();
    $st = $pdo->prepare('SELECT nome, usuario FROM usuarios WHERE ativo = 1 AND id NOT IN (SELECT usuario_id FROM avisos_lidos WHERE aviso_id=?) ORDER BY nome'); $st->execute([$verLidos]); $faltam = $st->fetchAll();
  }
}

$lista = $pdo->query('SELECT a.*, (SELECT COUNT(*) FROM avisos_lidos l WHERE l.aviso_id = a.id) cientes FROM avisos a ORDER BY a.ativo DESC, a.id DESC')->fetchAll();
$totalUsuarios = (int)$pdo->query('SELECT COUNT(*) FROM usuarios WHERE ativo = 1')->fetchColumn();
$title = 'Mensagens'; $bodyClass = 'wide';
include __DIR__ . '/inc/header.php';
?>
<h1>Mensagens para os usuários</h1>
<?php if ($erro): ?><div class="flash erro"><?= h($erro) ?></div><?php endif; ?>

<h2><?= $edit['id'] ? 'Editar mensagem' : 'Nova mensagem' ?></h2>
<form method="post" class="form">
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
  <label>Tipo
    <select name="nivel">
      <option value="aviso" <?= $edit['nivel'] === 'aviso' ? 'selected' : '' ?>>Aviso — faixa amarela no topo (a pessoa pode fechar)</option>
      <option value="importante" <?= $edit['nivel'] === 'importante' ? 'selected' : '' ?>>Importante — janela na tela com "Li e estou ciente" (fica registrado quem leu)</option>
    </select>
  </label>
  <label>Mensagem <textarea name="mensagem" rows="4" maxlength="1000" required placeholder="Ex.: Amanhã, das 8h às 10h, o sistema ficará fora do ar para manutenção."><?= h($edit['mensagem']) ?></textarea></label>
  <div class="row">
    <label>Aparece a partir de <input type="date" name="inicio" value="<?= h($edit['inicio']) ?>" required></label>
    <label>Até (opcional) <input type="date" name="fim" value="<?= h($edit['fim']) ?>"></label>
  </div>
  <?php if ($edit['id']): ?><label style="flex-direction:row;align-items:center;gap:8px"><input type="checkbox" name="reabrir" value="1" style="width:auto"> Pedir nova confirmação de todos (apaga as confirmações já feitas)</label><?php endif; ?>
  <div class="actions"><button class="btn"><?= $edit['id'] ? 'Salvar mensagem' : 'Publicar mensagem' ?></button><?php if ($edit['id']): ?><a class="btn ghost" href="mensagens.php">Cancelar edição</a><?php endif; ?></div>
</form>
<p class="hint">Sem data de término, a mensagem fica no ar até você desativá-la. Mensagem "Importante" bloqueia a tela do usuário até ele clicar em "Li e estou ciente". No Painel em modo TV, ela aparece como faixa, para não travar a tela.</p>

<?php if ($msgLidos): ?>
<h2>Quem leu a mensagem nº <?= (int)$msgLidos['id'] ?></h2>
<div class="two">
  <div><h2 style="margin-top:0">Já confirmaram (<?= count($leram) ?>)</h2>
    <?php if (!$leram): ?><p class="empty">Ninguém confirmou ainda.</p><?php else: ?>
    <div class="table-wrap"><table class="tbl"><thead><tr><th>Nome</th><th>Quando</th></tr></thead><tbody>
    <?php foreach ($leram as $l): ?><tr><td class="left"><?= h($l['nome']) ?></td><td><?= h(date('d/m/Y H:i', strtotime($l['lido_em']))) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
  <div><h2 style="margin-top:0">Ainda não confirmaram (<?= count($faltam) ?>)</h2>
    <?php if (!$faltam): ?><p class="empty">Todos os usuários ativos já confirmaram.</p><?php else: ?>
    <div class="table-wrap"><table class="tbl"><thead><tr><th>Nome</th><th>Usuário</th></tr></thead><tbody>
    <?php foreach ($faltam as $l): ?><tr><td class="left"><?= h($l['nome']) ?></td><td><?= h($l['usuario']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
</div>
<?php endif; ?>

<h2>Mensagens cadastradas</h2>
<?php if (!$lista): ?><p class="empty">Nenhuma mensagem cadastrada.</p><?php else: ?>
<div class="table-wrap"><table class="tbl">
  <thead><tr><th>Tipo</th><th>Mensagem</th><th>Período</th><th>Situação</th><th>Ciente</th><th>Ações</th></tr></thead>
  <tbody>
  <?php foreach ($lista as $a):
    $sit = !$a['ativo'] ? 'Desativada' : ($a['inicio'] > $hoje ? 'Agendada' : (($a['fim'] !== null && $a['fim'] < $hoje) ? 'Encerrada' : 'No ar')); ?>
    <tr class="<?= $sit === 'No ar' ? '' : 'inativo' ?>">
      <td><?= $a['nivel'] === 'importante' ? '<b>Importante</b>' : 'Aviso' ?></td>
      <td class="left"><?= nl2br(h(mb_strimwidth($a['mensagem'], 0, 220, '…'))) ?></td>
      <td><?= data_br($a['inicio']) ?> a <?= $a['fim'] ? data_br($a['fim']) : 'sem fim' ?></td>
      <td><?= h($sit) ?></td>
      <td><?= $a['nivel'] === 'importante' ? '<a href="?lidos=' . (int)$a['id'] . '">' . (int)$a['cientes'] . ' de ' . $totalUsuarios . '</a>' : '—' ?></td>
      <td class="acoes">
        <a class="btn-mini" href="?edit=<?= (int)$a['id'] ?>">Editar</a>
        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
          <button class="btn-mini" name="acao" value="alternar"><?= $a['ativo'] ? 'Desativar' : 'Ativar' ?></button>
          <button class="btn-mini danger" name="acao" value="excluir" data-confirm="Excluir esta mensagem e as confirmações de leitura?">Excluir</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
