<?php
session_start();

// Trava de segurança: apenas admin acessa
if (!isset($_SESSION['usuario']) || $_SESSION['perfil'] !== 'admin') {
    echo "<script>
            alert('Você não tem permissão para acessar esta página!');
            window.location.href = 'painel.php';
          </script>";
    exit();
}
require_once 'db/registrar_log.php';
require_once 'db/conexao.php';

// Salvar Novo Comunicado (mantendo os anteriores ativos!)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadastrar_aviso'])) {
    $titulo   = trim($_POST['titulo']);
    $mensagem = trim($_POST['mensagem']);

    // Insere o novo comunicado com a data/hora atual do servidor MySQL (NOW())
    $stmt = $pdo->prepare("INSERT INTO db_comunicados (titulo, mensagem, ativo, data_criacao) VALUES (:titulo, :mensagem, 1, NOW())");
    $stmt->execute([':titulo' => $titulo, ':mensagem' => $mensagem]);
    registrarLog($pdo, 'Comunicado', 'adicionou', "publicou o comunicado: {$titulo}");
    header("Location: comunicados.php?status=sucesso");
    exit();
}

// Desativar um Aviso manualmente antes das 48h (se o admin quiser)
if (isset($_GET['desativar'])) {
    $id = (int)$_GET['desativar'];
    $stmt = $pdo->prepare("UPDATE db_comunicados SET ativo = 0 WHERE id = :id");
    $stmt->execute([':id' => $id]);
    registrarLog($pdo, 'Comunicado', 'desativou', "desativou o comunicado ID: {$id}");
    header("Location: comunicados.php");
    exit();
}

// Buscar todos os comunicados ativos das últimas 48 horas
$stmt = $pdo->query("
    SELECT * FROM db_comunicados 
    WHERE ativo = 1 
      AND data_criacao >= NOW() - INTERVAL 48 HOUR 
    ORDER BY id DESC
");
$avisosAtivos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Informações e Avisos - IECPN</title>
    <link rel="stylesheet" href="css/widget-clima.css">
    <link rel="stylesheet" href="css/cadastro.css">
    <link rel="stylesheet" href="css/gerenciar_usuarios.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header-simples">
        <div class="user-log-info">
            <div><i class="fa-solid fa-bullhorn"></i> Painel de Comunicados Gerais</div>
            <div>Usuário Logado: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></div>
        </div>
    </header>

    <main class="container-editar">
        <div class="btn-voltar-wrapper" style="max-width: 650px;">
            <a href="painel.php" class="btn-voltar">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao Painel
            </a>
        </div>

        <div class="card-secao" style="max-width: 650px;">
            <div class="logo-container">
                <img src="img/bg-cerebro.png" alt="Logo IECPN">
            </div>

            <h2 class="card-titulo">
                <i class="fa-solid fa-bell"></i> Cadastrar Comunicado Geral
            </h2>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'sucesso'): ?>
                <div class="alerta alerta-sucesso">
                    <i class="fa-solid fa-circle-check"></i> Comunicado publicado! Ele ficará visível por 48 horas.
                </div>
            <?php endif; ?>

            <form action="comunicados.php" method="POST" class="form-padrao">
                <input type="hidden" name="cadastrar_aviso" value="1">

                <div class="form-group">
                    <label for="titulo">Título do Aviso:</label>
                    <input type="text" id="titulo" name="titulo" placeholder="Ex: Manutenção Programada do Sistema" required>
                </div>

                <div class="form-group">
                    <label for="mensagem">Mensagem:</label>
                    <textarea id="mensagem" name="mensagem" rows="5" placeholder="Escreva aqui a mensagem completa que será exibida..." required style="width: 100%; padding: 12px; border-radius: 8px; border: none; font-size: 14px; outline: none; color: #333;"></textarea>
                </div>

                <button type="submit" class="btn-salvar">
                    <i class="fa-solid fa-paper-plane"></i> Publicar Aviso Geral
                </button>
            </form>

            <!-- Lista de comunicados ativos nas últimas 48h -->
            <hr style="margin: 25px 0; border: 0; border-top: 1px solid rgba(255,255,255,0.2);">
            
            <h3 style="margin-bottom: 15px; font-size: 16px;">
                <i class="fa-regular fa-clock"></i> Comunicados Ativos (Últimas 48h)
            </h3>

            <?php if (count($avisosAtivos) > 0): ?>
                <?php foreach ($avisosAtivos as $index => $aviso): ?>
                    <div style="background: rgba(0,0,0,0.2); padding: 12px 15px; border-radius: 8px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; text-align: left;">
                        <div style="padding-right: 10px;">
                            <strong><?php echo htmlspecialchars($aviso['titulo']); ?></strong>
                            <?php if ($index === 0): ?>
                                <span style="background: #27ae60; color: #fff; font-size: 11px; padding: 2px 6px; border-radius: 4px; margin-left: 6px;">Destaque no Pop-up</span>
                            <?php endif; ?>
                            <div style="font-size: 12px; opacity: 0.85; margin-top: 4px;">
                                Publicado em: <?php echo date('d/m/Y \à\s H:i', strtotime($aviso['data_criacao'])); ?>
                            </div>
                        </div>
                        <a href="comunicados.php?desativar=<?php echo $aviso['id']; ?>" 
                           onclick="return confirm('Deseja remover este comunicado antes das 48h?')"
                           style="background: #e74c3c; color: #fff; padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 13px; white-space: nowrap;">
                            <i class="fa-solid fa-trash"></i> Encerrar
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="font-size: 14px; opacity: 0.8;">Nenhum comunicado ativo nas últimas 48 horas.</p>
            <?php endif; ?>
        </div>
    </main>

    <script src="js/clima.js"></script>
</body>
</html>
