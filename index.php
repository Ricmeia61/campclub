<?php
require 'config.php';
if (usuario_atual($pdo)) exigir_login($pdo); // mantém a troca de senha obrigatória
<<<<<<< HEAD
=======
else redirecionar('login.php');
>>>>>>> 530b0f4 (Atualização completa do CampClub)
topo_html('Início', 'public');
cabecalho_publico();
$slots = function ($n, $classe, $rotulo) { $o = '<div class="grid">'; for ($i = 0; $i < $n; $i++) $o .= '<div class="' . $classe . '">' . $rotulo . '</div>'; return $o . '</div>'; };
$img = 'assets/images/backgrounds/hero-camping-clube.jpg';
echo '<main><div class="hero"><div class="fundo"' . (is_file(__DIR__ . '/' . $img) ? ' style="background-image:url(' . $img . ')"' : '') . '></div><div class="hero-text">';
mostrar_flash();
echo '<h1>CAMPING CLUBE</h1><p>A comunidade do Camping Clube, em Águas Lindas de Goiás: cadastro de moradores, comerciantes e associados em um só lugar.</p><div><a class="btn-primary" href="#sobre">Conhecer a associação</a> <a class="btn-secondary" href="contatos.php">Falar com a associação</a></div></div></div>'
   . '<section class="section" id="sobre"><h2>Sobre a comunidade</h2><p>O portal reúne o censo das moradias, o registro dos comércios e a análise dos cadastros pela associação.</p><div class="placeholder-banner">Foto do Camping Clube</div></section>'
   . '<section class="section" id="associados"><h2>Associados</h2><p>Faça o cadastro e peça seu número de associado. O ADM analisa cada pedido.</p><a class="btn-primary" href="cadastro.php?tipo=morador">Cadastrar como morador</a></section>'
   . '<section class="section" id="comerciantes"><h2>Comerciantes</h2><p>Registre sua loja ou barraquinha.</p>' . $slots(4, 'placeholder-square', 'Foto do comércio') . '<a class="btn-primary" href="cadastro.php?tipo=comerciante">Cadastrar comércio</a></section>'
   . '<section class="section" id="localizacao"><h2>Localização</h2>' . mapa() . '</section></main>';
rodape_html();
