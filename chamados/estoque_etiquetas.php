<?php
// Etiquetas com QR Code para colar nos equipamentos.
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/estoque.php';
require_login();
$pdo = db();

$ids = [];
$bruto = $_GET['ids'] ?? [];
if (is_string($bruto)) $bruto = explode(',', $bruto);
if (is_array($bruto)) foreach ($bruto as $x) if (is_string($x) && ctype_digit(trim($x))) $ids[(int)trim($x)] = true;
$ids = array_keys($ids);
$todos = isset($_GET['todos']);
$formato = (($_GET['formato'] ?? 'zebra') === 'a4') ? 'a4' : 'zebra';   // zebra = 100 x 50 mm, uma por etiqueta
$zebra = $formato === 'zebra';

$base = url_base();
$local = (bool)preg_match('#^https?://(localhost|127\.0\.0\.1|\[::1\])#i', $base);

if ($ids || $todos) {
  if ($todos) $st = $pdo->query('SELECT * FROM estoque_equipamentos WHERE ativo = 1 ORDER BY nome');
  else { $st = $pdo->prepare('SELECT * FROM estoque_equipamentos WHERE ativo = 1 AND id IN (' . implode(',', array_fill(0, count($ids), '?')) . ') ORDER BY nome'); $st->execute($ids); }
  $itens = $st->fetchAll();
  $title = 'Etiquetas QR'; $bodyClass = 'wide etiquetas-pg ' . ($zebra ? 'formato-zebra' : 'formato-a4');
  include __DIR__ . '/inc/header.php';
  ?>
<link rel="stylesheet" href="assets/css/estoque.css?v=<?= (int)@filemtime(__DIR__ . '/assets/css/estoque.css') ?>">
<?php if ($zebra): ?>
<style>
/* Etiqueta Zebra 100 x 50 mm: estilos dentro da própria página (não dependem do estoque.css nem do cache do navegador) */
@page{size:100mm 50mm;margin:0}
body.formato-zebra .etiquetas{display:block;margin:0}
body.formato-zebra .etq{display:grid;grid-template-columns:auto 1fr;align-items:center;gap:3mm;width:100mm;height:50mm;box-sizing:border-box;padding:3mm;margin:0 auto 6mm;overflow:hidden;background:#fff;border:1px dashed #8a948d}
body.formato-zebra .etq .qr{width:auto;height:auto}
body.formato-zebra .etq .qr svg{width:100%;height:100%;display:block}
body.formato-zebra .etq-txt{min-width:0;display:flex;flex-direction:column;gap:2px}
body.formato-zebra .etq-txt b{font-size:13pt;line-height:1.15;word-break:normal;overflow-wrap:break-word;display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden}
body.formato-zebra .etq-txt .id{font-size:15pt;font-weight:700;margin-top:2mm;color:#000}
body.formato-zebra .etq-txt span{font-size:10.5pt;color:#000}
@media print{
  html,body.formato-zebra{margin:0;padding:0;background:#fff !important}
  body.etiquetas-pg{display:block !important;min-height:0 !important}
  body.etiquetas-pg .topbar,body.etiquetas-pg .navbar,body.etiquetas-pg .aviso,body.etiquetas-pg .foot,.noprint{display:none !important}
  body.etiquetas-pg .shell{display:block;border:0;box-shadow:none;margin:0;padding:0;max-width:none;width:100%;background:none}
  body.formato-zebra .etq{margin:0;border:0;height:49.6mm;break-after:page;page-break-after:always}
  body.formato-zebra .etq:last-child{break-after:auto;page-break-after:auto}
}
</style>
<?php else: ?><style>@page{margin:10mm}</style><?php endif; ?>
<div class="noprint">
  <h1>Etiquetas com QR Code</h1>
  <?php if ($local): ?><div class="flash erro">Você abriu o sistema por <b><?= h($base) ?></b>. Os celulares não conseguem abrir esse endereço. Abra esta página pelo endereço da rede (por exemplo, o IP do servidor) antes de imprimir.</div><?php endif; ?>
  <p class="count"><?= count($itens) ?> etiqueta(s) · o QR abre: <b><?= h($base) ?>/estoque_qr.php?id=…</b></p>
  <div class="actions"><button type="button" class="btn" onclick="window.print()">Imprimir etiquetas</button>
    <a class="btn ghost" href="?<?= h(http_build_query(array_merge($_GET, ['formato' => $zebra ? 'a4' : 'zebra']))) ?>"><?= $zebra ? 'Mudar para folha A4' : 'Mudar para Zebra 100 × 50 mm' ?></a>
    <a class="btn ghost" href="estoque_etiquetas.php">Escolher outros</a><a class="btn ghost" href="estoque.php">Voltar ao estoque</a></div>
  <?php if ($zebra): ?>
  <details class="est-info" style="text-align:left;margin-top:12px"><summary><b>Como imprimir na Zebra ZD220 (etiqueta 100 × 50 mm)</b></summary>
    <ol style="margin:8px 0 0 18px;line-height:1.6">
      <li>Instale o driver <b>ZDesigner ZD220</b> no computador (Windows) e deixe a impressora como padrão para esta tarefa.</li>
      <li>Em <b>Preferências de impressão</b> da Zebra, crie/escolha o papel <b>100 × 50 mm</b> (largura 100 mm, altura 50 mm) e ajuste o sensor para <b>etiqueta com espaçamento</b>.</li>
      <li>Clique em <b>Imprimir etiquetas</b> aqui. Na janela do navegador: impressora <b>ZDesigner ZD220</b>, papel <b>100 × 50 mm</b>, margens <b>Nenhuma</b>, escala <b>100%</b> e <b>desmarque Cabeçalhos e rodapés</b>.</li>
      <li>Cada equipamento sai em uma etiqueta. Faça um teste com 1 etiqueta antes de imprimir um lote.</li>
    </ol></details>
  <?php endif; ?>
</div>
<div class="etiquetas">
  <?php foreach ($itens as $e): ?>
  <div class="etq">
    <div class="qr" data-url="<?= h($base . '/estoque_qr.php?id=' . (int)$e['id']) ?>"></div>
    <div class="etq-txt"><b><?= h($e['nome']) ?></b><span class="id">ID <?= (int)$e['id'] ?></span><?php if (!empty($e['codigo_fornecedor'])): ?><span>Cód. <?= h($e['codigo_fornecedor']) ?></span><?php endif; ?></div>
  </div>
  <?php endforeach; ?>
</div>
<script src="assets/js/qrcode.js"></script>
<script>
var ZEBRA = <?= $zebra ? 'true' : 'false' ?>;
document.querySelectorAll('.qr').forEach(function (el) {
  var qr = qrcode(0, 'M');
  qr.addData(el.getAttribute('data-url'));
  qr.make();
  el.innerHTML = qr.createSvgTag({ cellSize: 1, margin: 2, scalable: true });
  // Zebra (203 dpi = 8 pontos por mm): cada quadradinho do QR com 1 mm = 8 pontos exatos, o que deixa a leitura mais nítida
  if (ZEBRA) { var mm = qr.getModuleCount() + 4; el.style.width = mm + 'mm'; el.style.height = mm + 'mm'; }
});
</script>
  <?php
  include __DIR__ . '/inc/footer.php';
  exit;
}

$lista = $pdo->query('SELECT id, nome, codigo_fornecedor FROM estoque_equipamentos WHERE ativo = 1 ORDER BY nome')->fetchAll();
$title = 'Etiquetas QR'; $bodyClass = '';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/estoque.css?v=<?= (int)@filemtime(__DIR__ . '/assets/css/estoque.css') ?>">
<h1>Etiquetas com QR Code</h1>
<p>Escolha os equipamentos para imprimir. Ao ler a etiqueta com a câmera do celular, abre a tela de <b>entrada e baixa</b> do equipamento (é preciso estar logado no sistema, e o celular precisa estar na mesma rede).</p>
<?php if ($local): ?><div class="flash erro">Você abriu o sistema por <b><?= h($base) ?></b>. Abra pelo endereço da rede (IP do servidor) para que os QR Codes funcionem nos celulares.</div><?php endif; ?>
<form method="get" class="form">
  <div class="table-wrap" style="max-height:420px;overflow:auto"><table class="tbl"><thead><tr><th style="width:44px"><input type="checkbox" id="marcar-todos" style="width:auto" aria-label="Marcar todos"></th><th>Nome</th><th>ID</th><th>Cód. fornecedor</th></tr></thead><tbody>
  <?php foreach ($lista as $e): ?>
    <tr><td><input type="checkbox" name="ids[]" value="<?= (int)$e['id'] ?>" style="width:auto"></td><td class="left"><?= h($e['nome']) ?></td><td><?= (int)$e['id'] ?></td><td><?= h((string)($e['codigo_fornecedor'] ?? '')) ?: '—' ?></td></tr>
  <?php endforeach; ?></tbody></table></div>
  <label>Formato da etiqueta
    <select name="formato"><option value="zebra">Zebra ZD220 · 100 × 50 mm (uma etiqueta por página)</option><option value="a4">Folha A4 comum (3 por linha)</option></select></label>
  <div class="actions">
    <button class="btn">Gerar etiquetas dos selecionados</button>
    <button class="btn ghost" name="todos" value="1">Gerar de todos os ativos</button>
    <a class="btn ghost" href="estoque.php">Voltar ao estoque</a>
  </div>
</form>
<script>
document.getElementById('marcar-todos').addEventListener('change', function () {
  document.querySelectorAll('input[name="ids[]"]').forEach(function (c) { c.checked = this.checked; }, this);
});
</script>
<?php include __DIR__ . '/inc/footer.php'; ?>
