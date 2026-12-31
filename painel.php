<?php
session_start();

// Se não existir a variável de sessão 'usuario', manda de volta para o login
if (!isset($_SESSION['usuario'])) {
    header("Location: db/login.php");
    exit();
}
require_once 'db/conexao.php';
$ultimoLogTexto = 'Nenhuma alteração registrada ainda.';
if (isset($pdo)) {
    $stmtLog = $pdo->query("SELECT usuario, descricao, data_hora FROM db_logs ORDER BY id DESC LIMIT 1");
    $ultimoLog = $stmtLog ? $stmtLog->fetch() : false;

    if ($ultimoLog) {
        $dataFormatada = date('d/m/Y \à\s H:i:s', strtotime($ultimoLog['data_hora']));
        $ultimoLogTexto = htmlspecialchars($ultimoLog['usuario']) . ' '
                        . htmlspecialchars($ultimoLog['descricao']) . ' em '
                        . $dataFormatada;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intranet - IECPN</title>
    <link rel="stylesheet" href="css/painel.css">
    <link rel="stylesheet" href="css/widget-clima.css">
    <link rel="icon" type="image/png" href="img/img-cerebro.png">
    <!-- Font Awesome para ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header-painel">
        <div class="ultimo-log">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span><?php echo $ultimoLogTexto; ?></span>
        </div>

        <!-- Botão Retornar à Intranet transferido para o cabeçalho -->
            <a href="db/logout.php" class="btn-header bg-red">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Sair e Retornar à Intranet</span>
            </a>
        </div>
    </header>

    <div class="container-tiles">
        <!-- Nova Aba: Criar Cadastro -->
        <a href="db/cadastrar.php" class="tile bg-emerald">
            <i class="fa-solid fa-user-plus"></i>
            <span>Criar Cadastro</span>
        </a>

        <a href="db/gerenciar_usuarios.php" class="tile bg-teal">
            <i class="fa-solid fa-user-gear"></i>
            <span>Gerenciar Usuários</span>
        </a>

        <a href="comunicados.php" class="tile bg-blue">
            <i class="fa-solid fa-hand-sparkles"></i>
            <span>Informações</span>
        </a>

        <a href="sliders.php" class="tile bg-mint">
            <i class="fa-regular fa-image"></i>
            <span>Slider</span>
        </a>

        <a href="links/editar.php" class="tile bg-grey">
            <i class="fa-solid fa-file-pen"></i>
            <span>Cardápio</span>
        </a>

        <a href="/chamados/index.php" class="tile bg-purple" target="_blank">
            <i class="fa-solid fa-network-wired"></i>
            <span>Sistemas Integrados</span>
        </a>

        <a href="tarefas.php" class="tile bg-pink">
            <i class="fa-solid fa-list-check"></i>
            <span>Tarefas</span>
        </a>

        
        <a href="db/gerenciar_tutoriais.php" class="tile bg-salmon" target="_blank">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Gerenciador Tutoriais</span>
        </a> 

        <a href="db/gerenciar_ramais.php" class="tile bg-black">
           <i class="fa-solid fa-phone-volume"></i>
            <span>Gerenciador de Ramais</span>
        </a>

        <a href="db/gerenciar_emails.php" class="tile bg-blue">
            <i class="fa-solid fa-envelope"></i>
            <span>Gerenciador de E-mails</span>
        </a>    


        <a href="db/controle_alteracoes.php" class="tile bg-orange">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span>Controle de Alterações</span>
        </a>
    </div>

    <script src="js/clima.js"></script>
</body>
</html>
