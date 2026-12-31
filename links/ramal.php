<?php
session_start();
require_once '../db/conexao.php';

// Busca todos os ramais em ordem alfabética pelo setor
$ramais = [];
if (isset($pdo)) {
    $stmt = $pdo->query("SELECT * FROM db_ramais ORDER BY setor ASC");
    if ($stmt) {
        $ramais = $stmt->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ramais Corporativos - IECPN</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/widget-clima.css">
    <link rel="stylesheet" href="../css/ramal_email.css">
    <link rel="icon" type="image/png" href="../img/img-cerebro.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container-principal">
        <div class="coluna-fixa">
            <header>
                <div class="logo-area">
                  <!-- <a href="../index.php"><img src="../img/logo-iec.png" alt="Logo IECérebro" class="logo"/></a>    -->             
                </div>
            </header>

            <main>
                <section class="welcome">
                    <h1>Seja Bem-Vindo à<br>Nossa Intranet</h1>
                    <p>Qualidade, Humanização, Profissionalismo, Fidelização e Ética!</p>
                </section>

               <section class="atalhos">
                    <!-- <h3>Retornar à página inicial</h3> -->
                    <div class="cards">
                        <!-- <a href="../index.php">
                            <div class="card">
                                <div class="icon">&#8592;</div>
                                <span>PÁGINA INICIAL</span>
                            </div>
                        </a> -->
                    </div>
                </section>
                <!-- Aviso temporário: Nova Intranet em Obras -->
                <div class="aviso-obras" role="status">
                    <div class="aviso-obras-icone" aria-hidden="true">
                        <!-- Ícone SVG de Placa / Cavalete de Obras -->
                        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 9.5C4 8.67 4.67 8 5.5 8H18.5C19.33 8 20 8.67 20 9.5V14.5C20 15.33 19.33 16 18.5 16H5.5C4.67 16 4 15.33 4 14.5V9.5Z" fill="#FFD43B" stroke="#1F2937" stroke-width="1.6"/>
                            <path d="M7.5 8L4.5 13M13 8L8.5 16M18.5 8L14 16M19.5 12.5L17.5 16" stroke="#1F2937" stroke-width="1.6" stroke-linecap="round"/>
                            <path d="M7 16L5.5 21M17 16L18.5 21M7 8V5.5C7 4.95 7.45 4.5 8 4.5C8.55 4.5 9 4.95 9 5.5V8M15 8V5.5C15 4.95 15.45 4.5 16 4.5C16.55 4.5 17 4.95 17 5.5V8" stroke="#1F2937" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="aviso-obras-texto">
                        <span class="aviso-obras-tag">EM OBRAS</span>
                        <p>Em breve uma nova intranet</p>
    </div>
</div>
            </main>
        </div>  
        <div class="coluna-rolavel">
            <section class="ramal-email" id="ramal-email">
                <div class="ramal-paragrafo">
                    <h1>Ramais</h1>
                    <h3>Listagem de ramais corporativos IECPN</h3>
                </div>
                <div class="logos-ramal-email" style="display: flex; align-items: center; gap: 15px;">
                    <div class="logos-ramal-email-bg">
                        <img src="../img/icone-ramal.png" alt="Ramal" height="50px" width="50px">
                    </div>
                </div>
            </section>

            <section class="tabela">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="🔍 Buscar setor ou ramal...">
                </div>

                <div class="table-container">
                    <table id="ramalTable">
                        <thead>
                            <tr>
                                <th>Setor / Departamento</th>
                                <th>Ramal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($ramais) > 0): ?>
                                <?php foreach ($ramais as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['setor']); ?></td>
                                        <td><strong><?php echo htmlspecialchars($item['ramal']); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="2" style="text-align: center;">Nenhum ramal cadastrado.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <footer class="final">
                <div>
                    <img src="../img/logo-iec.png" alt="Logo IEC" width="150px" height="100px">
                </div>
                <h3>Desenvolvido pela equipe de TI do Instituto Estadual do Cérebro - Paulo Niemeyer</h3>
            </footer>
        </div>
    </div>
    <script src="../js/busca.js"></script>
</body>
</html>