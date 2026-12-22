<?php
require 'config.php';
require 'adm_lib.php';
$u = exigir_aprovado($pdo);
$adm = $u['perfil'] === 'adm';
$alto = pode_alto_escalao($u);
cabecalho('Página principal', $u, true, true);
date_default_timezone_set('America/Sao_Paulo');
echo '<div class="page-header"><div><h1>Visão geral</h1><span class="mu">Painel de gerenciamento do CAMPING CLUBE · ' . date('d/m/Y') . '</span></div><div>'
   . ($adm ? '<a class="btn-primary" href="adm.php">Ver aprovações</a> <a class="btn-secondary" href="#anuncios">Novo anúncio</a>' : '<a class="btn-primary" href="meus_dados.php">Meus dados</a>') . '</div></div>';
echo '<div class="placeholder-banner">Banner principal<img src="assets/campclub.jpg" alt="" onerror="this.remove()"></div>';

if ($alto) {
    echo '<h3>Painel do Camping Club</h3>';
    if ($adm) {
        $n1 = fn($sql) => (int)$pdo->query($sql)->fetchColumn();
        echo '<div class="tiles">';
        foreach (['Cadastros em análise' => "SELECT COUNT(*) FROM usuarios WHERE perfil<>'adm' AND status='em_analise'",
                  'Documentos enviados' => "SELECT COUNT(*) FROM documentos WHERE tipo='documento'",
                  'Anúncios publicados' => 'SELECT COUNT(*) FROM anuncios'] as $nome => $sql) echo '<div class="tile"><b>' . $n1($sql) . '</b><span>' . $nome . '</span></div>';
        echo '</div>';
    }
    bloco_totais(totais($pdo));
    if ($adm) {
        echo '<h3>Cadastros recentes</h3><div class="scroll"><table><tr><th>Nome</th><th>Perfil</th><th>Situação</th></tr>';
        $cls = ['aceito' => 'success', 'recusado' => 'danger', 'em_analise' => 'warning'];
        foreach ($pdo->query("SELECT nome, perfil, status FROM usuarios WHERE perfil<>'adm' ORDER BY id DESC LIMIT 5") as $x)
            echo '<tr><td>' . h($x['nome']) . '</td><td>' . h($x['perfil']) . '</td><td><span class="badge-' . $cls[$x['status']] . '">' . h(rot_status()[$x['status']]) . '</span></td></tr>';
        echo '</table></div><h3>Documentos recentes</h3><div class="scroll"><table><tr><th>Arquivo</th><th>Enviado por</th><th>Data</th></tr>';
        foreach ($pdo->query("SELECT d.id, d.nome_original, d.criado_em, u.nome FROM documentos d JOIN usuarios u ON u.id=d.usuario_id WHERE d.tipo='documento' ORDER BY d.id DESC LIMIT 5") as $x)
            echo '<tr><td><a href="download.php?id=' . (int)$x['id'] . '">' . h($x['nome_original']) . '</a></td><td>' . h($x['nome']) . '</td><td>' . h($x['criado_em']) . '</td></tr>';
        echo '</table></div>';
    }
    echo '<h3>Pendentes (associados, moradores e comerciantes)</h3>';
    $pend = " AND (u.status='em_analise' OR u.associado_status='em_analise' OR u.alto_escalao='solicitado')";
    tabela_usuarios($pdo, consulta_usuarios($pdo, $pend, 'ASC'), $adm);
}

echo '<div class="advertisement-slot">Espaço publicitário</div><h3 id="anuncios">Anúncios da associação</h3>';
if ($adm) {
    echo '<form method="post" action="adm_acao.php">' . csrf_campo() . '<input type="hidden" name="acao" value="anuncio_novo"><input type="hidden" name="voltar" value="home.php">'
       . '<input name="titulo" placeholder="Título" maxlength="120" required><textarea name="texto" rows="3" maxlength="1000" placeholder="Texto do anúncio" required></textarea>'
       . '<button class="sec">Publicar anúncio</button></form>';
}
$n = 0;
foreach ($pdo->query('SELECT * FROM anuncios ORDER BY id DESC LIMIT 10') as $a) {
    $n++;
    echo '<div class="anuncio"><b>' . h($a['titulo']) . '</b> <small>' . h($a['criado_em']) . '</small><br>' . nl2br(h($a['texto']));
    if ($adm) echo ' <form method="post" action="adm_acao.php" class="inline">' . csrf_campo() . '<input type="hidden" name="acao" value="anuncio_excluir"><input type="hidden" name="id" value="' . (int)$a['id'] . '"><input type="hidden" name="voltar" value="home.php"><button class="sec">remover</button></form>';
    echo '</div>';
}
if (!$n) echo '<p><i>Nenhum anúncio por enquanto.</i></p>';
rodape();
