<?php
session_start();

if (!isset($_SESSION['usuario']) || ($_SESSION['perfil'] ?? '') !== 'admin') {
    echo "<script>
            alert('Acesso restrito! Apenas administradores podem visualizar o controle de alterações.');
            window.location.href = '../painel.php';
          </script>";
    exit();
}

require_once 'conexao.php';

$moduloFiltro = trim($_GET['modulo'] ?? '');

$sql = "SELECT * FROM db_logs";
$params = [];

if ($moduloFiltro !== '') {
    $sql .= " WHERE modulo = :modulo";
    $params[':modulo'] = $moduloFiltro;
}

$sql .= " ORDER BY id DESC LIMIT 300";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

$modulos = $pdo->query("SELECT DISTINCT modulo FROM db_logs ORDER BY modulo ASC")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Alterações - Painel Admin</title>
    <link rel="icon" type="image/png" href="../img/img-cerebro.png">
    <link rel="stylesheet" href="../css/cadastro.css">
    <link rel="stylesheet" href="../css/gerenciar_usuarios.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-wrapper { max-width: 1120px; margin: 30px auto; padding: 0 15px; }
        .filtros-bar { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        .filtros-bar input, .filtros-bar select { padding: 11px 14px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; color: #1e293b; background: #fff; }
        .filtros-bar input { flex: 1; min-width: 240px; }
        .tabela-logs { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; color: #1e293b; }
        .tabela-logs th { background: #0284c7; color: #fff; padding: 12px; text-align: left; font-size: 14px; }
        .tabela-logs td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        .tabela-logs tr:nth-child(even) { background: #f8fafc; }
        .badge-acao { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        .acao-adicionou { background: #dcfce7; color: #166534; }
        .acao-editou    { background: #fef3c7; color: #92400e; }
        .acao-excluiu   { background: #fee2e2; color: #991b1b; }
        .badge-modulo { display: inline-block; padding: 3px 8px; border-radius: 6px; background: #e0f2fe; color: #075985; font-size: 12px; font-weight: 600; }
    </style>
</head>
<body>
    <header class="header-simples">
        <div class="user-log-info">
            <div><i class="fa-solid fa-clock-rotate-left"></i> Controle de Alterações (Logs)</div>
            <div>Admin: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></div>
        </div>
    </header>

    <main class="admin-wrapper">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <a href="../painel.php" class="btn-voltar">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao Painel
            </a>
        </div>

        <div class="card-secao" style="max-width: 100%;">
            <h2 class="card-titulo">
                <i class="fa-solid fa-list-check"></i> Histórico Geral de Modificações (<?php echo count($logs); ?>)
            </h2>

            <div class="filtros-bar">
                <input type="text" id="buscaLog" placeholder="🔍 Filtrar por usuário, ação ou descrição...">
                <form method="GET" style="margin:0;">
                    <select name="modulo" onchange="this.form.submit()">
                        <option value="">Todos os Módulos</option>
                        <?php foreach ($modulos as $mod): ?>
                            <option value="<?php echo htmlspecialchars($mod); ?>" <?php echo $moduloFiltro === $mod ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($mod); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <div style="overflow-x: auto; max-height: 600px; overflow-y: auto; border-radius: 10px;">
                <table class="tabela-logs" id="tabelaLogs">
                    <thead>
                        <tr>
                            <th style="width: 16%;">Data / Hora</th>
                            <th style="width: 16%;">Usuário</th>
                            <th style="width: 14%;">Módulo</th>
                            <th style="width: 12%;">Ação</th>
                            <th style="width: 42%;">Descrição</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <?php
                                $classeAcao = 'acao-' . strtolower($log['acao']);
                                $dataFmt = date('d/m/Y H:i:s', strtotime($log['data_hora']));
                            ?>
                            <tr class="linha-log">
                                <td><?php echo $dataFmt; ?></td>
                                <td><strong><?php echo htmlspecialchars($log['usuario']); ?></strong></td>
                                <td><span class="badge-modulo"><?php echo htmlspecialchars($log['modulo']); ?></span></td>
                                <td><span class="badge-acao <?php echo htmlspecialchars($classeAcao); ?>"><?php echo htmlspecialchars($log['acao']); ?></span></td>
                                <td><?php echo htmlspecialchars($log['descricao']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($logs)): ?>
                            <tr>
                                <td colspan="5" style="text-align:center; padding: 24px; color: #64748b;">
                                    Nenhuma alteração registrada ainda.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('buscaLog').addEventListener('keyup', function () {
            const termo = this.value.toLowerCase();
            document.querySelectorAll('#tabelaLogs .linha-log').forEach(linha => {
                linha.style.display = linha.textContent.toLowerCase().includes(termo) ? '' : 'none';
            });
        });
    </script>
</body>
</html>