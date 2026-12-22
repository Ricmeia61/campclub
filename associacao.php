<?php
require 'config.php';
$u = exigir_aprovado($pdo);
if (!pode_alto_escalao($u)) { flash('erro', 'Você não tem acesso à área da associação.'); redirecionar('index.php'); }
cabecalho('Área da Associação (somente leitura)', $u, true);
bloco_totais(totais($pdo));

$rot = ['aceito' => 'Aceito', 'recusado' => 'Recusado', 'em_analise' => 'Em análise'];

echo '<h3>Moradores</h3><div class="scroll"><table><tr><th>Nome</th><th>Contato</th><th>Quadra/Lote</th><th>Tipo</th><th>Casas</th><th>Pessoas</th><th>Cadastro</th><th>Docs</th></tr>';
$r = $pdo->query("SELECT u.*, c.quadra, c.lote, c.tipo_moradia, c.qtd_casas, c.qtd_pessoas FROM usuarios u LEFT JOIN censo c ON c.usuario_id=u.id WHERE u.perfil='morador' ORDER BY u.id DESC");
foreach ($r as $x) {
    echo '<tr><td>' . h($x['nome']) . '</td><td>' . h($x['email']) . '<br>' . h($x['telefone']) . '</td><td>' . h($x['quadra'] ? $x['quadra'] . '/' . $x['lote'] : '-')
       . '</td><td>' . h($x['tipo_moradia'] ?? '-') . '</td><td>' . h($x['qtd_casas'] ?? '-') . '</td><td>' . h($x['qtd_pessoas'] ?? '-')
       . '</td><td>' . $rot[$x['status']] . '</td><td>' . docs_links($pdo, $x['id']) . '</td></tr>';
}
echo '</table></div><h3>Comerciantes</h3><div class="scroll"><table><tr><th>Nome</th><th>Contato</th><th>Comércio</th><th>Ramo</th><th>Endereço</th><th>Cadastro</th><th>Docs</th></tr>';
$r = $pdo->query("SELECT u.*, m.nome_comercio, m.ramo, m.endereco FROM usuarios u LEFT JOIN comercios m ON m.usuario_id=u.id WHERE u.perfil='comerciante' ORDER BY u.id DESC");
foreach ($r as $x) {
    echo '<tr><td>' . h($x['nome']) . '</td><td>' . h($x['email']) . '<br>' . h($x['telefone']) . '</td><td>' . h($x['nome_comercio'] ?? '-')
       . '</td><td>' . h($x['ramo'] ?? '-') . '</td><td>' . h($x['endereco'] ?? '-') . '</td><td>' . $rot[$x['status']]
       . '</td><td>' . docs_links($pdo, $x['id']) . '</td></tr>';
}
echo '</table></div><h3>Associados</h3><div class="scroll"><table><tr><th>Nº cadastro</th><th>Nome</th><th>Perfil</th></tr>';
$r = $pdo->query("SELECT * FROM usuarios WHERE associado_status='aceito' ORDER BY numero_cadastro");
foreach ($r as $x) echo '<tr><td>' . (int)$x['numero_cadastro'] . '</td><td>' . h($x['nome']) . '</td><td>' . h($x['perfil']) . '</td></tr>';
echo '</table></div>';
rodape();
