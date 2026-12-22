<?php
require 'config.php';
$u = exigir_login($pdo);
if ($u['perfil'] === 'adm') redirecionar('home.php');
cabecalho('Meus Documentos', $u);
echo '<p>Envie aqui documentos que ajudem o ADM a conferir seu cadastro (ex.: comprovante de residência no Camping Club). Opcional.</p>';
secao_documentos($pdo, $u['id'], 'meus_documentos.php');
rodape();
