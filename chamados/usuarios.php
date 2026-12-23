<?php
require __DIR__ . '/inc/bootstrap.php';
require_admin();
$pdo = db();
$eu = (int)$_SESSION['user']['id'];
$erro = '';
$edit = ['id' => 0, 'nome' => '', 'usuario' => '', 'perfil' => 'usuario', 'aniversario' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $acao = $_POST['acao'] ?? 'salvar';
  $id = (int)($_POST['id'] ?? 0);

  if ($acao === 'excluir' || $acao === 'alternar') {
    if ($id === $eu) { flash('Você não pode desativar ou excluir o seu próprio acesso.', 'erro'); redirect('usuarios.php'); }
    if ($acao === 'excluir') { $pdo->prepare('DELETE FROM usuarios WHERE id=?')->execute([$id]); flash('Usuário excluído.'); log_acao('usuário excluído', "id $id"); }
    else { $pdo->prepare('UPDATE usuarios SET ativo = 1 - ativo WHERE id=?')->execute([$id]); flash('Situação do usuário atualizada.'); log_acao('usuário ativado/desativado', "id $id"); }
    redirect('usuarios.php');
  }

  $edit = ['id' => $id, 'nome' => trim($_POST['nome'] ?? ''), 'usuario' => trim($_POST['usuario'] ?? ''), 'perfil' => $_POST['perfil'] ?? 'usuario'];
  $senha = $_POST['senha'] ?? '';
  $anivDia = (int)($_POST['aniv_dia'] ?? 0); $anivMes = (int)($_POST['aniv_mes'] ?? 0);   // aniversário: só dia e mês
  $aniv = ($anivDia && $anivMes && checkdate($anivMes, $anivDia, 2024)) ? sprintf('%02d-%02d', $anivMes, $anivDia) : '';
  $edit['aniversario'] = $aniv;
  if ($id) {                       // login não muda na edição (preserva o histórico de "criado por")
    $st = $pdo->prepare('SELECT usuario FROM usuarios WHERE id=?'); $st->execute([$id]);
    $atual = $st->fetch() ?: redirect('usuarios.php');
    $edit['usuario'] = $atual['usuario'];
  }
  if ($id === $eu) $edit['perfil'] = 'admin';   // evita o admin se rebaixar e perder o acesso

  if ($edit['nome'] === '') $erro = 'Informe o nome completo.';
  elseif (!$id && !preg_match('/^[A-Za-z0-9._-]{3,50}$/', $edit['usuario'])) $erro = 'Usuário: 3 a 50 caracteres, só letras, números, ponto, hífen ou sublinhado.';
  elseif (!isset(PERFIL[$edit['perfil']])) $erro = 'Perfil inválido.';
  elseif (($anivDia || $anivMes) && $aniv === '') $erro = 'Informe o dia e o mês do aniversário corretamente (ou deixe os dois em branco).';
  elseif (($id === 0 || $senha !== '') && strlen($senha) < 8) $erro = 'A senha precisa de pelo menos 8 caracteres.';
  else {
    try {
      if ($id) {
        if ($senha !== '') {
          $pdo->prepare('UPDATE usuarios SET nome=?, perfil=?, aniversario=?, senha_hash=?, trocar_senha=1 WHERE id=?')
              ->execute([$edit['nome'], $edit['perfil'], $aniv ?: null, password_hash($senha, PASSWORD_DEFAULT), $id]);
          flash('Usuário atualizado. Ele deverá trocar a senha no próximo acesso.');
        } else {
          $pdo->prepare('UPDATE usuarios SET nome=?, perfil=?, aniversario=? WHERE id=?')->execute([$edit['nome'], $edit['perfil'], $aniv ?: null, $id]);
          flash('Usuário atualizado.');
        }
      } else {
        $pdo->prepare('INSERT INTO usuarios (usuario, nome, senha_hash, perfil, aniversario, trocar_senha) VALUES (?,?,?,?,?,1)')
            ->execute([$edit['usuario'], $edit['nome'], password_hash($senha, PASSWORD_DEFAULT), $edit['perfil'], $aniv ?: null]);
        flash('Usuário criado. Informe a senha provisória a ele; a troca será exigida no primeiro acesso.');
      }
      log_acao($id ? 'usuário editado' : 'usuário criado', $edit['usuario']);
      redirect('usuarios.php');
    } catch (PDOException $e) { $erro = 'Já existe um usuário com esse login.'; }
  }
} elseif (!empty($_GET['edit'])) {
  $st = $pdo->prepare('SELECT id, nome, usuario, perfil, aniversario FROM usuarios WHERE id=?'); $st->execute([(int)$_GET['edit']]);
  $edit = $st->fetch() ?: $edit;
}

