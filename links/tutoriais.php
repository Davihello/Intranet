<?php
 dirname(__DIR__) . '/db/conexao.php';

$categorias = $pdo->query("SELECT * FROM db_tutoriais_categorias ORDER BY ordem ASC, id ASC")->fetchAll();
$catSlug = trim($_GET['cat'] ?? '');
$busca = trim($_GET['q'] ?? '');

$sqlTut = "SELECT t.*, c.nome AS categoria_nome, c.slug AS categoria_slug
           FROM db_tutoriais t
           INNER JOIN db_tutoriais_categorias c ON c.id = t.categoria_id
           WHERE 1=1";
$params = [];

if ($catSlug !== '' && $catSlug !== 'todos') {
    $sqlTut .= " AND c.slug = :slug";
    $params[':slug'] = $catSlug;
}
if ($busca !== '') {
    $sqlTut .= " AND (t.titulo LIKE :q OR t.subtitulo LIKE :q OR c.nome LIKE :q)";
    $params[':q'] = '%' . $busca . '%';
}
$sqlTut .= " ORDER BY t.ordem ASC, t.id ASC";

$stmtTut = $pdo->prepare($sqlTut);
$stmtTut->execute($params);
$tutoriais = $stmtTut->fetchAll();

$tutorialId = (int)($_GET['id'] ?? ($tutoriais[0]['id'] ?? 0));
$tutorialAtual = null;
foreach ($tutoriais as $t) {
    if ((int)$t['id'] === $tutorialId) {
        $tutorialAtual = $t;
        break;
    }
}
if (!$tutorialAtual && $tutoriais) {
    $tutorialAtual = $tutoriais[0];
    $tutorialId = (int)$tutorialAtual['id'];
}

$passos = [];
if ($tutorialId > 0) {
    $stmtPassos = $pdo->prepare("SELECT * FROM db_tutoriais_passos WHERE tutorial_id = :id ORDER BY numero_passo ASC, id ASC");
    $stmtPassos->execute([':id' => $tutorialId]);
    $passos = $stmtPassos->fetchAll();
}

$relacionadosStmt = $pdo->prepare("SELECT id, titulo FROM db_tutoriais WHERE id <> :id ORDER BY ordem ASC LIMIT 4");
$relacionadosStmt->execute([':id' => $tutorialId]);
$relacionados = $relacionadosStmt->fetchAll();

