<?php

session_start();
// 1. Conexão com o banco de dados
include('db/conexao.php');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intranet - IECPN</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/widget-clima.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="icon" type="image/png" href="img/img-cerebro.png">
    <!-- EMBREVE.... <link rel="stylesheet" href="css/contraCheque.css">  -->
    <link rel="stylesheet" href="css/comunicado.css">
    <link rel="stylesheet" href="css/popup.css">
    <link rel="stylesheet" href="css/cardapio.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include('links/notificacoes.php'); ?>

    <div class="container-principal">
        <div class="coluna-fixa">
            <header>
                <div class="logo-area">
    
                  <a href="index.php"><img src="img/logo-iec.png" alt="Logo IECérebro" class="logo"/></a>
                  <div>
                    <?php exibirBotaoNotificacoes($listaComunicados); ?>
                    <!-- EM BREVE  <a href=""><button class="dev-button">RH</button></a> -->
                    <a href="db/login.php"><button class="dev-button">Área de DEV</button></a>
                  </div>
                </div>
            </header>

            <main>
                <div class="logo-central">
                    <img src="img/bg-cerebro.png" alt="Logo IECérebro" class="img-logo"/>
                </div>
                <section class="welcome">
                  <h1>FUNDAÇÃO DO CÉREBRO<br>PAULO NIEMEYER</h1>
                  <p>Centro de Estudos e Pesquisas em Neurociências</p>
                </section>
                  
                <section class="atalhos">
                  <br><br>
                  <h3>Atalhos mais utilizados</h3>
                  
                  <div class="cards">
                      <a href="#acessos" class="scroll-link">
                        <div class="card">
                          <div class="icon"><img src="img/cerebro.png" alt="cerebro" class="img-telefone"></div>
                          <span>MV & Arya</span>
                        </div>
                      </a>

                      <a href="#nep" class="scroll-link">
                        <div class="card">
                          <div class="icon"><img src="img/lampada.png" alt="lampada" class="img-telefone"></div>
                          <span>Portal do NEP</span>
                        </div>
                      </a>

                      <a href="#ramal-email" class="scroll-link">
                          <div class="card">
                            <div class="icon"><img src="img/ligar.png" alt="telefone" class="img-telefone"></div>
                            <span>Ramal & Emails</span>
                          </div>
                      </a>
                        
                      <a href="https://glpi.fcpn.med.br/index.php?noAUTO=1" target="_blank" rel="noopener noreferrer">
                          <div class="card">
                            <div class="icon"><img src="img/central-de-atendimento.png" alt="central" class="img-telefone"></div>
                            <span>Chamados</span>
                          </div>
                      </a>

                      <a href="./links/tutoriais.php">
                          <div class="card">
                            <div class="icon"><img src="img/livro.png" alt="central" class="img-telefone"></div>
                            <span>Tutoriais</span>
                          </div>
                      </a>

                      <a href="javascript:void(0);" onclick="openModalCardapio()" class="shortcut-card">
                          <div class="card">
                            <div class="icon"><img src="img/cardapio.png" alt="central" class="img-telefone"></div>
                            <span>Cardápio</span>
                          </div>
                      </a>

                      <a href="./links/elogios.html">
                          <div class="card">
                            <div class="icon"><img src="img/feedback.png" alt="central" class="img-telefone"></div>
                            <span>Elogios</span>
                          </div>
                      </a>

                      <a href="./links/setores.html">
                          <div class="card">
                            <div class="icon"><img src="img/grupo-de-usuarios.png" alt="central" class="img-telefone"></div>
                            <span>Setores</span>
                          </div>
                      </a>
                  </div>
                </section>
            </main>
        </div>

        <div class="coluna-rolavel">
            <div class="carousel">
                <button class="prev" onclick="changeSlide(-1)">&#10094;</button>
                <div class="carousel-inner">
                    <?php
                    if (isset($pdo)) {
                        $sql_carrossel = "SELECT imagem FROM db_sliders ORDER BY id DESC";
                        $stmt = $pdo->query($sql_carrossel);
                        $sliders = $stmt ? $stmt->fetchAll() : [];
                        
                        $primeiro = true;

                        if (count($sliders) > 0) {
                            foreach ($sliders as $reg) {
                                $classe_active = $primeiro ? 'active' : '';
                                $imagem = htmlspecialchars($reg['imagem']);
                                echo "
                                <div class='slide {$classe_active}'>
                                    <img src='img/sliders/{$imagem}' alt='Slider IEC'>
                                </div>";
                                $primeiro = false;
                            }
                        } else {
                            echo "<div class='slide active'><img src='img/default.jpg' alt='Imagem Padrão'></div>";
                        }
                    } else {
                        echo "<div class='slide active'><img src='img/default.jpg' alt='Imagem Padrão'></div>";
                    }
                    ?>        
                </div> 
                <button class="next" onclick="changeSlide(1)">&#10095;</button>
            </div>                  

            <section class="acessos" id="acessos">
                <div class="acessos-paragrafo">
                  <h1>Acesso aos Principais sistemas</h1>
                  <h4>Acesse os principais sistemas da nossa instituição, administrativo e assistêncial</h4>
                </div>
                <div class="logos-cerebro">
                    <div class="logos-cerebro-bg">
                        <a href="http://ieccloudprd.covek.com.br/mvautenticador-cas/login?service=http%3A%2F%2Fideascloudprd.covek.com.br%3A80%2Fmv%2F" target="_blank" rel="noopener noreferrer"><img class="logos-cerebro" src="img/logo-mvsoul.png" alt="" height="150px" width="150px" ></a>
                    </div>
                    <div class="logos-cerebro-bg" >
                        <a  href="http://ieccloudprd.covek.com.br/mvautenticador-cas/login?service=http%3A%2F%2Fideascloudprd.covek.com.br%3A80%2Fmvpep%2Findex_appletless.html%3Ft%3D1761513781218" target="_blank" rel="noopener noreferrer" ><img class="logos-cerebro" src="img/logo-mvpep.png" alt="" height="150px" width="150px"></a>
                    </div>
                    <div class="logos-cerebro-bg">
                        <a href="https://glpi.fcpn.med.br/index.php?noAUTO=1" target="_blank" rel="noopener noreferrer"><img class="logos-cerebro" src="img/logo-glpi.png" alt="" height="150px" width="150px" > </a>
                    </div>
                    <div class="logos-cerebro-bg">
                        <a href="links/arya.php"><img class="logo-pixeon" src="img/Logo-Pixeon.png"></a>
                    </div>
                </div>
                <br>
                <h3>Priorize utilizar o navegador Cent Browser para acessar o MV</h3>
            </section>

            <!-- EM BREVE RH 
            <h2>Novo Portal de Contra-Cheques</h2>
            <div class="banner-container" id="contra-cheque">
                <a href="http://10.100.9.66/iecpn_contracheques" target="_blank" class="banner-link">
                    <img src="img/banner.png" alt="Portal IECPN" class="banner-img">
                    <div class="banner-overlay"></div>
                </a>
            </div>
            -->
            <section class="nep" id="nep">
                <h2>Portal do NEP</h2>
                <a href="https://sites.google.com/view/nucleodeeducacaopermanente-iec/p%C3%A1gina-inicial" target="_blank" rel="noopener noreferrer"><img class="img-nep" src="img/logo-NEP.PNG" alt="" height="300px" width="400px"></a>
                <div class="texto-nep">
                    <h4>Realize treinamentos essenciais para área da saúde!</h4>
                </div>                    
            </section>

            <section class="tutoriais-banner" id="tutoriais-banner">
                <h2>Tutoriais e Guias</h2>
                <a href="links/tutoriais.php" class="banner-tut-link">
                    <img src="img/banner-tutoriais.png" alt="Guia Passo a Passo de Sistemas - Acessar Central de Tutoriais" class="banner-tut-img">
                </a>
                <div class="texto-tutoriais">
                    <h4>Tire suas dúvidas rapidamente e aprenda o passo a passo de cada ferramenta!</h4>
                </div>
            </section>

            <section class="ramal-email" id="ramal-email">
                <h1>Ramais, Emails e Certificações</h1>
                <h5>Listagem de Emails corporativos e ramais e muito mais IECPN</h5>

                <div class="logos-ramal-email">
                    <!-- EMAIL -->
                    <a href="links/email.php" class="card-servico card-email">
                        <div class="icone-badge">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <rect
                                    x="2"
                                    y="4"
                                    width="20"
                                    height="16"
                                    rx="3"
                                    fill="currentColor"
                                    fill-opacity="0.14"
                                />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        </div>
                        <h3>EMAIL</h3>
                        <span>Contatos corporativos</span>
                    </a>

                    <!-- RAMAL -->
                    <a href="links/ramal.php" class="card-servico card-ramal">
                        <div class="icone-badge">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.81.37 1.6.72 2.34a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.74.35 1.53.6 2.34.72A2 2 0 0 1 22 16.92z"
                                    fill="currentColor"
                                    fill-opacity="0.14"
                                />
                            </svg>
                        </div>
                        <h3>RAMAL</h3>
                        <span>Lista interna de setores</span>
                    </a>

                    <!-- ONA -->
                    <a href="links/ona.html" class="card-servico card-ona">
                        <div class="icone-badge">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path
                                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                                    fill="currentColor"
                                    fill-opacity="0.14"
                                />
                                <polyline points="14 2 14 8 20 8" />
                                <path d="m9 15 2 2 4-4" />
                            </svg>
                        </div>
                        <h3>ONA</h3>
                        <span>Qualidade e certificação</span>
                    </a>
                </div>
            </section>

            <footer class="final">
                <div>
                    <img src="img/logo-iec.png" alt="" width="150px" height="100px">
                </div>
                <h3>Desenvolvido pela equipe de TI do Instituto Estadual do Cérebro - Paulo Niemeyer</h3>
            </footer>
        </div>
    </div>

    <?php include('links/cardapio.php'); ?>
    <script src="js/carrosel.js"></script>
    <script src="js/scrollsuave.js"></script>
    <script src="js/cardapio.js"></script>
    </script>

    <script src="js/clima.js"></script>
</body>
</html>
