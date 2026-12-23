<?php
// Mensagens do administrador para os usuários e mensagem de aniversário.

// Mensagens no ar que este usuário ainda não confirmou. nivel 'importante' = janela com "Li e estou ciente"; 'aviso' = faixa que pode ser fechada.
function mensagens_para_usuario(PDO $pdo, int $uid): array {
  try {
    $st = $pdo->prepare("SELECT a.* FROM avisos a
      WHERE a.ativo = 1 AND a.inicio <= CURDATE() AND (a.fim IS NULL OR a.fim >= CURDATE())
        AND NOT EXISTS (SELECT 1 FROM avisos_lidos l WHERE l.aviso_id = a.id AND l.usuario_id = ?)
      ORDER BY (a.nivel = 'importante') DESC, a.id");
    $st->execute([$uid]);
    return $st->fetchAll();
  } catch (PDOException $e) { return []; }   // tabelas ainda não criadas
}

// Devolve 'MM-DD' se hoje (ou a data de teste AAAA-MM-DD) é o aniversário do usuário; senão null.
function aniversario_hoje(PDO $pdo, int $uid, ?string $dataTeste = null): ?string {
  try {
    $st = $pdo->prepare('SELECT aniversario FROM usuarios WHERE id = ?'); $st->execute([$uid]);
    $a = (string)$st->fetchColumn();
  } catch (PDOException $e) { return null; }   // coluna ainda não criada
  if ($a === '') return null;
  $hoje = $dataTeste ? substr($dataTeste, 5) : date('m-d');
  $ano = (int)($dataTeste ? substr($dataTeste, 0, 4) : date('Y'));
  if ($a === '02-29' && !checkdate(2, 29, $ano)) $a = '02-28';   // quem nasceu em 29/02 comemora em 28/02 nos anos comuns
  return $a === $hoje ? $a : null;
}
