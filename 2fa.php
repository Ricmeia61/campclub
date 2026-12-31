<?php
require 'config.php'; require 'totp.php';
$erro = '';
if (isset($_SESSION['pre2fa']) && empty($_SESSION['uid'])) { // etapa do login
    [$id, $quando] = $_SESSION['pre2fa'];
    if (time() - $quando > 300) { unset($_SESSION['pre2fa']); redirecionar('login.php'); }
    $q = $pdo->prepare('SELECT * FROM usuarios WHERE id = ? AND (bloqueado_ate IS NULL OR bloqueado_ate < NOW())'); $q->execute([$id]); $u = $q->fetch();
    if (!$u) redirecionar('login.php');
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_verificar();
        $c = strtolower(preg_replace('/\s/', '', (string)($_POST['codigo'] ?? '')));
        $passo = totp_passo($u['totp_segredo'], $c, $u['totp_ultimo']);
        $rec = json_decode($u['totp_codigos'] ?? '[]', true); $i = array_search(hash('sha256', $c), $rec, true);
        if (!limite_ip() && ($passo || $i !== false)) {
            if ($i !== false) array_splice($rec, $i, 1);
            $pdo->prepare('UPDATE usuarios SET totp_ultimo = ?, totp_codigos = ?, tentativas = 0 WHERE id = ?')->execute([$passo ?: $u['totp_ultimo'], json_encode($rec), $id]);
            unset($_SESSION['pre2fa']); session_regenerate_id(true); $_SESSION['uid'] = $id; redirecionar('index.php');
        }
        limite_ip(true);
        $pdo->prepare('UPDATE usuarios SET bloqueado_ate = IF(tentativas >= 4, DATE_ADD(NOW(), INTERVAL 5 MINUTE), NULL), tentativas = IF(tentativas >= 4, 0, tentativas + 1) WHERE id = ?')->execute([$id]);
        $erro = 'Código inválido.';
    }
    cabecalho('Verificação em duas etapas');
    if ($erro) echo '<div class="erro">' . h($erro) . '</div>';
    echo '<form method="post">' . csrf_campo() . '<label>Código do aplicativo ou de recuperação<input name="codigo" required autocomplete="one-time-code"></label><button>Confirmar</button></form>';
    rodape(); exit;
}
$u = exigir_login($pdo); $codigos = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    if (!password_verify((string)($_POST['senha'] ?? ''), $u['senha_hash'])) $erro = 'Senha incorreta.';
    elseif ($u['totp_segredo']) {
        $pdo->prepare('UPDATE usuarios SET totp_segredo = NULL, totp_codigos = NULL WHERE id = ?')->execute([$u['id']]);
        flash('ok', 'Verificação em duas etapas desativada.'); redirecionar('2fa.php');
    } elseif (totp_passo($_SESSION['totp'] ?? 'A', trim((string)($_POST['codigo'] ?? '')), 0)) {
        for ($i = 0; $i < 8; $i++) $codigos[] = bin2hex(random_bytes(5));
        $pdo->prepare('UPDATE usuarios SET totp_segredo = ?, totp_codigos = ? WHERE id = ?')->execute([$_SESSION['totp'], json_encode(array_map(fn($c) => hash('sha256', $c), $codigos)), $u['id']]);
        unset($_SESSION['totp']);
    } else $erro = 'Código inválido. Confira o relógio do celular.';
}
cabecalho('Verificação em duas etapas', $u);
if ($erro) echo '<div class="erro">' . h($erro) . '</div>';
if ($codigos) echo '<div class="ok">Ativada. Guarde estes códigos de recuperação, eles aparecem só agora:<br>' . implode('<br>', $codigos) . '</div>';
else {
    echo '<form method="post">' . csrf_campo();
    if (!$u['totp_segredo']) { $_SESSION['totp'] ??= totp_novo(); echo '<p>No aplicativo autenticador, escolha inserir chave manualmente:<br><b>' . $_SESSION['totp'] . '</b></p><label>Código de 6 dígitos<input name="codigo" required inputmode="numeric"></label>'; }
    echo '<label>Sua senha atual<input type="password" name="senha" required></label><button>' . ($u['totp_segredo'] ? 'Desativar' : 'Ativar') . '</button></form>';
}
rodape();
