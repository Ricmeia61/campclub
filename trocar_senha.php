<?php
require 'config.php';
$u = exigir_login($pdo);
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $s = $_POST['senha'] ?? '';
    if (($m = validar_senha($s))) $erro = $m;
    elseif ($s !== ($_POST['senha2'] ?? '')) $erro = 'As senhas não conferem.';
    else {
        $pdo->prepare('UPDATE usuarios SET senha_hash = ?, trocar_senha = 0 WHERE id = ?')->execute([password_hash($s, PASSWORD_DEFAULT), $u['id']]);
        flash('ok', 'Senha alterada.');
        redirecionar('index.php');
    }
}
cabecalho($u['trocar_senha'] ? 'Defina uma nova senha' : 'Trocar senha', $u);
if ($u['trocar_senha']) echo '<div class="aviso">Por segurança, troque a senha inicial antes de continuar.</div>';
if ($erro) echo '<div class="erro">' . h($erro) . '</div>';
?>
<form method="post">
  <?= csrf_campo() ?>
  <label>Nova senha (mín. 6, com 1 caractere especial)</label><input type="password" name="senha" required>
  <label>Repita a nova senha</label><input type="password" name="senha2" required>
  <button>Salvar</button>
</form>
<?php rodape();