$passosJson = array_map(function ($p) {
    $topicos = array_values(array_filter(array_map('trim', explode("\n", (string)($p['topicos'] ?? '')))));
    $img = !empty($p['imagem']) ? '../img/tutoriais/' . basename($p['imagem']) : '';
    return [
        'numero'    => (int)$p['numero_passo'],
        'titulo'    => $p['titulo'],
        'descricao' => $p['descricao'],
        'topicos'   => $topicos,
        'alerta'    => $p['alerta'] ?? '',
        'imagem'    => $img,
    ];
}, $passos);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Central de Tutoriais - Intranet IECPN</title>
    <link rel="icon" type="image/png" href="../img/img-cerebro.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/widget-clima.css">
    <link rel="stylesheet" href="../css/tutoriais.css">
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
                    <h1>TUTORIAIS</h1>
                    <p>Guias práticos e padronizados da Intranet</p>
                </section>
                <section class="atalhos">
                    <div class="cards">
                        <a href="../index.php"><div class="card"><span>Voltar ao Início</span></div></a>
                    </div>
                </section>
            </main>
        </div>

        <div class="coluna-rolavel">
            <div class="tut-wrap">
                <nav class="tut-breadcrumb">
                    <a href="../index.php">Início</a> /
                    <a href="tutoriais.php">Tutoriais</a>
                    <?php if ($tutorialAtual): ?>
                        / <span><?php echo htmlspecialchars($tutorialAtual['titulo']); ?></span>
                    <?php endif; ?>
                </nav>

                <div class="tut-topbar">
                    <h1>Central de Tutoriais e Manuais</h1>
                    <form method="GET" class="tut-busca">
                        <?php if ($catSlug !== ''): ?>
                            <input type="hidden" name="cat" value="<?php echo htmlspecialchars($catSlug); ?>">
                        <?php endif; ?>
                        <input type="text" name="q" value="<?php echo htmlspecialchars($busca); ?>" placeholder="Buscar tutorial, sistema ou palavra-chave...">
                    </form>
                </div>

                <div class="tut-cats">
                    <a href="tutoriais.php" class="tut-cat-pill <?php echo ($catSlug === '' || $catSlug === 'todos') ? 'ativo' : ''; ?>">Todos</a>
                    <?php foreach ($categorias as $cat): ?>
                        <a href="?cat=<?php echo urlencode($cat['slug']); ?>" class="tut-cat-pill <?php echo $catSlug === $cat['slug'] ? 'ativo' : ''; ?>">
                            <?php echo htmlspecialchars($cat['nome']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <?php if (!$tutorialAtual): ?>
                    <div class="tut-palco">
                        <p>Nenhum tutorial encontrado. Cadastre conteúdos em <strong>Gerenciar Tutoriais</strong> no painel.</p>
                    </div>
                <?php else: ?>
                    <div class="tut-main-grid">
                        <section class="tut-palco">
                            <div class="tut-cabecalho-doc">
                                <h2>Tutorial: <?php echo htmlspecialchars($tutorialAtual['titulo']); ?><?php if ($tutorialAtual['subtitulo']): ?> — <?php echo htmlspecialchars($tutorialAtual['subtitulo']); ?><?php endif; ?></h2>
                            </div>

                            <div class="tut-stepper" id="tutStepper"></div>

                            <div class="tut-passo-grid">
                                <div class="tut-midia-box" id="tutMidiaBox">
                                    <img id="tutImg" src="" alt="">
                                    <button type="button" class="tut-zoom-btn" id="tutZoomBtn">Ampliar imagem</button>
                                </div>
                                <div class="tut-passo-info">
                                    <span class="tut-kicker" id="tutKicker"></span>
                                    <h3 id="tutPassoTitulo"></h3>
                                    <p id="tutPassoDesc"></p>

                                    <?php if (!empty($tutorialAtual['url_acao'])): ?>
                                        <a class="tut-btn-acao" href="<?php echo htmlspecialchars($tutorialAtual['url_acao']); ?>" target="_blank" rel="noopener noreferrer">
                                            <?php echo htmlspecialchars($tutorialAtual['texto_acao'] ?: 'Abrir em Nova Guia'); ?>
                                        </a>
                                    <?php endif; ?>

                                    <ul class="tut-topicos" id="tutTopicos"></ul>
                                    <div class="tut-alerta" id="tutAlerta" style="display:none;"></div>
                                </div>
                            </div>

                            <div class="tut-nav-passos">
                                <button type="button" class="tut-btn-nav" id="btnAnterior">← Voltar</button>
                                <span id="tutContador"></span>
                                <button type="button" class="tut-btn-nav primario" id="btnProximo">Próximo Passo →</button>
                            </div>

                            <div class="tut-rodape-passo">
                                <div>
                                    Este tutorial foi útil?
                                    <button type="button" class="tut-btn-nav" data-util="sim">Sim</button>
                                    <button type="button" class="tut-btn-nav" data-util="nao">Não</button>
                                    <span id="msgUtil"></span>
                                </div>
                                <?php if (!empty($tutorialAtual['info_video'])): ?>
                                    <span>Versão em Vídeo (<?php echo htmlspecialchars($tutorialAtual['info_video']); ?>)</span>
                                <?php endif; ?>
                            </div>
                        </section>

                        <aside class="tut-side">
                            <div class="tut-box">
                                <h4>Índice deste Tutorial</h4>
                                <div id="tutIndice"></div>
                            </div>

                            <div class="tut-box">
                                <h4>Tutoriais Relacionados</h4>
                                <div class="tut-rel-grid">
                                    <?php foreach ($relacionados as $rel): ?>
                                        <a class="tut-rel-card" href="?id=<?php echo (int)$rel['id']; ?>">
                                            <?php echo htmlspecialchars($rel['titulo']); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="tut-box tut-suporte">
                                <div>
                                    <strong>Dúvidas ou Suporte?</strong><br>
                                    <span><?php echo htmlspecialchars($tutorialAtual['suporte_texto'] ?: 'Suporte de TI - Ramal: 2040'); ?></span>
                                </div>
                            </div>
                        </aside>
                    </div>
                <?php endif; ?>
            </div>

            <footer class="final">
                <img src="../img/logo-iec.png" alt="" width="150" height="100">
                <h3>Desenvolvido pela equipe de TI do Instituto Estadual do Cérebro - Paulo Niemeyer</h3>
            </footer>
        </div>
    </div>

    <div class="tut-lightbox" id="tutLightbox" onclick="this.classList.remove('aberto')">
        <img id="tutLightboxImg" src="" alt="">
    </div>

    <script src="../js/clima.js"></script>
    <script>
    (function () {
        const passos = <?php echo json_encode($passosJson, JSON_UNESCAPED_UNICODE); ?>;
        if (!passos.length) return;

        const tutId = <?php echo (int)$tutorialId; ?>;
        let atual = 0;

        const stepperEl = document.getElementById('tutStepper');
        const indiceEl  = document.getElementById('tutIndice');
        const imgEl     = document.getElementById('tutImg');
        const boxImgEl  = document.getElementById('tutMidiaBox');
        const kickerEl  = document.getElementById('tutKicker');
        const tituloEl  = document.getElementById('tutPassoTitulo');
        const descEl    = document.getElementById('tutPassoDesc');
        const topicosEl = document.getElementById('tutTopicos');
        const alertaEl  = document.getElementById('tutAlerta');
        const contEl    = document.getElementById('tutContador');
        const btnAnt    = document.getElementById('btnAnterior');
        const btnProx   = document.getElementById('btnProximo');

        function render() {
            const p = passos[atual];
            kickerEl.textContent = `Passo ${atual + 1} de ${passos.length}`;
            tituloEl.textContent = p.titulo;
            descEl.textContent = p.descricao;
            contEl.textContent = `${atual + 1} de ${passos.length}`;

            if (p.imagem) {
                boxImgEl.style.display = 'flex';
                imgEl.src = p.imagem;
                imgEl.alt = p.titulo;
            } else {
                boxImgEl.style.display = 'none';
            }

            topicosEl.innerHTML = p.topicos.map(t => `<li>${t.replace(/</g, '&lt;')}</li>`).join('');
            if (p.alerta) {
                alertaEl.style.display = 'block';
                alertaEl.textContent = `Importante: ${p.alerta}`;
            } else {
                alertaEl.style.display = 'none';
            }

            btnAnt.disabled = atual === 0;
            btnProx.textContent = atual < passos.length - 1
                ? `Próximo Passo: ${passos[atual + 1].titulo} →`
                : 'Concluído ✓';

            stepperEl.innerHTML = passos.map((item, i) => `
                <button type="button" class="tut-step-btn ${i === atual ? 'ativo' : ''}" data-i="${i}">
                    <span class="tut-step-num">${i + 1}</span>
                    <span>Passo ${i + 1}: ${item.titulo.replace(/</g, '&lt;')}${i === atual ? ' (Ativo)' : ''}</span>
                </button>
            `).join('');

            indiceEl.innerHTML = passos.map((item, i) => `
                <button type="button" class="tut-indice-item ${i === atual ? 'ativo' : ''}" data-i="${i}">
                    <span>${i <= atual ? '✓' : (i + 1)}</span>
                    <span>${item.titulo.replace(/</g, '&lt;')}</span>
                </button>
            `).join('');

            document.querySelectorAll('[data-i]').forEach(el => {
                el.addEventListener('click', () => { atual = Number(el.dataset.i); render(); });
            });
        }

        btnAnt.addEventListener('click', () => { if (atual > 0) { atual--; render(); } });
        btnProx.addEventListener('click', () => { if (atual < passos.length - 1) { atual++; render(); } });

        document.getElementById('tutZoomBtn')?.addEventListener('click', () => {
            if (!passos[atual].imagem) return;
            document.getElementById('tutLightboxImg').src = passos[atual].imagem;
            document.getElementById('tutLightbox').classList.add('aberto');
        });

        const msgUtil = document.getElementById('msgUtil');
        const salvo = localStorage.getItem('tut_util_' + tutId);
        if (salvo && msgUtil) msgUtil.textContent = ` (Registrado: ${salvo})`;
        document.querySelectorAll('[data-util]').forEach(btn => {
            btn.addEventListener('click', () => {
                localStorage.setItem('tut_util_' + tutId, btn.dataset.util);
                if (msgUtil) msgUtil.textContent = ` (Registrado: ${btn.dataset.util})`;
            });
        });

        render();
    })();
    </script>
</body>
</html>