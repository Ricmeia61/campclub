<?php
require 'config.php';
$i = require 'info.php';
$pdo->exec('CREATE TABLE IF NOT EXISTS mensagens (id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(120) NOT NULL, email VARCHAR(150) NOT NULL, assunto VARCHAR(150) NOT NULL, texto TEXT NOT NULL, criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP) CHARACTER SET utf8mb4');
$u = usuario_atual($pdo); $erro = '';
$v = [];
foreach (['nome', 'email', 'assunto', 'texto'] as $k) $v[$k] = trim((string)($_POST[$k] ?? ''));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    if (!empty($_POST['site'])) redirecionar('contatos.php'); // campo-isca anti-spam
    if (time() - ($_SESSION['msg_em'] ?? 0) < 60) $erro = 'Aguarde um minuto antes de enviar outra mensagem.';
    elseif (in_array('', $v, true) || !filter_var($v['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($v['nome']) > 120 || mb_strlen($v['email']) > 150 || mb_strlen($v['assunto']) > 150 || mb_strlen($v['texto']) > 3000) $erro = 'Preencha todos os campos com um e-mail válido.';
    else {
        $pdo->prepare('INSERT INTO mensagens (nome,email,assunto,texto) VALUES (?,?,?,?)')->execute(array_values($v));
        $_SESSION['msg_em'] = time(); flash('ok', 'Mensagem enviada.'); redirecionar('contatos.php');
    }
}
cabecalho('Contatos', null, true);
if ($erro) echo '<div class="erro">' . h($erro) . '</div>';
echo '<h2>Entre em contato</h2><p>Fale com a associação do Camping Clube, em Águas Lindas de Goiás.</p><div class="grid">';
foreach (['Telefone' => 'telefone', 'WhatsApp' => 'whatsapp', 'E-mail' => 'email', 'Endereço' => 'endereco'] as $n => $k) echo '<div class="anuncio"><b>' . $n . '</b><br>' . h($i[$k] ?: 'A definir') . '</div>';
echo '</div><form method="post">' . csrf_campo() . '<input name="site" class="hidden" tabindex="-1" autocomplete="off">';
foreach (['nome' => 'Nome', 'email' => 'E-mail', 'assunto' => 'Assunto'] as $k => $n) echo "<label for=\"$k\">$n</label><input id=\"$k\" name=\"$k\" required maxlength=\"150\" value=\"" . h($v[$k]) . '">';
echo '<label for="texto">Mensagem</label><textarea id="texto" name="texto" rows="5" maxlength="3000" required>' . h($v['texto']) . '</textarea><button>Enviar mensagem</button></form>';
echo mapa();
if ($u && $u['perfil'] === 'adm') {
    echo '<h3>Mensagens recebidas</h3>';
    foreach ($pdo->query('SELECT * FROM mensagens ORDER BY id DESC LIMIT 50') as $m) echo '<div class="anuncio"><b>' . h($m['assunto']) . '</b> <small>' . h($m['nome'] . ', ' . $m['email'] . ', ' . $m['criado_em']) . '</small><br>' . nl2br(h($m['texto'])) . '</div>';
}
rodape();
