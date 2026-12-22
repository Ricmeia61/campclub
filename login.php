<?php
require 'config.php';
if (usuario_atual($pdo)) redirecionar('index.php');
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
