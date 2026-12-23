<?php
require __DIR__ . '/inc/bootstrap.php';
require_admin();
$arq = __DIR__ . '/logs/acoes.log';
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$linhas = is_file($arq) ? (file($arq, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: []) : [];
$linhas = array_reverse($linhas);
if ($q !== '') $linhas = array_values(array_filter($linhas, fn($l) => mb_stripos($l, $q) !== false));
$total = count($linhas);
$linhas = array_slice($linhas, 0, 300);
$title = 'Auditoria'; $bodyClass = 'wide';
include __DIR__ . '/inc/header.php';
?>
<h1>Registro de ações</h1>
<form method="get" class="filters">
  <input type="search" name="q" value="<?= h($q) ?>" placeholder="Filtrar por usuário, ação ou texto" data-debounce>
  <a class="btn ghost" href="auditoria.php">Limpar</a>
</form>
<p class="count">Mostrando <?= count($linhas) ?> de <?= $total ?> registro(s), do mais recente ao mais antigo (limite de 300 na tela).</p>
<?php if (!$linhas): ?><p class="empty">Nenhum registro.</p><?php else: ?>
<div class="table-wrap"><table class="tbl">
  <thead><tr><th>Data e hora</th><th>Usuário</th><th>IP</th><th>Ação</th><th>Detalhe</th></tr></thead>
  <tbody>
  <?php foreach ($linhas as $l): $p = explode(' | ', $l, 5); ?>
    <tr><td><?= h($p[0] ?? '') ?></td><td><?= h($p[1] ?? '') ?></td><td><?= h($p[2] ?? '') ?></td><td class="left"><?= h($p[3] ?? '') ?></td><td class="left"><?= h($p[4] ?? '') ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
