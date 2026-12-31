<?php
session_start();

if (!isset($_SESSION['usuario']) || ($_SESSION['perfil'] ?? '') !== 'admin') {
    echo "<script>alert('Acesso restrito!'); window.location.href = '../painel.php';</script>";
    exit();
}
require_once 'registrar_log.php';
require_once 'conexao.php';

$uploadDir = dirname(__DIR__) . '/img/tutoriais/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0775, true);
}

function slugify(string $txt): string {
    $txt = strtolower(trim(iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $txt) ?: $txt));
    $txt = preg_replace('/[^a-z0-9]+/', '-', $txt);
    return trim($txt, '-') ?: 'categoria';
}

function uploadPassoImg(array $file, string $dir): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Erro no upload da imagem.');
    if ($file['size'] > 3 * 1024 * 1024) throw new RuntimeException('Imagem excede 3 MB.');

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $map = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($map[$mime])) throw new RuntimeException('Use JPG, PNG ou WEBP.');

    $nome = 'passo_' . bin2hex(random_bytes(8)) . '.' . $map[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . $nome)) {
        throw new RuntimeException('Falha ao mover imagem.');
    }
    return $nome;
}

$erro = '';
$tutSelecionado = (int)($_GET['tut'] ?? ($_POST['tutorial_id'] ?? 0));

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $acao = $_POST['acao'] ?? '';

        if ($acao === 'add_cat') {
            $nome = trim($_POST['nome'] ?? '');
            if ($nome !== '') {
                $stmt = $pdo->prepare("INSERT IGNORE INTO db_tutoriais_categorias (nome, slug, ordem) VALUES (:n, :s, :o)");
                $stmt->execute([':n' => $nome, ':s' => slugify($nome) . '-' . time(), ':o' => (int)($_POST['ordem'] ?? 0)]);
            }
            header("Location: gerenciar_tutoriais.php?msg=ok");
            exit();
        }

        if ($acao === 'add_tut') {
            $stmt = $pdo->prepare("INSERT INTO db_tutoriais (categoria_id, titulo, subtitulo, url_acao, texto_acao, info_video, suporte_texto, ordem)
                                   VALUES (:cid, :t, :s, :u, :ta, :v, :sup, :o)");
            $stmt->execute([
                ':cid' => (int)$_POST['categoria_id'],
                ':t'   => trim($_POST['titulo']),
                ':s'   => trim($_POST['subtitulo'] ?? ''),
                ':u'   => trim($_POST['url_acao'] ?? ''),
                ':ta'  => trim($_POST['texto_acao'] ?? 'Abrir em Nova Guia'),
                ':v'   => trim($_POST['info_video'] ?? ''),
                ':sup' => trim($_POST['suporte_texto'] ?? 'Suporte de TI - Ramal: 2040 / WhatsApp TI'),
                ':o'   => (int)($_POST['ordem'] ?? 0),
            ]);
            $novoId = (int)$pdo->lastInsertId();
            header("Location: gerenciar_tutoriais.php?tut={$novoId}&msg=ok");
            exit();
        }

        if ($acao === 'add_passo') {
            $tid = (int)$_POST['tutorial_id'];
            $img = uploadPassoImg($_FILES['imagem'] ?? [], $uploadDir);
            $stmt = $pdo->prepare("INSERT INTO db_tutoriais_passos (tutorial_id, numero_passo, titulo, descricao, topicos, alerta, imagem)
                                   VALUES (:tid, :num, :t, :d, :top, :al, :img)");
            $stmt->execute([
                ':tid' => $tid,
                ':num' => (int)($_POST['numero_passo'] ?? 1),
                ':t'   => trim($_POST['titulo']),
                ':d'   => trim($_POST['descricao']),
                ':top' => trim($_POST['topicos'] ?? ''),
                ':al'  => trim($_POST['alerta'] ?? ''),
                ':img' => $img,
            ]);
            header("Location: gerenciar_tutoriais.php?tut={$tid}&msg=ok");
            exit();
        }
    }

    if (isset($_GET['del_passo'])) {
        $pid = (int)$_GET['del_passo'];
        $stmt = $pdo->prepare("SELECT imagem, tutorial_id FROM db_tutoriais_passos WHERE id = :id");
        $stmt->execute([':id' => $pid]);
        $row = $stmt->fetch();
        if ($row) {
            if ($row['imagem'] && is_file($uploadDir . basename($row['imagem']))) @unlink($uploadDir . basename($row['imagem']));
            $pdo->prepare("DELETE FROM db_tutoriais_passos WHERE id = :id")->execute([':id' => $pid]);
            header("Location: gerenciar_tutoriais.php?tut=" . (int)$row['tutorial_id'] . "&msg=ok");
            exit();
        }
    }
} catch (Throwable $e) {
    $erro = $e->getMessage();
}

