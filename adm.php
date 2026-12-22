<?php
require 'config.php';
require 'adm_lib.php';
$adm = exigir_adm($pdo);
$abas = ['pendentes' => 'Pendentes', 'moradores' => 'Moradores', 'comerciantes' => 'Comerciantes', 'associados' => 'Associados'];
$aba = isset($abas[$_GET['aba'] ?? '']) ? $_GET['aba'] : 'pendentes';
$filtro = ['pendentes' => " AND (u.status='em_analise' OR u.associado_status='em_analise' OR u.alto_escalao='solicitado')",
           'moradores' => " AND u.perfil='morador'", 'comerciantes' => " AND u.perfil='comerciante'",
           'associados' => " AND u.associado_status<>'nao'"][$aba];
cabecalho('Painel do ADM', $adm, true);
echo '<p class="tabs">';
foreach ($abas as $k => $nome) echo '<a href="adm.php?aba=' . $k . '"' . ($k === $aba ? ' class="on"' : '') . '>' . h($nome) . '</a>';
echo '</p><p><small>Mude o status direto na lista: ao escolher, o banco é atualizado na hora (✓ salvo). Pode escolher qualquer linha, em qualquer ordem, ou marcar vários e usar os botões de cima.</small></p>';
tabela_usuarios($pdo, consulta_usuarios($pdo, $filtro, $aba === 'pendentes' ? 'ASC' : 'DESC'), true);
rodape();
