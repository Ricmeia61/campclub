<?php
require 'config.php';
$u = exigir_aprovado($pdo);
if ($u['perfil'] === 'adm') redirecionar('adm.php');
cabecalho('Associado', $u);
bloco_status($u, 'associado.php');
echo '<p>Associados aceitos recebem um número de cadastro e podem pedir acesso à área da associação, que o ADM libera ou bloqueia.</p>';
rodape();
