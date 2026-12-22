<?php
require 'config.php';
$u = exigir_login($pdo);
if ($u['perfil'] !== 'comerciante') redirecionar('index.php');
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    [$d, $erro] = ler_comercio($_POST);
    if (!$erro) { salvar_comercio($pdo, $u['id'], $d); flash('ok', 'Dados do comércio salvos.'); redirecionar('comercio.php'); }
}
$q = $pdo->prepare('SELECT * FROM comercios WHERE usuario_id = ?'); $q->execute([$u['id']]);
$m = $erro ? $_POST : ($q->fetch() ?: []);
$f = $pdo->prepare("SELECT id FROM documentos WHERE usuario_id=? AND tipo='foto_comercio'"); $f->execute([$u['id']]);
$foto = $f->fetchColumn();
cabecalho('Meu comércio', $u);
if ($erro) echo '<div class="erro">' . h($erro) . '</div>';
?>
<h3>Informações do comércio</h3>
<form method="post">
  <?= csrf_campo() ?>
  <?php form_comercio($m); ?>
  <button>Salvar</button>
</form>
<h3>Foto da loja ou barraquinha (opcional)</h3>
<?php if ($foto): ?>
  <p><img class="foto" src="download.php?id=<?= (int)$foto ?>" alt="Foto do comércio"></p>
  <?= '<form method="post" action="acoes.php" class="inline">' . csrf_campo() . '<input type="hidden" name="acao" value="remover_doc"><input type="hidden" name="id" value="' . (int)$foto . '"><input type="hidden" name="voltar" value="comercio.php"><button class="sec">remover foto</button></form>' ?>
<?php endif; ?>
<form method="post" action="acoes.php" enctype="multipart/form-data">
  <?= csrf_campo() ?><input type="hidden" name="acao" value="upload_foto"><input type="hidden" name="voltar" value="comercio.php">
  <input type="file" name="documento" accept=".jpg,.jpeg,.png"><button class="sec"><?= $foto ? 'Trocar foto' : 'Enviar foto' ?> (JPG/PNG até 5 MB)</button>
</form>
<h3>Documentos (opcional)</h3>
<?php secao_documentos($pdo, $u['id'], 'comercio.php'); rodape();
