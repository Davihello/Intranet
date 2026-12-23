<?php
require __DIR__ . '/../config.php';
date_default_timezone_set('America/Sao_Paulo');

// ---- Erros: nada técnico aparece na tela; o detalhe vai para logs/erros.log ----
// Para ver os erros na tela durante testes, acrescente  const DEBUG = true;  no config.php.
$logDir = __DIR__ . '/../logs';
if (!is_dir($logDir)) @mkdir($logDir, 0755, true);
$arqLog = $logDir . '/erros.log';
if (is_file($arqLog) && filesize($arqLog) > 2 * 1024 * 1024) @rename($arqLog, $arqLog . '.1');
error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('error_log', $arqLog);
ini_set('display_errors', (defined('DEBUG') && DEBUG) ? '1' : '0');

function erro_amigavel(string $ref): void {
  $msg = 'Ocorreu um problema inesperado. Tente novamente em instantes. Se persistir, avise o setor de TI informando o código <b>' . htmlspecialchars($ref) . '</b>.';
  if (headers_sent()) { echo '<div style="margin:16px;padding:12px;border:1px solid #e59a94;background:#fdecea;border-radius:6px">' . $msg . '</div>'; return; }
  http_response_code(500);
  header('Content-Type: text/html; charset=utf-8');
  echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="utf-8"><title>Erro</title></head><body style="font-family:Segoe UI,Arial,sans-serif;max-width:540px;margin:12vh auto;padding:0 18px;color:#1d2a22">'
     . '<h1 style="font-size:1.3rem">Não foi possível concluir a operação</h1><p>' . $msg . '</p><p><a href="index.php">Voltar ao início</a></p></body></html>';
}
set_exception_handler(function (Throwable $e) {
  $ref = strtoupper(substr(md5(uniqid('', true)), 0, 8));
  error_log("[$ref] " . get_class($e) . ': ' . $e->getMessage() . ' em ' . $e->getFile() . ':' . $e->getLine());
  if (defined('DEBUG') && DEBUG) { echo '<pre>' . htmlspecialchars((string)$e) . '</pre>'; return; }
  erro_amigavel($ref);
});
register_shutdown_function(function () {
  $e = error_get_last();
  if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true) && !(defined('DEBUG') && DEBUG)) {
    $ref = strtoupper(substr(md5(uniqid('', true)), 0, 8));
    error_log("[$ref] Erro fatal acima.");
    erro_amigavel($ref);
  }
});
ini_set('session.gc_maxlifetime', '7200');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

const STATUS = [
  'aberto'    => 'Aberto',
  'andamento' => 'Em andamento',
  'resolvido' => 'Resolvido',
  'cancelado' => 'Cancelado',
];
const PERFIL = [
  'admin'   => 'Super administrador',
  'usuario' => 'Usuário',
];

function db(): PDO {
  static $pdo;
  if (!$pdo) {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
  }
  return $pdo;
}
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf() . '">'; }
function csrf_check(): void {
  if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Sessão expirada. Recarregue a página e tente novamente.'); }
}
function redirect(string $u): void { header('Location: ' . $u); exit; }
// Endereço de um arquivo (imagem, CSS, JS) com a data de modificação: ao trocar o arquivo, o navegador (inclusive o do celular) busca a versão nova
function asset_v(string $caminho): string { return $caminho . '?v=' . (int)@filemtime(__DIR__ . '/../' . $caminho); }
// Manda para o login; se a pessoa veio do QR Code de um equipamento, volta para ele depois de entrar
function ir_para_login(): void {
  if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && basename($_SERVER['SCRIPT_NAME'] ?? '') === 'estoque_qr.php' && ctype_digit((string)($_GET['id'] ?? ''))) {
    $_SESSION['depois_login'] = 'estoque_qr.php?id=' . (int)$_GET['id'];
  }
  redirect('login.php');
}

// ---- Registro de ações em arquivo (logs/acoes.log), sem usar o banco ----
function log_acao(string $acao, string $detalhe = ''): void {
  $f = __DIR__ . '/../logs/acoes.log';
  if (is_file($f) && filesize($f) > 2 * 1024 * 1024) @rename($f, $f . '.1');
  $limpa = fn(string $s) => trim((string)preg_replace('/[\r\n|]+/', ' ', $s));
  $linha = date('Y-m-d H:i:s') . ' | ' . $limpa((string)($_SESSION['user']['usuario'] ?? '-')) . ' | ' . ($_SERVER['REMOTE_ADDR'] ?? '-')
         . ' | ' . $limpa($acao) . ($detalhe !== '' ? ' | ' . $limpa($detalhe) : '');
  @file_put_contents($f, $linha . "\n", FILE_APPEND | LOCK_EX);
}

