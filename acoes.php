<?php
require 'config.php';
$u = exigir_login($pdo);
if ($u['perfil'] === 'adm' || $_SERVER['REQUEST_METHOD'] !== 'POST') redirecionar('index.php');
csrf_verificar();
$paginas = ['meus_dados.php', 'meus_documentos.php', 'comercio.php', 'associado.php', 'index.php'];
$voltar = in_array($_POST['voltar'] ?? '', $paginas, true) ? $_POST['voltar'] : 'index.php';
$aceito = $u['status'] === 'aceito';
switch ($_POST['acao'] ?? '') {
    case 'solicitar_associado':
        if (!$aceito) break;
        $n = $pdo->prepare("UPDATE usuarios SET associado_status='em_analise' WHERE id=? AND associado_status='nao'");
        $n->execute([$u['id']]);
        if ($n->rowCount()) flash('ok', 'Solicitação enviada ao ADM.');
        break;
    case 'solicitar_alto':
        if (!$aceito) break;
        $n = $pdo->prepare("UPDATE usuarios SET alto_escalao='solicitado' WHERE id=? AND associado_status='aceito' AND alto_escalao='nao'");
        $n->execute([$u['id']]);
        if ($n->rowCount()) flash('ok', 'Pedido de acesso enviado ao ADM.');
        break;
    case 'upload':
        salvar_upload($pdo, $u['id'], 'documento');
        break;
    case 'upload_foto':
        if ($u['perfil'] === 'comerciante') salvar_upload($pdo, $u['id'], 'foto_comercio');
        break;
    case 'remover_doc':
        $q = $pdo->prepare('SELECT * FROM documentos WHERE id=? AND usuario_id=?');
        $q->execute([(int)($_POST['id'] ?? 0), $u['id']]);
        if ($d = $q->fetch()) {
            @unlink(__DIR__ . '/uploads/' . basename($d['arquivo']));
            $pdo->prepare('DELETE FROM documentos WHERE id=?')->execute([$d['id']]);
            flash('ok', 'Arquivo removido.');
        }
        break;
}
redirecionar($voltar);
