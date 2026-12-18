<?php
require 'config.php';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tel = preg_replace('/\D/', '', $_POST['telefone'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($tel) < 10 || strlen($senha) < 6) {
        $erro = 'Preencha tudo corretamente (senha com no mínimo 6 caracteres).';
    } else {
        $q = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $q->execute([$email]);
        if ($q->fetch()) {
            $erro = 'Este e-mail já está cadastrado.';
        } else {
            $ins = $pdo->prepare('INSERT INTO usuarios (nome,email,telefone,senha_hash) VALUES (?,?,?,?)');
            $ins->execute([$nome, $email, $tel, password_hash($senha, PASSWORD_DEFAULT)]);
            $_SESSION['usuario_id'] = $pdo->lastInsertId();
            $_SESSION['usuario_nome'] = $nome;
            header('Location: censo.php'); exit;
        }
    }
}
cabecalho('Criar cadastro');
if ($erro) echo '<div class="erro">' . h($erro) . '</div>';
?>
<form method="post">
  <label>Nome</label><input name="nome" required value="<?= h($_POST['nome'] ?? '') ?>">
  <label>E-mail</label><input type="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>">
  <label>Telefone (com DDD)</label><input name="telefone" id="telefone" placeholder="(61) 99999-9999" required value="<?= h($_POST['telefone'] ?? '') ?>">
  <label>Senha</label><input type="password" name="senha" minlength="6" required>
  <button>Cadastrar</button>
</form>
<div class="links">Já tem conta? <a href="login.php">Entrar</a></div>
<script>
// máscara simples de telefone
document.getElementById('telefone').addEventListener('input', e => {
  let v = e.target.value.replace(/\D/g, '').slice(0, 11);
  if (v.length > 6) v = v.replace(/^(\d{2})(\d{4,5})(\d{0,4}).*/, '($1) $2-$3');
  else if (v.length > 2) v = v.replace(/^(\d{2})(\d*)/, '($1) $2');
  e.target.value = v;
});
</script>
<?php rodape();
