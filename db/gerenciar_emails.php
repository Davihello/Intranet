<?php
session_start();

// Trava de segurança: apenas admin acessa
if (!isset($_SESSION['usuario']) || ($_SESSION['perfil'] ?? '') !== 'admin') {
    echo "<script>
            alert('Acesso restrito! Apenas administradores podem gerenciar e-mails.');
            window.location.href = '../painel.php';
          </script>";
    exit();
}

require_once 'conexao.php';
require_once 'registrar_log.php';
// 1. ADICIONAR NOVO E-MAIL
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'adicionar') {
    $setor       = trim($_POST['setor'] ?? '');
    $responsavel = trim($_POST['responsavel'] ?? '');
    $email       = trim($_POST['email'] ?? '');

    if ($setor !== '' && $email !== '') {
        $stmt = $pdo->prepare("INSERT INTO db_emails (setor, responsavel, email) VALUES (:setor, :responsavel, :email)");
        $stmt->execute([
            ':setor'       => $setor,
            ':responsavel' => $responsavel,
            ':email'       => $email
        ]);
        registrarLog($pdo, 'E-mails', 'adicionou', "cadastrou o e-mail {$email} ({$setor})");
        header("Location: gerenciar_emails.php?msg=adicionado");
        exit();
    }
}

// 2. EDITAR E-MAIL EXISTENTE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'editar') {
    $id          = (int)($_POST['id'] ?? 0);
    $setor       = trim($_POST['setor'] ?? '');
    $responsavel = trim($_POST['responsavel'] ?? '');
    $email       = trim($_POST['email'] ?? '');

    if ($id > 0 && $setor !== '' && $email !== '') {
        $stmt = $pdo->prepare("UPDATE db_emails SET setor = :setor, responsavel = :responsavel, email = :email WHERE id = :id");
        $stmt->execute([
            ':setor'       => $setor,
            ':responsavel' => $responsavel,
            ':email'       => $email,
            ':id'          => $id
        ]);
        registrarLog($pdo, 'E-mails', 'editou', "atualizou o e-mail ID {$id} para {$email} ({$setor})");
        header("Location: gerenciar_emails.php?msg=atualizado");
        exit();
    }
}

// 3. EXCLUIR E-MAIL
if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    $stmt = $pdo->prepare("DELETE FROM db_emails WHERE id = :id");
    $stmt->execute([':id' => $id]);
    registrarLog($pdo, 'E-mails', 'excluiu', "removeu o e-mail ID {$id}");
    header("Location: gerenciar_emails.php?msg=excluido");
    exit();
}

