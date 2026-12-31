<?php
require_once dirname(__DIR__) . '/db/conexao.php';

$stmt = $pdo->query("SELECT * FROM db_emails ORDER BY setor ASC");
$listaEmails = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-mails Corporativos - Intranet IECPN</title>
    <link rel="icon" type="image/png" href="../img/img-cerebro.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/widget-clima.css">
    <style>
        .email-container { width: 92%; max-width: 1000px; margin: 20px auto 40px; }
        .email-header { text-align: center; margin-bottom: 20px; }
        .email-header h1 { color: #163a6d; font-size: clamp(1.5rem, 2.2vw, 2rem); }
        .email-header p { color: #475569; margin-top: 4px; font-size: 0.95rem; }
        .email-busca { width: 100%; padding: 13px 16px; border-radius: 12px; border: 1.5px solid #cbd5e1; font-size: 0.95rem; margin-bottom: 18px; background: #fff; color: #0f172a; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05); }
        .email-busca:focus { outline: none; border-color: #0284c7; }
        .email-card-tabela { background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08); }
        .tabela-emails { width: 100%; border-collapse: collapse; }
        .tabela-emails th { background: linear-gradient(135deg, #163a6d 0%, #0284c7 100%); color: #fff; padding: 14px 16px; text-align: left; font-size: 0.95rem; }
        .tabela-emails td { padding: 13px 16px; border-bottom: 1px solid #e2e8f0; color: #1e293b; font-size: 0.95rem; }
        .tabela-emails tr:nth-child(even) { background: #f8fafc; }
        .tabela-emails tr:hover { background: #eff6ff; }
        .email-link { color: #0284c7; font-weight: 600; text-decoration: none; word-break: break-all; }
        .email-link:hover { text-decoration: underline; }
        .btn-copiar { border: 1px solid #cbd5e1; background: #fff; color: #1e293b; padding: 6px 12px; border-radius: 8px; cursor: pointer; font-size: 0.82rem; font-weight: 600; transition: 0.2s; }
        .btn-copiar:hover { background: #0284c7; color: #fff; border-color: #0284c7; }
        .btn-copiar.copiado { background: #16a34a; color: #fff; border-color: #16a34a; }
    </style>
</head>
<body class="com-barra-clima">
    <div class="container-principal">
        <div class="coluna-fixa compacta">
            <header>
                <div class="logo-area">
                    <a href="../index.php"><img src="../img/logo-iec.png" alt="Logo IECérebro" class="logo"></a>
                </div>
            </header>
            <main>
                <section class="welcome">
                    <h1>E-MAILS</h1>
                    <p>Listagem de e-mails corporativos do IECPN</p>
                </section>
                <section class="atalhos">
                    <div class="cards">
                        <a href="../index.php"><div class="card"><span>Voltar ao Início</span></div></a>
                        <a href="ramal.php"><div class="card"><span>Ver Ramais</span></div></a>
                    </div>
                </section>
            </main>
        </div>

        <div class="coluna-rolavel">
            <div class="email-container">
                <div class="email-header">
                    <h1>E-mails Corporativos</h1>
                    <p>Pesquise por setor ou endereço e clique para copiar ou enviar mensagem</p>
                </div>

               <input type="text" id="buscaEmail" class="email-busca" placeholder="Pesquisar setor, responsável ou e-mail...">

                <div class="email-card-tabela">
                    <table class="tabela-emails" id="tabelaEmails">
                        <thead>
                            <tr>
                                <th style="width: 30%;">Setor / Departamento</th>
                                <th style="width: 25%;">Responsável</th>
                                <th style="width: 33%;">E-mail</th>
                                <th style="width: 12%; text-align: center;">Copiar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($listaEmails as $item): ?>
                                <tr class="linha-item">
                                    <td><strong><?php echo htmlspecialchars($item['setor']); ?></strong></td>
                                    <td><?php echo !empty($item['responsavel']) ? htmlspecialchars($item['responsavel']) : '<span style="color:#94a3b8;">—</span>'; ?></td>
                                    <td>
                                        <a class="email-link" href="mailto:<?php echo htmlspecialchars($item['email']); ?>">
                                            <?php echo htmlspecialchars($item['email']); ?>
                                        </a>
                                    </td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn-copiar" onclick="copiarEmail(this, '<?php echo htmlspecialchars($item['email'], ENT_QUOTES); ?>')">
                                            Copiar
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($listaEmails)): ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 24px; color: #64748b;">
                                        Nenhum e-mail cadastrado no momento.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <footer class="final">
                <img src="../img/logo-iec.png" alt="" width="150" height="100">
                <h3>Desenvolvido pela equipe de TI do Instituto Estadual do Cérebro - Paulo Niemeyer</h3>
            </footer>
        </div>
    </div>

    <script src="../js/clima.js"></script>
    <script>
        document.getElementById('buscaEmail').addEventListener('keyup', function () {
            const termo = this.value.toLowerCase();
            document.querySelectorAll('#tabelaEmails .linha-item').forEach(linha => {
                linha.style.display = linha.textContent.toLowerCase().includes(termo) ? '' : 'none';
            });
        });

        function copiarEmail(botao, email) {
            navigator.clipboard.writeText(email).then(() => {
                botao.textContent = 'Copiado!';
                botao.classList.add('copiado');
                setTimeout(() => {
                    botao.textContent = 'Copiar';
                    botao.classList.remove('copiado');
                }, 1800);
            });
        }
    </script>
</body>
</html>