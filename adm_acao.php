<?php
// Endpoint do ADM: aceita/recusa/atualiza qualquer cadastro na hora (AJAX) ou por formulário comum
require 'config.php';
$adm = exigir_adm($pdo);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirecionar('adm.php');
$ajax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';

function resposta($ok, $msg, $extra = []) {
    global $ajax;
    if ($ajax) { header('Content-Type: application/json; charset=utf-8'); echo json_encode(['ok' => $ok, 'msg' => $msg] + $extra); exit; }
    flash($ok ? 'ok' : 'erro', $msg);
    $v = ($_POST['voltar'] ?? '') === 'home.php' ? 'home.php' : 'adm.php';
    redirecionar($v);
}
if (!csrf_ok()) { if ($ajax) resposta(false, 'Sessão expirada. Recarregue a página.'); csrf_verificar(); }

$acao = $_POST['acao'] ?? '';
$valor = $_POST['valor'] ?? '';

if ($acao === 'anuncio_novo') {
    $t = trim($_POST['titulo'] ?? ''); $x = trim($_POST['texto'] ?? '');
    if ($t === '' || $x === '' || mb_strlen($t) > 120 || mb_strlen($x) > 1000) resposta(false, 'Preencha título (até 120) e texto (até 1000).');
    $pdo->prepare('INSERT INTO anuncios (titulo,texto) VALUES (?,?)')->execute([$t, $x]);
    resposta(true, 'Anúncio publicado.');
}
if ($acao === 'anuncio_excluir') {
    $pdo->prepare('DELETE FROM anuncios WHERE id=?')->execute([(int)($_POST['id'] ?? 0)]);
    resposta(true, 'Anúncio removido.');
}
if ($acao === 'cadastro_lote') {
    $ids = array_values(array_filter(array_map('intval', (array)($_POST['ids'] ?? []))));
    if (!$ids || !in_array($valor, ['aceito', 'recusado', 'em_analise'], true)) resposta(false, 'Seleção inválida.');
    $in = implode(',', array_fill(0, count($ids), '?'));
    $n = $pdo->prepare("UPDATE usuarios SET status=? WHERE perfil<>'adm' AND id IN ($in)");
    $n->execute(array_merge([$valor], $ids));
    resposta(true, count($ids) . ' cadastro(s) atualizado(s).');
}

$id = (int)($_POST['id'] ?? 0);
$q = $pdo->prepare("SELECT * FROM usuarios WHERE id=? AND perfil<>'adm'"); $q->execute([$id]);
$alvo = $q->fetch();
if (!$alvo) resposta(false, 'Usuário não encontrado.');

switch ($acao) {
    case 'cadastro':
        if (!in_array($valor, ['aceito', 'recusado', 'em_analise'], true)) resposta(false, 'Valor inválido.');
        $pdo->prepare('UPDATE usuarios SET status=? WHERE id=?')->execute([$valor, $id]);
        resposta(true, 'Cadastro atualizado.');
    case 'associado':
        if ($valor === 'aceito') {
            $pdo->prepare("UPDATE usuarios SET associado_status='aceito', numero_cadastro=COALESCE(numero_cadastro,
                (SELECT m FROM (SELECT COALESCE(MAX(numero_cadastro),1000)+1 AS m FROM usuarios) t)) WHERE id=?")->execute([$id]);
            $n = $pdo->prepare('SELECT numero_cadastro FROM usuarios WHERE id=?'); $n->execute([$id]);
            resposta(true, 'Associado aceito.', ['numero' => (int)$n->fetchColumn()]);
        }
        if (!in_array($valor, ['nao', 'em_analise', 'recusado'], true)) resposta(false, 'Valor inválido.');
        $pdo->prepare("UPDATE usuarios SET associado_status=?, alto_escalao='nao' WHERE id=?")->execute([$valor, $id]);
        resposta(true, 'Situação de associado atualizada (acesso à área da associação zerado).', ['alto' => 'nao']);
    case 'alto':
        if (!in_array($valor, ['nao', 'liberado', 'bloqueado'], true)) resposta(false, 'Valor inválido.');
        if ($valor === 'liberado' && $alvo['associado_status'] !== 'aceito') resposta(false, 'Só associado aceito pode ter acesso à área da associação.');
        $pdo->prepare('UPDATE usuarios SET alto_escalao=? WHERE id=?')->execute([$valor, $id]);
        resposta(true, 'Acesso à área da associação atualizado.');
}
resposta(false, 'Ação desconhecida.');
