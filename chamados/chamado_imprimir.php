<?php
require __DIR__ . '/inc/bootstrap.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare("SELECT c.*, f.nome fornecedor, f.contato, DATEDIFF(COALESCE(c.data_resolucao, CURDATE()), c.data_abertura) dias
  FROM chamados c JOIN fornecedores f ON f.id = c.fornecedor_id WHERE c.id = ?");
$st->execute([$id]);
$c = $st->fetch() ?: redirect('chamados.php');
$title = 'Ficha do chamado nº ' . $id; $bodyClass = '';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/relatorio.css">
<style>
.ficha-tbl th{width:30%;text-align:left;padding:9px 10px}
.ficha-tbl td{text-align:left;padding:9px 10px}
.ficha-notas{border:1px solid #8a948d;border-radius:6px;height:150px}
.ficha-ass{display:flex;gap:40px;margin-top:46px}
.ficha-ass div{flex:1;border-top:1px solid #333;padding-top:4px;text-align:center;font-size:.85rem}
</style>
<div class="rel">
<h1>Ficha de chamado externo nº <?= $id ?></h1>
<div class="actions noprint">
  <button type="button" class="btn" onclick="window.print()">Imprimir</button>
  <a class="btn ghost" href="chamado_form.php?id=<?= $id ?>">Voltar ao chamado</a>
</div>
<table class="tbl ficha-tbl"><tbody>
  <tr><th>Fornecedor</th><td><b><?= h($c['fornecedor']) ?></b><?= $c['contato'] ? ' · ' . h($c['contato']) : '' ?></td></tr>
  <tr><th>Protocolo do fornecedor</th><td><?= h($c['protocolo'] ?: '—') ?></td></tr>
  <tr><th>Status</th><td><span class="status s-<?= h($c['status']) ?>"><?= h(STATUS[$c['status']]) ?></span></td></tr>
  <tr><th>Aberto em</th><td><?= data_br($c['data_abertura']) ?></td></tr>
  <tr><th>Resolvido em</th><td><?= data_br($c['data_resolucao']) ?></td></tr>
  <tr><th>Tempo decorrido</th><td><?= (int)$c['dias'] ?> dia(s)</td></tr>
  <tr><th>Solicitação</th><td><?= nl2br(h($c['solicitacao'])) ?></td></tr>
  <tr><th>Observações</th><td><?= $c['observacao'] ? nl2br(h($c['observacao'])) : '—' ?></td></tr>
  <tr><th>Resolução</th><td><?= !empty($c['resolucao']) ? nl2br(h($c['resolucao'])) : '—' ?></td></tr>
  <tr><th>Registrado por</th><td><?= h($c['criado_por'] ?: '—') ?></td></tr>
</tbody></table>
<h2>Acompanhamento</h2>
<div class="ficha-notas"></div>
<div class="ficha-ass"><div>Responsável</div><div>Data</div></div>
<p class="gerado">Impresso em <?= date('d/m/Y H:i') ?> por <?= h($_SESSION['user']['nome']) ?>.</p>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