// ---- Limite de tentativas de login por IP (arquivo): 8 erros em 15 minutos bloqueiam por 15 minutos ----
function login_atualizar(callable $fn): array {
  $fp = @fopen(__DIR__ . '/../logs/login_tentativas.json', 'c+');
  if (!$fp) return [];
  flock($fp, LOCK_EX);
  $d = json_decode((string)stream_get_contents($fp), true);
  if (!is_array($d)) $d = [];
  $limite = time() - 900;
  foreach ($d as $k => $v) { $d[$k] = array_values(array_filter((array)$v, fn($x) => $x > $limite)); if (!$d[$k]) unset($d[$k]); }
  $d = $fn($d);
  ftruncate($fp, 0); rewind($fp); fwrite($fp, json_encode($d)); fflush($fp);
  flock($fp, LOCK_UN); fclose($fp);
  return $d;
}
function login_bloqueado(string $ip): bool { $d = login_atualizar(fn($d) => $d); return count($d[$ip] ?? []) >= 8; }
function login_falha(string $ip): void { login_atualizar(function ($d) use ($ip) { $d[$ip][] = time(); return $d; }); }
function login_sucesso(string $ip): void { login_atualizar(function ($d) use ($ip) { unset($d[$ip]); return $d; }); }

// ---- Evita que uma célula do CSV seja interpretada como fórmula pelo Excel ----
function csv_seguro($v): string {
  $v = (string)$v;
  return ($v !== '' && strpbrk($v[0], "=+-@\t\r") !== false) ? "'" . $v : $v;
}

// Confere a cada requisição se o usuário ainda existe e está ativo (desativar vale na hora)
// e obriga a troca de senha quando o administrador criou/redefiniu a senha.
function require_login(): void {
  $id = (int)($_SESSION['user']['id'] ?? 0);
  if ($id) {
    // encerra a sessão após 30 minutos sem atividade
    if (time() - (int)($_SESSION['ultimo_acesso'] ?? time()) > 1800) {
      log_acao('sessão encerrada por inatividade');
      $_SESSION = [];
      flash('Sua sessão foi encerrada por inatividade. Entre novamente.', 'erro');
      ir_para_login();
    }
    $_SESSION['ultimo_acesso'] = time();
    $st = db()->prepare('SELECT usuario, nome, perfil, ativo, trocar_senha FROM usuarios WHERE id = ?');
    $st->execute([$id]);
    $u = $st->fetch();
    if ($u && $u['ativo']) {
      $_SESSION['user'] = ['id' => $id, 'usuario' => $u['usuario'], 'nome' => $u['nome'], 'perfil' => $u['perfil']];
      if ($u['trocar_senha'] && !in_array(basename($_SERVER['SCRIPT_NAME']), ['senha.php', 'aviso_ciente.php'], true)) redirect('senha.php');
      return;
    }
    $_SESSION = [];
  }
  ir_para_login();
}
function is_admin(): bool { return ($_SESSION['user']['perfil'] ?? '') === 'admin'; }
function require_admin(): void {
  require_login();
  if (!is_admin()) { http_response_code(403); exit('Acesso restrito ao super administrador.'); }
}

function flash(?string $msg = null, string $tipo = 'ok') {
  if ($msg !== null) { $_SESSION['flash'] = [$msg, $tipo]; return; }
  $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function data_br(?string $d): string { return $d ? date('d/m/Y', strtotime($d)) : '—'; }
function mes_br(string $ym): string {
  static $m = ['01'=>'Jan','02'=>'Fev','03'=>'Mar','04'=>'Abr','05'=>'Mai','06'=>'Jun','07'=>'Jul','08'=>'Ago','09'=>'Set','10'=>'Out','11'=>'Nov','12'=>'Dez'];
  return ($m[substr($ym, 5, 2)] ?? '') . '/' . substr($ym, 0, 4);
}
function brand(): void {
  if (file_exists(__DIR__ . '/../assets/img/logo.png')) {
    // A logo já traz o nome da instituição: ao lado dela fica só o nome do sistema.
    echo '<div class="brand"><img class="brand-logo" src="' . asset_v('assets/img/logo.png') . '" alt="' . h(HOSPITAL) . '"><span class="brand-sys">' . h(APP_NAME) . '</span></div>';
    return;
  }
  echo '<div class="brand"><div class="brand-txt"><span class="brand-name">' . h(HOSPITAL) . '</span><span class="brand-sub">' . h(APP_NAME) . '</span></div></div>';
}
