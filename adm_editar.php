<?php
require 'config.php';
$adm = exigir_adm($pdo);
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$q = $pdo->prepare("SELECT * FROM usuarios WHERE id=? AND perfil<>'adm'"); $q->execute([$id]);
$alvo = $q->fetch();
if (!$alvo) { flash('erro', 'Usuário não encontrado.'); redirecionar('adm.php'); }
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $nome = trim($_POST['nome'] ?? ''); $idade = ler_idade($_POST['idade'] ?? ''); $email = trim($_POST['email'] ?? ''); $tel = normalizar_tel($_POST['telefone'] ?? '');
    $dados = null;
    if ($nome === '' || mb_strlen($nome) > 120) $erro = 'Informe o nome.';
    elseif ($idade === null) $erro = 'Idade de 12 a 120.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $erro = 'E-mail inválido.';
    elseif (strlen($tel) < 10 || strlen($tel) > 11) $erro = 'Telefone inválido.';
    elseif ($alvo['perfil'] === 'morador' && trim(($_POST['quadra'] ?? '') . ($_POST['lote'] ?? '') . ($_POST['qtd_pessoas'] ?? '')) !== '') [$dados, $erro] = ler_censo($_POST);
    elseif ($alvo['perfil'] === 'comerciante' && trim($_POST['nome_comercio'] ?? '') !== '') [$dados, $erro] = ler_comercio($_POST);
    if (!$erro) {
        try {
            $pdo->beginTransaction();
            $pdo->prepare('UPDATE usuarios SET nome=?, idade=?, email=?, telefone=? WHERE id=?')->execute([$nome, $idade, $email, $tel, $id]);
            if ($dados) { $alvo['perfil'] === 'morador' ? salvar_censo($pdo, $id, $dados) : salvar_comercio($pdo, $id, $dados); }
            $pdo->commit();
            flash('ok', 'Dados atualizados.');
            redirecionar('adm_editar.php?id=' . $id);
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erro = erro_duplicado($e) ?? 'Erro ao salvar.';
        }
    }
}
$extra = $pdo->prepare($alvo['perfil'] === 'morador' ? 'SELECT * FROM censo WHERE usuario_id=?' : 'SELECT * FROM comercios WHERE usuario_id=?');
$extra->execute([$id]);
$ex = $erro ? $_POST : ($extra->fetch() ?: []);
$v = $erro ? ['nome' => $_POST['nome'] ?? '', 'idade' => $_POST['idade'] ?? '', 'email' => $_POST['email'] ?? '', 'telefone' => $_POST['telefone'] ?? ''] : $alvo;
cabecalho('Editar: ' . $alvo['nome'], $adm);
echo '<p><a href="adm.php">&larr; Voltar ao painel</a></p>';
if ($erro) echo '<div class="erro">' . h($erro) . '</div>';
?>
<form method="post">
  <?= csrf_campo() ?><input type="hidden" name="id" value="<?= $id ?>">
  <label>Nome</label><input name="nome" required maxlength="120" value="<?= h($v['nome']) ?>">
  <label>Idade</label><input type="number" name="idade" min="12" max="120" required value="<?= h($v['idade']) ?>">
  <label>E-mail</label><input type="email" name="email" required maxlength="150" value="<?= h($v['email']) ?>">
  <label>Telefone (só números, com DDD)</label><input name="telefone" required value="<?= h($v['telefone']) ?>">
  <h3><?= $alvo['perfil'] === 'morador' ? 'Dados da moradia' : 'Dados do comércio' ?></h3>
  <?php if ($alvo['perfil'] === 'morador') form_censo($ex); else form_comercio($ex); ?>
  <button>Salvar alterações</button>
</form>
<?php
echo '<h3>Documentos enviados</h3>';
secao_documentos($pdo, $id, 'index.php', false);
rodape();
