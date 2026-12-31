<?php
require 'config.php';
if (usuario_atual($pdo)) redirecionar('index.php');
<<<<<<< HEAD
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $q = $pdo->prepare('SELECT *, (bloqueado_ate IS NOT NULL AND bloqueado_ate > NOW()) AS bloqueado FROM usuarios WHERE email = ?');
    $q->execute([trim($_POST['email'] ?? '')]);
    $u = $q->fetch();
    if ($u && $u['bloqueado']) {
        $erro = 'Muitas tentativas erradas. Aguarde 5 minutos.';
    } elseif ($u && password_verify($_POST['senha'] ?? '', $u['senha_hash'])) {
        $pdo->prepare('UPDATE usuarios SET tentativas = 0, bloqueado_ate = NULL WHERE id = ?')->execute([$u['id']]);
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$u['id'];
        redirecionar('index.php');
    } else {
        if ($u) {
            $pdo->prepare('UPDATE usuarios SET tentativas = tentativas + 1 WHERE id = ?')->execute([$u['id']]);
            $pdo->prepare('UPDATE usuarios SET tentativas = 0, bloqueado_ate = DATE_ADD(NOW(), INTERVAL 5 MINUTE) WHERE id = ? AND tentativas >= 5')->execute([$u['id']]);
        }
        $erro = 'E-mail ou senha incorretos.';
    }
}
cabecalho('Entrar');
echo '';
if ($erro) echo '<div class="erro">' . h($erro) . '</div>';
?>
<form method="post">
  <?= csrf_campo() ?>
  <label>E-mail ou usuário</label><input name="email" required maxlength="150">
  <label>Senha</label><div class="senha"><input type="password" name="senha" id="senha" required autocomplete="current-password"><button type="button" class="sec" data-olho="senha">Mostrar</button></div>
  <button>Entrar</button>
</form>
<div class="links">Primeira vez? <a href="cadastro.php">Criar cadastro</a></div>
</div><aside class="apresenta"><h2>CAMPING CLUBE</h2><p>Águas Lindas de Goiás, GO. Acesse sua área de morador, comerciante ou administração.</p></aside></main>
<?php rodape_html();
=======
$erro = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $email = trim((string)($_POST['email'] ?? ''));
    $q = $pdo->prepare('SELECT *, (bloqueado_ate IS NOT NULL AND bloqueado_ate > NOW()) AS bloqueado FROM usuarios WHERE email = ?');
    $q->execute([$email]);
    $u = $q->fetch();
    // verifica um hash mesmo sem conta, para o tempo de resposta não revelar quem existe
    $ok = password_verify((string)($_POST['senha'] ?? ''), $u['senha_hash'] ?? '$2y$10$nU9VwCafcrZcJYGk4qUSE.H3.GVAiBpXPhLjjCIrr5h2z5iTNcFdK');
    if (!limite_ip() && $u && !$u['bloqueado'] && $ok) {
        $pdo->prepare('UPDATE usuarios SET tentativas = 0, bloqueado_ate = NULL WHERE id = ?')->execute([$u['id']]);
        session_regenerate_id(true);
        if ($u['totp_segredo']) { unset($_SESSION['uid']); $_SESSION['pre2fa'] = [(int)$u['id'], time()]; redirecionar('2fa.php'); }
        $_SESSION['uid'] = (int)$u['id'];
        redirecionar('index.php');
    }
    limite_ip(true);
    if ($u && !$u['bloqueado']) {
        $pdo->prepare('UPDATE usuarios SET tentativas = tentativas + 1 WHERE id = ?')->execute([$u['id']]);
        $pdo->prepare('UPDATE usuarios SET tentativas = 0, bloqueado_ate = DATE_ADD(NOW(), INTERVAL 5 MINUTE) WHERE id = ? AND tentativas >= 5')->execute([$u['id']]);
    }
    $erro = 'Não foi possível entrar. Confira os dados; após várias tentativas, aguarde alguns minutos.';
}
?><!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Entrar - CAMPING CLUBE</title><link rel="stylesheet" href="assets/css/login.css"></head><body>
<div class="fundo"></div>
<main>
<form method="post" id="f">
  <h1>Camping Clube</h1><p>Associação Camping Clube</p>
  <?php mostrar_flash(); if ($erro) echo '<p class="erro" role="alert">' . h($erro) . '</p>'; ?>
  <?= csrf_campo() ?>
  <label for="email">E-mail ou usuário</label><input id="email" name="email" value="<?= h($email) ?>" required maxlength="150" autocomplete="username">
  <label for="senha">Senha</label><div class="senha"><input type="password" id="senha" name="senha" required autocomplete="current-password"><button type="button" id="olho" aria-pressed="false">Mostrar</button></div>
  <button id="entrar">Entrar</button>
  <p>Primeira vez? <a href="cadastro.php">Criar cadastro</a> · <a href="contatos.php">Contatos</a></p>
</form>
</main>
<footer>@ricardinnh_o<br>Ricardo@lexandreFA - Software Engineer</footer>
<script src="assets/js/login.js"></script></body></html>
>>>>>>> 530b0f4 (Atualização completa do CampClub)