$lista = $pdo->query('SELECT * FROM usuarios ORDER BY ativo DESC, nome')->fetchAll();
$av = (string)($edit['aniversario'] ?? ''); $avMes = $av !== '' ? (int)substr($av, 0, 2) : 0; $avDia = $av !== '' ? (int)substr($av, 3, 2) : 0;
$mesesNome = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
$title = 'Usuários'; $bodyClass = 'wide';
include __DIR__ . '/inc/header.php';
?>
<h1>Gerenciar usuários</h1>
<?php if ($erro): ?><div class="flash erro"><?= h($erro) ?></div><?php endif; ?>
<h2><?= $edit['id'] ? 'Editar usuário' : 'Novo usuário' ?></h2>
<form method="post" class="form inline-form">
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
  <label>Nome completo <input name="nome" value="<?= h($edit['nome']) ?>" required></label>
  <label>Usuário (login) <input name="usuario" value="<?= h($edit['usuario']) ?>" <?= $edit['id'] ? 'readonly' : 'required' ?> autocomplete="off"></label>
  <label>Perfil
    <select name="perfil" <?= (int)$edit['id'] === $eu ? 'disabled' : '' ?>>
      <?php foreach (PERFIL as $k => $v): ?><option value="<?= $k ?>" <?= $edit['perfil'] === $k ? 'selected' : '' ?>><?= h($v) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label>Aniversário (dia e mês)
    <span style="display:flex;gap:6px">
      <select name="aniv_dia" aria-label="Dia"><option value="">Dia</option><?php for ($d = 1; $d <= 31; $d++): ?><option value="<?= $d ?>" <?= $avDia === $d ? 'selected' : '' ?>><?= $d ?></option><?php endfor; ?></select>
      <select name="aniv_mes" aria-label="Mês"><option value="">Mês</option><?php foreach ($mesesNome as $i => $mn): ?><option value="<?= $i + 1 ?>" <?= $avMes === $i + 1 ? 'selected' : '' ?>><?= $mn ?></option><?php endforeach; ?></select>
    </span>
  </label>
  <label><?= $edit['id'] ? 'Nova senha provisória' : 'Senha provisória' ?>
    <input name="senha" type="password" minlength="8" autocomplete="new-password" <?= $edit['id'] ? '' : 'required' ?> placeholder="<?= $edit['id'] ? 'Deixe em branco para manter' : 'Mínimo 8 caracteres' ?>">
  </label>
  <div class="actions">
    <button class="btn"><?= $edit['id'] ? 'Salvar usuário' : 'Criar usuário' ?></button>
    <?php if ($edit['id']): ?><a class="btn ghost" href="usuarios.php">Cancelar edição</a><?php endif; ?>
  </div>
</form>
<p class="hint">Senhas criadas ou redefinidas aqui são provisórias: o usuário é obrigado a trocá-las no próximo acesso. Usuários comuns operam chamados e fornecedores; só o super administrador gerencia usuários.</p>

<h2>Usuários cadastrados</h2>
<div class="table-wrap">
<table class="tbl">
  <thead><tr><th>Nome</th><th>Usuário</th><th>Perfil</th><th>Aniversário</th><th>Situação</th><th>Criado em</th><th>Ações</th></tr></thead>
  <tbody>
  <?php foreach ($lista as $u): ?>
    <tr class="<?= $u['ativo'] ? '' : 'inativo' ?>">
      <td class="left"><b><?= h($u['nome']) ?></b><?= (int)$u['id'] === $eu ? ' <span class="pill">você</span>' : '' ?></td>
      <td><?= h($u['usuario']) ?></td>
      <td><?= h(PERFIL[$u['perfil']] ?? $u['perfil']) ?></td>
      <td><?= !empty($u['aniversario']) ? h(substr($u['aniversario'], 3, 2) . '/' . substr($u['aniversario'], 0, 2)) : '—' ?></td>
      <td><?= $u['ativo'] ? 'Ativo' : 'Desativado' ?></td>
      <td><?= data_br($u['criado_em']) ?></td>
      <td class="acoes">
        <a class="btn-mini" href="?edit=<?= (int)$u['id'] ?>">Editar</a>
        <?php if ((int)$u['id'] !== $eu): ?>
        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
          <button class="btn-mini" name="acao" value="alternar"><?= $u['ativo'] ? 'Desativar' : 'Ativar' ?></button>
          <button class="btn-mini danger" name="acao" value="excluir" data-confirm="Excluir este usuário? Prefira desativar para manter o histórico.">Excluir</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
