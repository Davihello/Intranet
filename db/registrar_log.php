<?php
function registrarLog(PDO $pdo, string $modulo, string $acao, string $descricao): void {
    $usuario = $_SESSION['usuario'] ?? 'sistema';

    try {
        $stmt = $pdo->prepare("
            INSERT INTO db_logs (usuario, modulo, acao, descricao)
            VALUES (:usuario, :modulo, :acao, :descricao)
        ");
        $stmt->execute([
            ':usuario'   => $usuario,
            ':modulo'    => $modulo,
            ':acao'      => $acao,
            ':descricao' => $descricao,
        ]);
    } catch (Throwable $e) {
        // Evita que um erro no log trave a operação principal
        error_log("Erro ao registrar log: " . $e->getMessage());
    }
}