$categorias = $pdo->query("SELECT * FROM db_tutoriais_categorias ORDER BY ordem ASC, nome ASC")->fetchAll();
$tutoriais  = $pdo->query("SELECT t.*, c.nome AS cat_nome FROM db_tutoriais t JOIN db_tutoriais_categorias c ON c.id = t.categoria_id ORDER BY t.ordem ASC, t.id DESC")->fetchAll();
if (!$tutSelecionado && $tutoriais) $tutSelecionado = (int)$tutoriais[0]['id'];

$passos = [];
if ($tutSelecionado) {
    $st = $pdo->prepare("SELECT * FROM db_tutoriais_passos WHERE tutorial_id = :id ORDER BY numero_passo ASC, id ASC");
    $st->execute([':id' => $tutSelecionado]);
    $passos = $st->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Tutoriais - Admin</title>
    <link rel="stylesheet" href="../css/cadastro.css">
    <link rel="stylesheet" href="../css/gerenciar_usuarios.css">
    <style>
        .admin-wrap { max-width: 1080px; margin: 24px auto; padding: 0 16px; }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; }
        .campo { text-align: left; }
        .campo label { display: block; font-size: 13px; margin-bottom: 4px; }
        .campo input, .campo select, .campo textarea { width: 100%; padding: 9px 11px; border-radius: 8px; border: 1px solid #cbd5e1; color: #0f172a; }
        .tab-adm { width: 100%; border-collapse: collapse; background: #fff; color: #0f172a; margin-top: 12px; }
        .tab-adm th, .tab-adm td { padding: 9px; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 13px; }
    </style>
</head>
<body>
    <header class="header-simples">
        <div class="user-log-info">
            <div>Gerenciador de Tutoriais</div>
            <div>Admin: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></div>
        </div>
    </header>

    <main class="admin-wrap">
        <div style="display:flex; justify-content:space-between; margin-bottom:14px;">
            <a href="../painel.php" class="btn-voltar">← Voltar ao Painel</a>
            <a href="../links/tutoriais.php<?php echo $tutSelecionado ? '?id=' . $tutSelecionado : ''; ?>" target="_blank" class="btn-voltar" style="background:#0284c7;color:#fff;">Ver Central Pública ↗</a>
        </div>

        <?php if ($erro): ?><div class="alerta" style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:14px;"><?php echo htmlspecialchars($erro); ?></div><?php endif; ?>
        <?php if (isset($_GET['msg'])): ?><div class="alerta alerta-sucesso" style="margin-bottom:14px;">Salvo com sucesso.</div><?php endif; ?>

        <div class="card-secao" style="max-width:100%;margin-bottom:20px;">
            <h2 class="card-titulo">1. Nova Categoria (Filtros em Pílula)</h2>
            <form method="POST" class="grid-2">
                <input type="hidden" name="acao" value="add_cat">
                <div class="campo"><label>Nome</label><input type="text" name="nome" placeholder="Ex: Redes & Wi-Fi" required></div>
                <div class="campo"><label>Ordem</label><input type="number" name="ordem" value="1"></div>
                <div class="campo" style="display:flex;align-items:flex-end;"><button class="btn-salvar" style="margin:0;">Adicionar Categoria</button></div>
            </form>
        </div>

        <div class="card-secao" style="max-width:100%;margin-bottom:20px;">
            <h2 class="card-titulo">2. Novo Tutorial</h2>
            <form method="POST" class="grid-2">
                <input type="hidden" name="acao" value="add_tut">
                <div class="campo">
                    <label>Categoria</label>
                    <select name="categoria_id" required>
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['nome']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo"><label>Título</label><input type="text" name="titulo" placeholder="Cadastro no GLPI" required></div>
                <div class="campo"><label>Subtítulo</label><input type="text" name="subtitulo" placeholder="Passo a passo para abrir chamados"></div>
                <div class="campo"><label>Link do Botão (opcional)</label><input type="text" name="url_acao" placeholder="http://10.42.112.2/glpi/index.php"></div>
                <div class="campo"><label>Texto do Botão</label><input type="text" name="texto_acao" value="Abrir em Nova Guia"></div>
                <div class="campo"><label>Duração Vídeo (opcional)</label><input type="text" name="info_video" placeholder="1:30 min"></div>
                <div class="campo" style="grid-column:1/-1;"><label>Texto de Suporte</label><input type="text" name="suporte_texto" value="Suporte de TI - Ramal: 7933"></div>
                <div class="campo" style="grid-column:1/-1;"><button class="btn-salvar">Criar Tutorial</button></div>
            </form>
        </div>

        <div class="card-secao" style="max-width:100%;">
            <h2 class="card-titulo">3. Passos do Tutorial</h2>
            <form method="GET" style="margin-bottom:14px;">
                <label>Selecionar Tutorial: </label>
                <select name="tut" onchange="this.form.submit()" style="padding:8px;border-radius:8px;color:#0f172a;">
                    <?php foreach ($tutoriais as $t): ?>
                        <option value="<?php echo (int)$t['id']; ?>" <?php echo (int)$t['id'] === $tutSelecionado ? 'selected' : ''; ?>>
                            [<?php echo htmlspecialchars($t['cat_nome']); ?>] <?php echo htmlspecialchars($t['titulo']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <?php if ($tutSelecionado): ?>
            <form method="POST" enctype="multipart/form-data" class="grid-2">
                <input type="hidden" name="acao" value="add_passo">
                <input type="hidden" name="tutorial_id" value="<?php echo $tutSelecionado; ?>">
                <div class="campo"><label>Nº do Passo</label><input type="number" name="numero_passo" value="<?php echo count($passos) + 1; ?>" required></div>
                <div class="campo"><label>Título do Passo</label><input type="text" name="titulo" placeholder="Criar novo login" required></div>
                <div class="campo"><label>Imagem (JPG/PNG/WEBP, máx 3 MB)</label><input type="file" name="imagem" accept="image/jpeg,image/png,image/webp"></div>
                <div class="campo"><label>Alerta / Importante</label><input type="text" name="alerta" placeholder="Use seu e-mail institucional"></div>
                <div class="campo" style="grid-column:1/-1;"><label>Descrição</label><textarea name="descricao" rows="2" required></textarea></div>
                <div class="campo" style="grid-column:1/-1;"><label>Tópicos (1 por linha)</label><textarea name="topicos" rows="3" placeholder="Use seu CPF para identificação&#10;Insira um e-mail válido"></textarea></div>
                <div class="campo" style="grid-column:1/-1;"><button class="btn-salvar">Adicionar Passo</button></div>
            </form>

            <table class="tab-adm">
                <thead><tr><th>#</th><th>Título</th><th>Imagem</th><th>Ação</th></tr></thead>
                <tbody>
                    <?php foreach ($passos as $p): ?>
                    <tr>
                        <td><?php echo (int)$p['numero_passo']; ?></td>
                        <td><?php echo htmlspecialchars($p['titulo']); ?></td>
                        <td><?php echo $p['imagem'] ? htmlspecialchars($p['imagem']) : '—'; ?></td>
                        <td><a href="?tut=<?php echo $tutSelecionado; ?>&del_passo=<?php echo (int)$p['id']; ?>" onclick="return confirm('Excluir passo?')">Excluir</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>