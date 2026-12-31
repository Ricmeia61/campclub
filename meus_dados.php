<?php
require 'config.php';
$u = exigir_login($pdo);
if ($u['perfil'] === 'adm') redirecionar('trocar_senha.php');
$erro = ''; $secao = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $secao = $_POST['acao'] ?? '';
    if ($secao === 'dados') {
        $nome = trim($_POST['nome'] ?? ''); $idade = ler_idade($_POST['idade'] ?? ''); $email = trim($_POST['email'] ?? ''); $tel = normalizar_tel($_POST['telefone'] ?? '');
        if ($nome === '' || mb_strlen($nome) > 120) $erro = 'Informe seu nome.';
        elseif ($idade === null) $erro = 'Informe sua idade (de 12 a 120 anos).';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $erro = 'E-mail inválido.';
        elseif (strlen($tel) < 10 || strlen($tel) > 11) $erro = 'Telefone inválido (use DDD + número).';
        else {
            try {
                $pdo->prepare('UPDATE usuarios SET nome=?, idade=?, email=?, telefone=? WHERE id=?')->execute([$nome, $idade, $email, $tel, $u['id']]);
                flash('ok', 'Dados pessoais salvos.'); redirecionar('meus_dados.php');
            } catch (PDOException $e) { $erro = erro_duplicado($e) ?? 'Erro ao salvar.'; }
        }
    } elseif ($secao === 'moradia' && $u['perfil'] === 'morador') {
        [$d, $erro] = ler_censo($_POST);
        if (!$erro) { salvar_censo($pdo, $u['id'], $d); flash('ok', 'Dados da moradia salvos.'); redirecionar('meus_dados.php'); }
    } elseif ($secao === 'senha') {
        $atual = $_POST['atual'] ?? ''; $nova = $_POST['nova'] ?? '';
        if (!password_verify($atual, $u['senha_hash'])) $erro = 'A senha atual está incorreta.';
        elseif (($m = validar_senha($nova))) $erro = $m;
        elseif ($nova !== ($_POST['nova2'] ?? '')) $erro = 'As senhas novas não conferem.';
        else {
            $pdo->prepare('UPDATE usuarios SET senha_hash=? WHERE id=?')->execute([password_hash($nova, PASSWORD_DEFAULT), $u['id']]);
            flash('ok', 'Senha alterada.'); redirecionar('meus_dados.php');
        }
    }
}
$v = ($erro && $secao === 'dados') ? $_POST : $u;
$q = $pdo->prepare('SELECT * FROM censo WHERE usuario_id = ?'); $q->execute([$u['id']]);
$c = ($erro && $secao === 'moradia') ? $_POST : ($q->fetch() ?: []);
cabecalho('Meus Dados', $u);
if ($erro) echo '<div class="erro">' . h($erro) . '</div>';
?>
<h3>Dados pessoais</h3>
<form method="post">
  <?= csrf_campo() ?><input type="hidden" name="acao" value="dados">
  <label>Nome</label><input name="nome" required maxlength="120" value="<?= h($v['nome']) ?>">
  <label>Idade</label><input type="number" name="idade" min="12" max="120" required value="<?= h($v['idade']) ?>">
  <label>E-mail</label><input type="email" name="email" required maxlength="150" value="<?= h($v['email']) ?>">
  <label>Telefone (com DDD)</label><input name="telefone" required value="<?= h($v['telefone']) ?>">
  <button>Salvar dados pessoais</button>
</form>
<?php if ($u['perfil'] === 'morador'): ?>
<h3>Minha moradia (censo)</h3>
<form method="post">
  <?= csrf_campo() ?><input type="hidden" name="acao" value="moradia">
  <?php form_censo($c); ?>
  <button>Salvar moradia</button>
</form>
<?php endif; ?>
<h3>Senha</h3>
<p>Senha atual: <b>&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;</b> <small>(guardada de forma criptografada, nem o sistema consegue ler)</small></p>
<form method="post">
  <?= csrf_campo() ?><input type="hidden" name="acao" value="senha">
  <label>Senha atual</label>
<<<<<<< HEAD
  <div class="senha"><input type="password" name="atual" id="atual" required autocomplete="current-password"><button type="button" class="sec" id="olho" title="Mostrar (só abre se a senha estiver correta)">&#128065;</button></div>
=======
  <div class="senha"><input type="password" name="atual" id="atual" required autocomplete="current-password"><button type="button" class="sec" id="olho" title="Mostrar (só abre se a senha estiver correta)"></button></div>
>>>>>>> 530b0f4 (Atualização completa do CampClub)
  <small id="olhoMsg"></small>
  <label>Nova senha (mín. 6, com 1 caractere especial)</label><input type="password" name="nova" required autocomplete="new-password">
  <label>Repita a nova senha</label><input type="password" name="nova2" required autocomplete="new-password">
  <button>Trocar senha</button>
</form>
<<<<<<< HEAD
<script>
=======
<script nonce="<?= NONCE ?>">
>>>>>>> 530b0f4 (Atualização completa do CampClub)
(function(){var i=document.getElementById('atual'),b=document.getElementById('olho'),m=document.getElementById('olhoMsg');
b.addEventListener('click',function(){
  if(i.type==='text'){i.type='password';m.textContent='';return;}
  if(!i.value){m.textContent='Digite a senha para poder ver.';return;}
  var fd=new FormData();fd.append('senha',i.value);fd.append('csrf',<?= json_encode(csrf_token()) ?>);
  fetch('verificar_senha.php',{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(r){
    if(r.ok){i.type='text';m.textContent='Senha correta ✓';}else{m.textContent=r.msg||'Senha incorreta.';}
  }).catch(function(){m.textContent='Falha de conexão.';});
});})();
</script>
<?php rodape();
