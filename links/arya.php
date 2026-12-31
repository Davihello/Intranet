<?php
session_start();
require_once dirname(__DIR__) . '/db/conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intranet - IECPN</title>
    <link rel="stylesheet" href="../css/arya.css">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/comunicado.css">
    <link rel="stylesheet" href="../css/cardapio.css"> 
    <link rel="stylesheet" href="../css/widget-clima.css">
    <link rel="icon" type="image/png" href="../img/img-cerebro.png">
</head>
<body>
  <?php include('../links/notificacoes.php'); ?>

    <div class="container-principal">
        <div class="coluna-fixa">

            <header>
                <div class="logo-area">
                  <a href="../index.php"><img src="../img/logo-iec.png" alt="Logo IECérebro" class="logo"/></a>
                  <div>
                   <?php exibirBotaoNotificacoes($listaComunicados); ?>
                    <!-- EM BREVE ========== <a href=""><button class="dev-button">RH</button></a> -->  
                    <a href="../db/login.php"><button class="dev-button">Área de DEV</button></a>
                  </div>
                </div>
            </header>

  <main>
    <!-- Cabeçalho estatico Principal -->
     <div class="logo-central">
             <img src="../img/bg-cerebro.png" alt="Logo IECérebro" class="img-logo"/>
      </div>
      <section class="welcome">
              <h1>FUNDAÇÃO DO CÉREBRO<br>PAULO NIEMEYER</h1>
              <p>Centro de Estudos e Pesquisas em Neurociências</p>
      </section>
      
    <!-- ATALHOS -->
    <section class="atalhos">
      <br><br>
      <h3>Atalhos mais utilizados</h3>
      
      <div class="cards">

        <a href="arya.php" class="scroll-link">
        <div class="card">
          <div class="icon"><img src="../img/cerebro.png" alt="cerebro" class="img-telefone"></div>
          <span>MV & Arya</span>
        </div>
        </a>

        <a href="../#nep" class="scroll-link">
        <div class="card">
          <div class="icon"><img src="../img/lampada.png" alt="lampada" class="img-telefone"></div>
          <span>Portal do NEP</span>
        </div>
        </a>

        <a href="ramal.php" target="_blank">
        <div class="card">
          <div class="icon"><img src="../img/ligar.png" alt="telefone" class="img-telefone"></div>
          <span>Ramal & Emails</span>
        </div>
        </a>
        
        <a href="https://glpi.fcpn.med.br/index.php?redirect=%2Ffront%2Fcentral.php%3F&noAUTO=1" target="_blank">
        <div class="card">
          <div class="icon"><img src="../img/central-de-atendimento.png" alt="central" class="img-telefone"></div>
          <span>Chamados</span>
        </div>
        </a>

                <a href="tutoriais.html">
            <div class="card">
          <div class="icon"><img src="../img/livro.png" alt="central" class="img-telefone" target="_blank"></div>
          <span>Tutoriais</span>
          </div>
        </a>

       <a href="javascript:void(0);" onclick="openModalCardapio()" class="shortcut-card">
          <div class="card">
          <div class="icon"><img src="../img/cardapio.png" alt="central" class="img-telefone"></div>
          <span>Cardápio</span>
          </div>
        </a>

        <a href="elogios.html" target="_blank">
          <div class="card">
          <div class="icon"><img src="../img/feedback.png" alt="central" class="img-telefone"></div>
          <span>Elogios</span>
          </div>
        </a>


         <a href="setores.html" target="_blank">
          <div class="card">
          <div class="icon"><img src="../img/grupo-de-usuarios.png" alt="central" class="img-telefone"></div>
          <span>Setores</span>
          </div>
        </a>
        
      </div>
    </section>
  </main>
      </div>

        <div class="coluna-rolavel">              
          
        <section class="acessos" id="acessos">
          <div class="acessos-paragrafo">
              <h1>Acesso ao Visualizador de Imagens Pixeon Arya</h1>   
              <p><img src="../img/Logo-Pixeon.png" alt="Pixeon - PACS Aurora" class="logo-pixeon"></p>
          </div>
                  </section>
                <!-- Sessão de Icones  -->
                      <div class="quadrante-container">
                <div class="logos-cerebro-bg">
                  <a href="http://172.16.3.80:8080/" target="_blank">
                    <p class="titulo-quadrante">Pixeon Arya</p>
                  </a>
                </div>
              </div>  
              
              <div class="logos-cerebro-bg">  
                <div class="quadrante-container">
                         
                  <a href="http://172.16.3.80:8080/pesquisa/#/login" target="_blank">
                     <p class="titulo-quadrante" >Visualizador Web do Sistema Arya</p>
                  </a>
                </div>
              </div>   

              <div class="quadrante-container">
                <div class="logos-cerebro-bg">     
                  <a href="https://iecpn-login.pixeonkorus.com/" target="_blank">
                     <p class="titulo-quadrante" >Acesso à central de Laudos Korus</p>
                  </a>
                </div>
              </div> 
                    
             <div class="quadrante-container">
                <div class="logos-cerebro-bg">     
                  <a href="https://pixeon.clickvita.com.br/#/instituicao/IECPN" target="_blank">
                     <p class="titulo-quadrante" >Acesso ao Sistema de Entrega de Exames - ClickVita</p>
                  </a>
                </div>
              </div> 

            </section>
   
            <br>
            <div>
              <footer class="final">
              <div>
                <img src="../img/logo-iec.png" alt="" width="150px" height="100px">
              </div>
              <h3>Desenvolvido pela equipe de TI do Instituto Estadual do Cerebro - Paulo Niemeyer</h3>
            </footer>
            </div>
        </div>
         
    </div>
  <?php include('../links/cardapio.php'); ?>
  <script src="../js/cardapio.js"></script>
  <script src="../js/carrosel.js"></script>
  <script src="../js/scrollsuave.js"></script>
  <script src="../js/clima.js"></script>
</body>
</html>