// Lista todos em ordem alfabética por setor
$stmt = $pdo->query("SELECT * FROM db_emails ORDER BY setor ASC");
$listaEmails = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar E-mails - Painel Admin</title>
    <link rel="icon" type="image/png" href="../img/img-cerebro.png">
    <link rel="stylesheet" href="../css/cadastro.css">
    <link rel="stylesheet" href="../css/gerenciar_usuarios.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-wrapper { max-width: 1100px; margin: 30px auto; padding: 0 15px; }
        .form-novo-email { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; margin-top: 15px; }
        .form-novo-email .campo { flex: 1; min-width: 200px; text-align: left; }
        .form-novo-email input { width: 100%; padding: 11px 14px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; color: #1e293b; }
        .busca-admin { width: 100%; padding: 12px 15px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; margin-bottom: 15px; color: #1e293b; }
        .tabela-admin { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; color: #1e293b; }
        .tabela-admin th { background: #0284c7; color: #fff; padding: 12px; text-align: left; font-size: 14px; }
        .tabela-admin td { padding: 8px 10px; border-bottom: 1px solid #e2e8f0; }
        .input-inline { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; color: #1e293b; }
        .input-inline:focus { border-color: #0284c7; outline: none; background: #f0f9ff; }
        .acoes-inline { display: flex; gap: 6px; justify-content: center; }
        .btn-mini { border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; color: #fff; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
        .btn-update { background: #16a34a; }
        .btn-update:hover { background: #15803d; }
        .btn-delete { background: #dc2626; }
        .btn-delete:hover { background: #b91c1c; }
    </style>
</head>
<body>
    <header class="header-simples">
        <div class="user-log-info">
            <div><i class="fa-solid fa-envelope"></i> Gerenciador de E-mails Corporativos</div>
            <div>Admin: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></div>
        </div>
    </header>

    <main class="admin-wrapper">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <a href="../painel.php" class="btn-voltar">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao Painel
            </a>
            <a href="../links/email.php" target="_blank" class="btn-voltar" style="background: #0284c7; color: #fff;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Ver Página Pública
            </a>
        </div>

        <!-- CARD 1: ADICIONAR NOVO E-MAIL -->
        <div class="card-secao" style="max-width: 100%; margin-bottom: 25px;">
            <h2 class="card-titulo"><i class="fa-solid fa-plus-circle"></i> Adicionar Novo E-mail</h2>

            <?php if (isset($_GET['msg'])): ?>
                <div class="alerta alerta-sucesso" style="margin-bottom: 15px;">
                    <i class="fa-solid fa-circle-check"></i>
                    <?php
                        if ($_GET['msg'] === 'adicionado') echo "Novo e-mail cadastrado com sucesso!";
                        if ($_GET['msg'] === 'atualizado') echo "E-mail atualizado com sucesso!";
                        if ($_GET['msg'] === 'excluido')   echo "E-mail removido da listagem!";
                    ?>
                </div>
            <?php endif; ?>

            <form action="gerenciar_emails.php" method="POST" class="form-novo-email">
                <input type="hidden" name="acao" value="adicionar">
                <div class="campo">
                    <label style="display:block; margin-bottom:5px; font-size:13px;">Setor / Departamento:</label>
                    <input type="text" name="setor" placeholder="Ex: Tecnologia da Informação (TI)" required>
                </div>
                <div class="campo">
                    <label style="display:block; margin-bottom:5px; font-size:13px;">Responsável:</label>
                    <input type="text" name="responsavel" placeholder="Ex: Wesley Boaes">
                </div>
                <div class="campo">
                    <label style="display:block; margin-bottom:5px; font-size:13px;">E-mail Corporativo:</label>
                    <input type="email" name="email" placeholder="Ex: ti@iecpn.med.br" required>
                </div>
                <button type="submit" class="btn-salvar" style="width: auto; padding: 11px 22px; margin: 0;">
                    <i class="fa-solid fa-plus"></i> Adicionar
                </button>
            </form>
        </div>

        <!-- CARD 2: EDITAR OU EXCLUIR E-MAILS EXISTENTES -->
        <div class="card-secao" style="max-width: 100%;">
            <h2 class="card-titulo">
                <i class="fa-solid fa-list"></i> E-mails Cadastrados (<?php echo count($listaEmails); ?>)
            </h2>

            <input type="text" id="filtroAdmin" class="busca-admin" placeholder="🔍 Filtrar rapidamente por setor, responsável ou e-mail...">

            <div style="overflow-x: auto; max-height: 550px; overflow-y: auto; border-radius: 10px;">
                <table class="tabela-admin" id="tabelaAdminEmails">
                    <thead>
                        <tr>
                            <th style="width: 28%;">Setor / Departamento</th>
                            <th style="width: 26%;">Responsável</th>
                            <th style="width: 30%;">E-mail Corporativo</th>
                            <th style="width: 16%; text-align: center;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listaEmails as $item): ?>
                            <tr class="linha-email">
                                <form action="gerenciar_emails.php" method="POST">
                                    <input type="hidden" name="acao" value="editar">
                                    <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">
                                    <td>
                                        <input type="text" name="setor" class="input-inline texto-busca" value="<?php echo htmlspecialchars($item['setor']); ?>" required>
                                    </td>
                                    <td>
                                        <input type="text" name="responsavel" class="input-inline texto-busca" value="<?php echo htmlspecialchars($item['responsavel'] ?? ''); ?>" placeholder="Nome do responsável">
                                    </td>
                                    <td>
                                        <input type="email" name="email" class="input-inline texto-busca" value="<?php echo htmlspecialchars($item['email']); ?>" required>
                                    </td>
                                    <td>
                                        <div class="acoes-inline">
                                            <button type="submit" class="btn-mini btn-update" title="Salvar alteração">
                                                <i class="fa-solid fa-floppy-disk"></i> Salvar
                                            </button>
                                            <a href="gerenciar_emails.php?excluir=<?php echo (int)$item['id']; ?>"
                                               class="btn-mini btn-delete"
                                               title="Excluir e-mail"
                                               onclick="return confirm('Tem certeza que deseja excluir o e-mail de <?php echo addslashes($item['setor']); ?>?')">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </form>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($listaEmails)): ?>
                            <tr>
                                <td colspan="4" style="text-align:center; padding: 20px; color: #64748b;">
                                    Nenhum e-mail cadastrado ainda.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('filtroAdmin').addEventListener('keyup', function () {
            const termo = this.value.toLowerCase();
            const linhas = document.querySelectorAll('#tabelaAdminEmails .linha-email');

            linhas.forEach(linha => {
                const inputs = linha.querySelectorAll('.texto-busca');
                const textoLinha = (inputs[0].value + ' ' + inputs[1].value + ' ' + inputs[2].value).toLowerCase();
                linha.style.display = textoLinha.includes(termo) ? '' : 'none';
            });
        });
    </script>
</body>
</html>