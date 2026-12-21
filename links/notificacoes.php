<?php
// Busca TODOS os comunicados ativos das últimas 48 horas
$listaComunicados = [];
$ultimoComunicado = null;

if (isset($pdo)) {
    $stmtAvisos = $pdo->query("
        SELECT * FROM db_comunicados 
        WHERE ativo = 1 
          AND data_criacao >= NOW() - INTERVAL 48 HOUR 
        ORDER BY id DESC
    ");
    if ($stmtAvisos) {
        $listaComunicados = $stmtAvisos->fetchAll();
        if (count($listaComunicados) > 0) {
            $ultimoComunicado = $listaComunicados[0];
        }
    }
}

// Função simples para renderizar o botão do sininho onde você quiser no HTML
function exibirBotaoNotificacoes($listaComunicados) {
    $total = count($listaComunicados);
    $badge = $total > 0 
        ? "<span id='badgeNotificacao' style='background: #e74c3c; color: #fff; font-size: 11px; font-weight: bold; padding: 1px 6px; border-radius: 10px; margin-left: 4px;'>{$total}</span>" 
        : "";

    echo "
    <button type='button' class='dev-button' onclick='abrirCentralNotificacoes()' title='Central de Notificações' style='position: relative; cursor: pointer;'>
        <i class='fa-solid fa-bell'></i> Notificações {$badge}
    </button>";
}
?>

<!-- 1. MODAL POP-UP (EXIBE APENAS O ÚLTIMO COMUNICADO) -->
<?php if ($ultimoComunicado): ?>
    <div class="popup-overlay" id="popupNotificacao" style="display: none;">
        <div class="popup-wrapper">
            <div class="popup-mascote">
                <img src="img/doutor-cerebro.png" alt="Doutor Cérebro">
            </div>

            <div class="popup-card balao-dialogo">
                <div class="balao-seta"></div>
                
                <div class="popup-conteudo">
                    <div class="popup-icone">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
        
                    <h2 class="popup-titulo">
                        <?php echo htmlspecialchars($ultimoComunicado['titulo']); ?>
                    </h2>
        
                    <p class="popup-mensagem">
                        <?php echo nl2br(htmlspecialchars($ultimoComunicado['mensagem'])); ?>
                    </p>
                    
                    <button type="button" class="btn-ciente" onclick="fecharPopupDestaque(<?php echo (int)$ultimoComunicado['id']; ?>)">
                        Entendi
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- 2. PAINEL LATERAL DE NOTIFICAÇÕES (ÚLTIMAS 48H) -->
<div id="overlayPainelNotificacoes" onclick="fecharCentralNotificacoes()" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 9998;"></div>

<aside id="painelNotificacoes" style="position: fixed; top: 0; left: -400px; width: 360px; max-width: 90vw; height: 100vh; background: #ffffff; box-shadow: 4px 0 20px rgba(0,0,0,0.25); z-index: 9999; transition: left 0.3s ease; display: flex; flex-direction: column; font-family: sans-serif;">
    <div style="background: #1b6ca8; color: #fff; padding: 18px 20px; display: flex; justify-content: space-between; align-items: center;">
        <div style="font-size: 16px; font-weight: bold;">
            <i class="fa-solid fa-bell"></i> Comunicados (Últimas 48h)
        </div>
        <button type="button" onclick="fecharCentralNotificacoes()" style="background: transparent; border: none; color: #fff; font-size: 20px; cursor: pointer;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div style="padding: 15px; overflow-y: auto; flex: 1; background: #f4f7fa;">
        <?php if (count($listaComunicados) > 0): ?>
            <?php foreach ($listaComunicados as $index => $item): ?>
                <div style="background: #fff; border-left: 4px solid <?php echo $index === 0 ? '#e67e22' : '#1b6ca8'; ?>; border-radius: 8px; padding: 14px; margin-bottom: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); text-align: left;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <strong style="color: #1e293b; font-size: 15px;">
                            <?php echo htmlspecialchars($item['titulo']); ?>
                        </strong>
                        <?php if ($index === 0): ?>
                            <span style="background: #fef3c7; color: #d97706; font-size: 10px; font-weight: bold; padding: 2px 6px; border-radius: 4px;">NOVO</span>
                        <?php endif; ?>
                    </div>
                    <p style="color: #475569; font-size: 13.5px; line-height: 1.5; margin: 8px 0;">
                        <?php echo nl2br(htmlspecialchars($item['mensagem'])); ?>
                    </p>
                    <div style="font-size: 11px; color: #94a3b8; margin-top: 8px;">
                        <i class="fa-regular fa-clock"></i> <?php echo date('d/m/Y \à\s H:i', strtotime($item['data_criacao'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align: center; color: #64748b; padding: 40px 15px;">
                <i class="fa-regular fa-bell-slash" style="font-size: 32px; margin-bottom: 10px; opacity: 0.6;"></i>
                <p style="font-size: 14px;">Nenhum comunicado publicado nas últimas 48 horas.</p>
            </div>
        <?php endif; ?>
    </div>
</aside>

<script>
    const ultimoComunicadoId = <?php echo $ultimoComunicado ? (int)$ultimoComunicado['id'] : 'null'; ?>;
    const chaveUltimoLido = 'intranet_aviso_lido_' + ultimoComunicadoId;

    window.addEventListener('DOMContentLoaded', () => {
        const popup = document.getElementById("popupNotificacao");
        if (popup && ultimoComunicadoId) {
            if (localStorage.getItem(chaveUltimoLido) !== 'true') {
                popup.style.display = "flex";
            }
        }
    });

    function fecharPopupDestaque(id) {
        localStorage.setItem('intranet_aviso_lido_' + id, 'true');
        const popup = document.getElementById("popupNotificacao");
        if (popup) popup.style.display = "none";
    }

    function abrirCentralNotificacoes() {
        document.getElementById("overlayPainelNotificacoes").style.display = "block";
        document.getElementById("painelNotificacoes").style.left = "0";
    }

    function fecharCentralNotificacoes() {
        document.getElementById("overlayPainelNotificacoes").style.display = "none";
        document.getElementById("painelNotificacoes").style.left = "-400px";
    }

    window.addEventListener('keydown', (e) => {
        if (e.ctrlKey && e.key === 'F5' && ultimoComunicadoId) {
            localStorage.removeItem(chaveUltimoLido);
        }
    });
</script>