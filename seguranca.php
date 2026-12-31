<?php // Cabeçalhos, sessão e limite de tentativas por IP
define('NONCE', base64_encode(random_bytes(16)));
$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
header_remove('X-Powered-By');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-" . NONCE . "' https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self' data: https:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
if ($https) header('Strict-Transport-Security: max-age=31536000');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $https, 'path' => '/']);
session_start();
// expira após 30 minutos parado
if (!empty($_SESSION['uid']) && time() - ($_SESSION['visto'] ?? time()) > 1800) { $_SESSION = []; session_regenerate_id(true); }
$_SESSION['visto'] = time();

// até 20 falhas por IP em 15 min (cobre quem testa várias contas)
function limite_ip($falhou = false) {
    $f = fopen(sys_get_temp_dir() . '/cc_' . hash('sha256', __DIR__ . ($_SERVER['REMOTE_ADDR'] ?? '')), 'c+');
    flock($f, LOCK_EX);
    $l = array_filter(json_decode(stream_get_contents($f), true) ?: [], fn($t) => $t > time() - 900);
    if ($falhou) $l[] = time();
    ftruncate($f, 0); rewind($f); fwrite($f, json_encode(array_values($l))); fclose($f);
    return count($l) >= 20;
}
