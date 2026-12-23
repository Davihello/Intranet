<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/estoque.php';
require_admin();
$pdo = db();
$erro = '';
$prev = null;

function norm_cab(string $s): string {
  $s = mb_strtolower(trim($s), 'UTF-8');
  $s = strtr($s, ['á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'é' => 'e', 'ê' => 'e', 'í' => 'i', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ú' => 'u', 'ç' => 'c']);
  return (string)preg_replace('/[^a-z]/', '', $s);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $acao = $_POST['acao'] ?? '';

  if ($acao === 'confirmar') {
    $lista = $_SESSION['imp_estoque'] ?? [];
    unset($_SESSION['imp_estoque']);
    if (!$lista) { flash('Nada para importar. Envie o arquivo novamente.', 'erro'); redirect('estoque_importar.php'); }
    $ok = 0; $ign = 0;
    foreach ($lista as $l) {
      try {
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO estoque_equipamentos (nome, codigo_fornecedor, quantidade, estoque_minimo, preco) VALUES (?,?,?,?,?)')->execute([$l['nome'], ($l['cod'] ?? '') ?: null, $l['qtd'], $l['min'], $l['preco']]);
        registrar_mov($pdo, (int)$pdo->lastInsertId(), 'cadastro', $l['qtd'], 0, $l['qtd'], 'Importação de planilha');
        $pdo->commit();
        $ok++;
      } catch (PDOException $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $ign++;
      }
    }
    log_acao('estoque: importação de planilha', "$ok importados, $ign ignorados");
    flash("Importação concluída: $ok equipamento(s) importado(s)" . ($ign ? ", $ign ignorado(s) (nome repetido)." : '.'));
    redirect('estoque.php');
  }

  if ($acao === 'enviar') {
    $f = $_FILES['arquivo'] ?? null;
    if (!$f || ($f['error'] ?? 1) !== UPLOAD_ERR_OK) $erro = 'Escolha um arquivo CSV.';
    elseif ($f['size'] > 2 * 1024 * 1024) $erro = 'Arquivo grande demais (máximo 2 MB).';
    elseif (!preg_match('/\.(csv|txt)$/i', (string)$f['name'])) $erro = 'Envie um arquivo .csv (no Excel: Salvar como > CSV).';
    else {
      $txt = (string)file_get_contents($f['tmp_name']);
      if (substr($txt, 0, 3) === "\xEF\xBB\xBF") $txt = substr($txt, 3);
      if (!mb_check_encoding($txt, 'UTF-8')) $txt = mb_convert_encoding($txt, 'UTF-8', 'Windows-1252');   // arquivos antigos (acentos)
      $primeira = strtok($txt, "\n") ?: '';
      $delim = ';';
      foreach ([',', "\t"] as $d) if (substr_count($primeira, $d) > substr_count($primeira, $delim)) $delim = $d;
      $fh = fopen('php://temp', 'r+'); fwrite($fh, $txt); rewind($fh);
      $head = fgetcsv($fh, 0, $delim) ?: [];
      $map = [];
      foreach ($head as $i => $c) {
        $n = norm_cab((string)$c);
        if (in_array($n, ['nome', 'equipamento', 'descricao', 'item', 'produto'], true)) $map['nome'] ??= $i;
        elseif (in_array($n, ['quantidade', 'qtd', 'qtde', 'estoque', 'saldo'], true)) $map['quantidade'] ??= $i;
        elseif (in_array($n, ['preco', 'valor', 'precounitario', 'valorunitario'], true)) $map['preco'] ??= $i;
        elseif (in_array($n, ['minimo', 'estoqueminimo', 'min', 'qtdminima'], true)) $map['minimo'] ??= $i;
        elseif (in_array($n, ['codigofornecedor', 'codfornecedor', 'codigodofornecedor', 'codforn', 'referenciafornecedor', 'sku'], true)) $map['codigo'] ??= $i;
      }
      if (!isset($map['nome'], $map['quantidade'])) {
        $erro = 'Não encontrei as colunas "Nome" e "Quantidade" na primeira linha do arquivo.';
      } else {
        $existentes = array_flip(array_map(fn($n) => mb_strtolower((string)$n, 'UTF-8'), $pdo->query('SELECT nome FROM estoque_equipamentos')->fetchAll(PDO::FETCH_COLUMN)));
        $vistos = []; $linhas = []; $novos = [];
        while (($r = fgetcsv($fh, 0, $delim)) !== false && count($linhas) < 3000) {
          $nome = trim((string)($r[$map['nome']] ?? ''));
          if ($nome === '') continue;
          $nome = mb_substr($nome, 0, 120);
          $qtd = max(0, (int)round((float)(parse_preco($r[$map['quantidade']] ?? '') ?? 0)));
          $preco = isset($map['preco']) ? max(0.0, (float)(parse_preco($r[$map['preco']] ?? '') ?? 0)) : 0.0;
          $min = isset($map['minimo']) ? max(0, (int)round((float)(parse_preco($r[$map['minimo']] ?? '') ?? 0))) : 0;
          $cod = isset($map['codigo']) ? mb_substr(trim((string)($r[$map['codigo']] ?? '')), 0, 60) : '';
          $chave = mb_strtolower($nome, 'UTF-8');
          if (isset($existentes[$chave])) $status = 'Já existe (ignorado)';
          elseif (isset($vistos[$chave])) $status = 'Repetido no arquivo (ignorado)';
          else { $status = 'Novo'; $novos[] = ['nome' => $nome, 'cod' => $cod, 'qtd' => $qtd, 'preco' => $preco, 'min' => $min]; }
          $vistos[$chave] = true;
          $linhas[] = ['nome' => $nome, 'cod' => $cod, 'qtd' => $qtd, 'preco' => $preco, 'min' => $min, 'status' => $status];
        }
        if (!$linhas) $erro = 'O arquivo não tem linhas com nome de equipamento.';
        else { $_SESSION['imp_estoque'] = $novos; $prev = ['linhas' => $linhas, 'novos' => count($novos)]; }
      }
    }
  }
}

