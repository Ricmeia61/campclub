<?php
require 'config.php';
if (usuario_atual($pdo)) redirecionar('index.php');
$erro = '';
$v = ['nome' => '', 'idade' => '', 'email' => '', 'telefone' => '', 'tipo' => ($_GET['tipo'] ?? ''), 'associado' => false];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $v = ['nome' => trim($_POST['nome'] ?? ''), 'idade' => $_POST['idade'] ?? '', 'email' => trim($_POST['email'] ?? ''), 'telefone' => $_POST['telefone'] ?? '',
          'tipo' => $_POST['tipo'] ?? '', 'associado' => !empty($_POST['associado'])];
    $tel = normalizar_tel($v['telefone']); $senha = $_POST['senha'] ?? '';
    if ($v['nome'] === '' || mb_strlen($v['nome']) > 120) $erro = 'Informe seu nome.';
    elseif (ler_idade($v['idade']) === null) $erro = 'Informe sua idade (de 12 a 120 anos).';
    elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL) || strlen($v['email']) > 150) $erro = 'E-mail inválido.';
    elseif (strlen($tel) < 10 || strlen($tel) > 11) $erro = 'Telefone inválido (use DDD + número).';
    elseif (!in_array($v['tipo'], ['morador', 'comerciante'], true)) $erro = 'Escolha se mora ou não em Águas Lindas.';
    elseif (($m = validar_senha($senha))) $erro = $m;
    elseif ($senha !== ($_POST['senha2'] ?? '')) $erro = 'As senhas não conferem.';
    elseif ([$extra, $erro] = $v['tipo'] === 'morador' ? ler_censo($_POST) : ler_comercio($_POST)) {
        if (!$erro) try {
            $pdo->beginTransaction();
            $pdo->prepare('INSERT INTO usuarios (nome,idade,email,telefone,senha_hash,perfil,associado_status) VALUES (?,?,?,?,?,?,?)')
                ->execute([$v['nome'], ler_idade($v['idade']), $v['email'], $tel, password_hash($senha, PASSWORD_DEFAULT), $v['tipo'], $v['associado'] ? 'em_analise' : 'nao']);
            $id = (int)$pdo->lastInsertId();
            $v['tipo'] === 'morador' ? salvar_censo($pdo, $id, $extra) : salvar_comercio($pdo, $id, $extra);
            $pdo->commit();
            session_regenerate_id(true);
            $_SESSION['uid'] = $id;
            flash('ok', 'Cadastro enviado! Aguarde a análise do ADM.');
            redirecionar('index.php');
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erro = erro_duplicado($e) ?? 'Erro ao salvar o cadastro. Tente novamente.';
        }
    }
}
if (!in_array($v['tipo'], ['morador', 'comerciante'], true)) {
    cabecalho('Criar cadastro', null, true);
<<<<<<< HEAD
    echo '<div class="grid escolha"><a href="cadastro.php?tipo=morador"><span aria-hidden="true">&#127968;</span><h2>Sou morador</h2><p>Quero me cadastrar como morador do Camping Clube.</p><b class="btn-primary">Continuar como morador</b></a>'
       . '<a href="cadastro.php?tipo=comerciante"><span aria-hidden="true">&#127978;</span><h2>Sou comerciante</h2><p>Quero cadastrar meu comércio na comunidade.</p><b class="btn-primary">Continuar como comerciante</b></a></div>';
=======
    echo '<div class="grid escolha"><a href="cadastro.php?tipo=morador"><span aria-hidden="true"></span><h2>Sou morador</h2><p>Quero me cadastrar como morador do Camping Clube.</p><b class="btn-primary">Continuar como morador</b></a>'
       . '<a href="cadastro.php?tipo=comerciante"><span aria-hidden="true"></span><h2>Sou comerciante</h2><p>Quero cadastrar meu comércio na comunidade.</p><b class="btn-primary">Continuar como comerciante</b></a></div>';
>>>>>>> 530b0f4 (Atualização completa do CampClub)
    rodape(); exit;
}
cabecalho($v['tipo'] === 'morador' ? 'Cadastro de morador' : 'Cadastro de comerciante');
if ($erro) echo '<div class="erro">' . h($erro) . '</div>';
?>
<form method="post">
  <?= csrf_campo() ?>
  <label>Nome</label><input name="nome" required maxlength="120" value="<?= h($v['nome']) ?>">
  <label>Idade</label><input type="number" name="idade" min="12" max="120" required value="<?= h($v['idade']) ?>">
  <label>E-mail</label><input type="email" name="email" required maxlength="150" value="<?= h($v['email']) ?>">
  <label>Telefone (com DDD)</label><input name="telefone" id="telefone" placeholder="(61) 99999-9999" required value="<?= h($v['telefone']) ?>">
  <label>Senha (mín. 6, com 1 caractere especial)</label><input type="password" name="senha" minlength="6" required>
  <label>Repita a senha</label><input type="password" name="senha2" minlength="6" required>
  <input type="hidden" name="tipo" value="<?= h($v['tipo']) ?>">
  <?php if ($v['tipo'] === 'morador') form_censo($_POST); else form_comercio($_POST); ?>
  <label class="opt"><input type="checkbox" name="associado" value="1" <?= $v['associado'] ? 'checked' : '' ?>> Sou associado (o ADM vai verificar)</label>
  <button>Cadastrar</button>
</form>
<div class="links"><a href="cadastro.php">Trocar modalidade</a></div>
<div class="links">Já tem conta? <a href="login.php">Entrar</a></div>
<<<<<<< HEAD
<script>
=======
<script nonce="<?= NONCE ?>">
>>>>>>> 530b0f4 (Atualização completa do CampClub)
document.getElementById('telefone').addEventListener('input', e => {
  let v = e.target.value.replace(/\D/g, '').slice(0, 11);
  if (v.length > 6) v = v.replace(/^(\d{2})(\d{4,5})(\d{0,4}).*/, '($1) $2-$3');
  else if (v.length > 2) v = v.replace(/^(\d{2})(\d*)/, '($1) $2');
  e.target.value = v;
});
</script>
<?php rodape();
