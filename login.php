<?php
require 'config.php';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
    $q->execute([trim($_POST['email'] ?? '')]);
    $u = $q->fetch();
    if ($u && password_verify($_POST['senha'] ?? '', $u['senha_hash'])) {
        $_SESSION['usuario_id'] = $u['id'];
        $_SESSION['usuario_nome'] = $u['nome'];
        header('Location: censo.php'); exit;
    }
    $erro = 'E-mail ou senha incorretos.';
}
cabecalho('Entrar');
if ($erro) echo '<div class="erro">' . h($erro) . '</div>';
?>
<form method="post">
  <label>E-mail</label><input type="email" name="email" required>
  <label>Senha</label><input type="password" name="senha" required>
  <button>Entrar</button>
</form>
<div class="links">Primeira vez? <a href="cadastro.php">Criar cadastro</a></div>
<?php rodape();
