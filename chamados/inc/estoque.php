<?php
// Funções de apoio do módulo Estoque da TI.
const MOV_TIPOS = ['cadastro' => 'Cadastro', 'entrada' => 'Entrada', 'saida' => 'Saída', 'ajuste' => 'Ajuste', 'edicao' => 'Edição'];

// Converte textos como "12,40", "9.03", "R$ 1.234,56" em número. Devolve null se não for um valor válido.
function parse_preco($v): ?float {
  $s = preg_replace('/[^\d,.\-]/', '', trim((string)$v));
  if ($s === '' || $s === '-') return null;
  $virg = strrpos($s, ','); $pt = strrpos($s, '.');
  if ($virg !== false && $pt !== false) {                       // 1.234,56  ou  1,234.56
    $s = $virg > $pt ? str_replace(',', '.', str_replace('.', '', $s)) : str_replace(',', '', $s);
  } elseif ($virg !== false) {                                  // 12,40
    $s = str_replace(',', '.', $s);
  } elseif ($pt !== false && preg_match('/^\d{1,3}(\.\d{3})+$/', $s)) {   // 1.234 = mil duzentos e trinta e quatro
    $s = str_replace('.', '', $s);
  }
  return is_numeric($s) ? (float)$s : null;
}
function fmt_preco(float $v): string { return number_format($v, 2, ',', '.'); }

// Grava uma linha no histórico (use dentro da mesma transação da alteração).
function registrar_mov(PDO $pdo, int $equipId, string $tipo, int $variacao, int $anterior, int $novo, string $motivo = '', string $setor = ''): void {
  $pdo->prepare('INSERT INTO estoque_movimentacoes (equipamento_id, tipo, quantidade, saldo_anterior, saldo_novo, motivo, setor, usuario) VALUES (?,?,?,?,?,?,?,?)')
      ->execute([$equipId, $tipo, $variacao, $anterior, $novo, $motivo !== '' ? mb_substr($motivo, 0, 255) : null, $setor !== '' ? mb_substr($setor, 0, 80) : null, $_SESSION['user']['usuario'] ?? '-']);
}

// Nomes dos setores ativos (lista suspensa das movimentações)
function setores_ativos(PDO $pdo): array {
  return array_map('strval', $pdo->query('SELECT nome FROM setores WHERE ativo = 1 ORDER BY nome')->fetchAll(PDO::FETCH_COLUMN));
}

// Endereço base do sistema para montar os links dos QR Codes (ex.: http://10.100.9.57/chamados).
// Se precisar fixar, acrescente  const URL_BASE = 'http://10.100.9.57/chamados';  no config.php.
function url_base(): string {
  if (defined('URL_BASE')) return rtrim((string)URL_BASE, '/');
  $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
  return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
}

// Entrada ou saída de estoque feita de uma vez só (com trava da linha), usada pelas telas rápidas do QR Code.
// Devolve ['ok' => bool, 'erro' => string, 'nome', 'anterior', 'novo', 'mov'].
function aplicar_mov(PDO $pdo, int $id, string $tipo, int $qtd, string $motivo = '', string $setor = ''): array {
  $falha = fn(string $m) => ['ok' => false, 'erro' => $m];
  if (!in_array($tipo, ['entrada', 'saida'], true) || $qtd < 1 || $qtd > 1000000) return $falha('Informe uma quantidade válida.');
  if (mb_strlen($motivo) > 255) return $falha('O motivo pode ter no máximo 255 caracteres.');
  if ($setor === '') return $falha('Selecione o setor.');
  if (!in_array($setor, setores_ativos($pdo), true)) return $falha('Setor inválido ou desativado. Escolha um setor da lista.');
  try {
    $pdo->beginTransaction();
    $l = $pdo->prepare('SELECT nome, quantidade, ativo FROM estoque_equipamentos WHERE id=? FOR UPDATE'); $l->execute([$id]);
    $e = $l->fetch();
    if (!$e) { $pdo->rollBack(); return $falha('Equipamento não encontrado.'); }
    if ((int)$e['ativo'] !== 1) { $pdo->rollBack(); return $falha('Este equipamento está desativado ou excluído.'); }
    $ant = (int)$e['quantidade'];
    $novo = $tipo === 'entrada' ? $ant + $qtd : $ant - $qtd;
    if ($novo < 0) { $pdo->rollBack(); return $falha("Saldo insuficiente: há apenas $ant em estoque."); }
    if ($novo > 100000000) { $pdo->rollBack(); return $falha('Quantidade final acima do limite permitido.'); }
    $pdo->prepare('UPDATE estoque_equipamentos SET quantidade=? WHERE id=?')->execute([$novo, $id]);
    registrar_mov($pdo, $id, $tipo, $novo - $ant, $ant, $novo, $motivo, $setor);
    $movId = (int)$pdo->lastInsertId();
    $pdo->commit();
    log_acao('estoque: ' . $tipo . ' (QR/rápido)', $e['nome'] . ' · ' . $ant . ' → ' . $novo . ' · setor ' . $setor);
    return ['ok' => true, 'erro' => '', 'nome' => $e['nome'], 'anterior' => $ant, 'novo' => $novo, 'mov' => $movId];
  } catch (Throwable $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $ex;
  }
}