$title = 'Importar planilha do estoque'; $bodyClass = 'wide';
include __DIR__ . '/inc/header.php';
?>
<link rel="stylesheet" href="assets/css/estoque.css">
<h1>Importar planilha do estoque</h1>
<?php if ($erro): ?><div class="flash erro"><?= h($erro) ?></div><?php endif; ?>

<?php if ($prev): ?>
  <div class="est-info"><b><?= (int)$prev['novos'] ?></b> equipamento(s) novo(s) serão importados, de <?= count($prev['linhas']) ?> linha(s) lidas.<br>
    <small>Nada foi gravado ainda. Confira a prévia abaixo (primeiras 40 linhas) e confirme.</small></div>
  <div class="table-wrap"><table class="tbl"><thead><tr><th>Nome</th><th>Cód. fornecedor</th><th>Quantidade</th><th>Preço</th><th>Mínimo</th><th>Situação</th></tr></thead><tbody>
  <?php foreach (array_slice($prev['linhas'], 0, 40) as $l): ?>
    <tr class="<?= $l['status'] === 'Novo' ? '' : 'inativo' ?>"><td class="left"><?= h($l['nome']) ?></td><td><?= h($l['cod'] ?? '') ?: '—' ?></td><td><?= (int)$l['qtd'] ?></td><td>R$ <?= h(fmt_preco((float)$l['preco'])) ?></td><td><?= (int)$l['min'] ?></td><td><?= h($l['status']) ?></td></tr>
  <?php endforeach; ?></tbody></table></div>
  <form method="post" class="actions" style="margin-top:16px">
    <?= csrf_field() ?><input type="hidden" name="acao" value="confirmar">
    <?php if ($prev['novos']): ?><button class="btn">Importar <?= (int)$prev['novos'] ?> equipamento(s)</button><?php endif; ?>
    <a class="btn ghost" href="estoque_importar.php">Cancelar</a>
  </form>
<?php else: ?>
  <p>Use o botão <b>Excel completo</b> do sistema antigo (ou qualquer planilha salva como <b>CSV</b>) com uma linha de títulos. O sistema reconhece as colunas pelo nome:
  <b>Nome</b> e <b>Quantidade</b> (obrigatórias), <b>Preço</b>, <b>Mínimo</b> e <b>Código do fornecedor</b> (opcionais).</p>
  <p class="hint">Preços em formatos diferentes (12,40 · 9.03 · R$ 7,9) e acentos de arquivos antigos são corrigidos automaticamente. Equipamentos com o mesmo nome de um já cadastrado são ignorados, então nada existente é alterado.</p>
  <form method="post" enctype="multipart/form-data" class="form">
    <?= csrf_field() ?><input type="hidden" name="acao" value="enviar">
    <label>Arquivo CSV <input type="file" name="arquivo" accept=".csv,.txt" required></label>
    <div class="actions"><button class="btn">Ler arquivo e mostrar prévia</button><a class="btn ghost" href="estoque.php">Voltar ao estoque</a></div>
  </form>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
