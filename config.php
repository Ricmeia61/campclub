<?php
// Campclub v0.0.3 - conexão, sessão, segurança, layout e funções comuns
<<<<<<< HEAD
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
=======
require __DIR__ . '/seguranca.php';
>>>>>>> 530b0f4 (Atualização completa do CampClub)

// Padrão do XAMPP: root sem senha. (As variáveis CC_DB_* só servem para testes automáticos.)
$cfg = [
    'host' => getenv('CC_DB_HOST') ?: 'localhost',
<<<<<<< HEAD
    'db'   => getenv('CC_DB_NAME') ?: 'campclub003',
=======
    'db'   => getenv('CC_DB_NAME') ?: 'campclub007',
>>>>>>> 530b0f4 (Atualização completa do CampClub)
    'user' => getenv('CC_DB_USER') ?: 'root',
    'pass' => getenv('CC_DB_PASS') !== false ? getenv('CC_DB_PASS') : '',
];
try {
    $pdo = new PDO("mysql:host={$cfg['host']};dbname={$cfg['db']};charset=utf8mb4", $cfg['user'], $cfg['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log('Campclub DB: ' . $e->getMessage());
    die('Não foi possível conectar ao banco. Veja se o MySQL está ligado no XAMPP e se você importou o database.sql.');
}

/* ---------- utilidades ---------- */
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function redirecionar($url) { header('Location: ' . $url); exit; }
function flash($tipo, $msg) { $_SESSION['flash'] = [$tipo, $msg]; }
function mostrar_flash() {
    if (!empty($_SESSION['flash'])) {
        [$t, $m] = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="' . h($t) . '">' . h($m) . '</div>';
    }
}
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_campo() { return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">'; }
function csrf_ok() { $t = $_SESSION['csrf'] ?? ''; return $t !== '' && hash_equals($t, (string)($_POST['csrf'] ?? '')); }
function csrf_verificar() {
    if (!csrf_ok()) {
        http_response_code(400);
        die('Requisição inválida (token de segurança). Volte à página, recarregue e tente de novo.');
    }
}
function normalizar_tel($t) { return preg_replace('/\D/', '', (string)$t); }
function ler_idade($v) { $i = (int)$v; return ($i >= 12 && $i <= 120) ? $i : null; }
function validar_senha($s) {
    if (strlen($s) < 6) return 'A senha precisa ter no mínimo 6 caracteres.';
    if (!preg_match('/[^A-Za-z0-9]/', $s)) return 'A senha precisa ter pelo menos 1 caractere especial (ex.: ! @ # $ %).';
    return null;
}
function validar_cnpj($c) {
    $c = preg_replace('/\D/', '', (string)$c);
    if (strlen($c) !== 14 || preg_match('/^(\d)\1{13}$/', $c)) return false;
    foreach ([12, 13] as $t) {
        $soma = 0; $pos = $t - 7;
        for ($i = $t; $i >= 1; $i--) { $soma += (int)$c[$t - $i] * $pos--; if ($pos < 2) $pos = 9; }
        $r = ($soma % 11) < 2 ? 0 : 11 - ($soma % 11);
        if ((int)$c[$t] !== $r) return false;
    }
    return true;
}
function erro_duplicado(PDOException $e) {
    if ($e->getCode() === '23000') {
        $m = $e->getMessage();
        if (stripos($m, 'telefone') !== false) return 'Este telefone já está cadastrado.';
        if (stripos($m, 'email') !== false) return 'Este e-mail já está cadastrado.';
        return 'Registro duplicado.';
    }
    return null;
}

/* ---------- login e permissões (sempre lidos do banco a cada página) ---------- */
function usuario_atual($pdo) {
    static $u = false;
    if ($u !== false) return $u;
    $u = null;
    if (!empty($_SESSION['uid'])) {
        $q = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
        $q->execute([$_SESSION['uid']]);
        $u = $q->fetch() ?: null;
        if (!$u) unset($_SESSION['uid']);
    }
    return $u;
}
function exigir_login($pdo) {
    $u = usuario_atual($pdo);
    if (!$u) redirecionar('login.php');
<<<<<<< HEAD
    if ($u['trocar_senha'] && !in_array(basename($_SERVER['SCRIPT_NAME']), ['trocar_senha.php', 'logout.php'], true)) {
=======
    if ($u['trocar_senha'] && !in_array(basename($_SERVER['SCRIPT_NAME']), ['trocar_senha.php', '2fa.php', 'logout.php'], true)) {
>>>>>>> 530b0f4 (Atualização completa do CampClub)
        redirecionar('trocar_senha.php');
    }
    return $u;
}
function exigir_aprovado($pdo) {
    $u = exigir_login($pdo);
    if ($u['perfil'] !== 'adm' && $u['status'] !== 'aceito') redirecionar('index.php');
    return $u;
}
function exigir_adm($pdo) {
    $u = exigir_login($pdo);
    if ($u['perfil'] !== 'adm') { http_response_code(403); die('Acesso restrito ao ADM.'); }
    return $u;
}
function pode_alto_escalao($u) {
    return $u['perfil'] === 'adm' ||
        ($u['status'] === 'aceito' && $u['associado_status'] === 'aceito' && $u['alto_escalao'] === 'liberado');
}

/* ---------- layout global ---------- */
function topo_html($titulo, $classe = '') {
    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
<<<<<<< HEAD
       . '<title>' . h($titulo) . ' - CAMPING CLUBE</title><script>(function(){var t;try{t=localStorage.getItem("cc-tema")}catch(e){}document.documentElement.dataset.theme=t||(matchMedia("(prefers-color-scheme:dark)").matches?"dark":"light")})()</script>'
       . '<link rel="stylesheet" href="style.css"><link rel="stylesheet" href="assets/css/portal.css"></head><body class="' . h($classe . ' p-' . basename($_SERVER['SCRIPT_NAME'], '.php')) . '"><div id="load"></div>';
=======
       . '<title>' . h($titulo) . ' - CAMPING CLUBE</title><script nonce="' . NONCE . '">(function(){var t;try{t=localStorage.getItem("cc-tema")}catch(e){}document.documentElement.dataset.theme=t||"dark"})()</script>'
       . '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Space+Grotesk:wght@600;700&display=swap"><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="assets/css/portal.css"></head><body class="' . h($classe . ' p-' . basename($_SERVER['SCRIPT_NAME'], '.php')) . '"><div id="load"></div>';
>>>>>>> 530b0f4 (Atualização completa do CampClub)
}
function botao_tema() { return '<button type="button" id="tema" class="icon-btn" aria-label="Alternar modo claro e escuro">&#9680;</button>'; }
function marca() { return '<a class="brand" href="index.php"><span class="logo" aria-hidden="true">CC</span>CAMPING CLUBE</a>'; }
function cabecalho_publico() {
    global $pdo; $u = usuario_atual($pdo); $pag = basename($_SERVER['SCRIPT_NAME']);
    echo '<header class="site">' . marca() . '<button type="button" id="btnNav" class="icon-btn" aria-label="Abrir navegação">&#9776;</button><nav>';
    foreach (['index.php' => 'Página inicial', 'index.php#sobre' => 'Sobre', 'index.php#associados' => 'Associados', 'index.php#comerciantes' => 'Comerciantes', 'contatos.php' => 'Contatos', 'index.php#localizacao' => 'Localização'] as $url => $n)
        echo '<a href="' . $url . '"' . ($url === $pag ? ' aria-current="page"' : '') . '>' . $n . '</a>';
    echo '</nav><div class="acoes">';
    if ($u) {
        if ($u['perfil'] === 'adm') $l = ['adm.php' => 'Painel administrativo', 'adm.php?aba=pendentes' => 'Aprovações', 'adm.php?aba=associados' => 'Associados', 'adm.php?aba=comerciantes' => 'Comerciantes', 'home.php#anuncios' => 'Anúncios', 'home.php' => 'Documentos recentes', 'trocar_senha.php' => 'Minha conta'];
        else {
            $l = ['meus_dados.php' => 'Meus dados', 'meus_documentos.php' => 'Meus documentos', 'trocar_senha.php' => 'Minha conta'];
            if ($u['perfil'] === 'comerciante') $l = ['comercio.php' => 'Meu comércio'] + $l;
            if ($u['status'] === 'aceito') $l = ['home.php' => 'Início da área', 'home.php#anuncios' => 'Comunicados'] + $l;
        }
        echo '<details class="profile"><summary class="btn-primary">Minha área</summary><div>';
        foreach ($l + ['logout.php' => 'Sair'] as $url => $n) echo '<a href="' . $url . '">' . $n . '</a>';
        echo '</div></details>';
    } else echo '<a class="btn-primary" href="login.php">Entrar</a><a href="cadastro.php">Criar cadastro</a>';
    echo botao_tema() . '</div></header>';
}
function mapa() {
    $i = require __DIR__ . '/info.php';
    return '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css"><div id="mapa" data-lat="' . h($i['lat']) . '" data-lng="' . h($i['lng']) . '">Mapa indisponível sem internet.</div>'
         . '<small>Mapa de Águas Lindas de Goiás.' . ($i['lat'] === null ? ' A sede ainda não foi marcada.' : '') . '</small><script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script><script src="assets/js/map.js"></script>';
}
function menu_lateral($u) {
    $g = [];
    if ($u['perfil'] === 'adm') {
<<<<<<< HEAD
        $g['Visão geral'] = [['home.php', '&#9638;', 'Dashboard']];
        $g['Gestão'] = [['adm.php?aba=pendentes', '&#10003;', 'Aprovações'], ['adm.php?aba=associados', '&#9733;', 'Associados'], ['adm.php?aba=moradores', '&#9786;', 'Moradores'], ['adm.php?aba=comerciantes', '&#9635;', 'Comércio']];
        $g['Conteúdo'] = [['home.php#anuncios', '&#9873;', 'Anúncios']];
        $g['Sistema'] = [['trocar_senha.php', '&#9881;', 'Minha conta']];
    } else {
        $it = [];
        if ($u['status'] === 'aceito') { $it[] = ['home.php', '&#9638;', 'Início']; $it[] = ['associado.php', '&#9733;', 'Associado']; }
        if (pode_alto_escalao($u)) $it[] = ['associacao.php', '&#9878;', 'Área da Associação'];
        $it[] = ['meus_dados.php', '&#9786;', 'Meus dados'];
        $it[] = ['meus_documentos.php', '&#9776;', 'Meus documentos'];
        if ($u['perfil'] === 'comerciante') $it[] = ['comercio.php', '&#9635;', 'Meu comércio'];
        $g['Minha área'] = $it;
        $g['Sistema'] = [['trocar_senha.php', '&#9881;', 'Minha conta']];
    }
    $g['Sistema'][] = ['index.php', '&#8962;', 'Página inicial'];
    $g['Sistema'][] = ['logout.php', '&#8617;', 'Sair'];
=======
        $g['Visão geral'] = [['home.php', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg>', 'Dashboard']];
        $g['Gestão'] = [['adm.php?aba=pendentes', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>', 'Aprovações'], ['adm.php?aba=associados', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l3 6 6 1-4.5 4 1 6-5.500-3-5.500 3 1-6L3 10l6-1z"/></svg>', 'Associados'], ['adm.php?aba=moradores', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0"/></svg>', 'Moradores'], ['adm.php?aba=comerciantes', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 10h16v10H4zM3 10l2-6h14l2 6"/></svg>', 'Comércio']];
        $g['Conteúdo'] = [['home.php#anuncios', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 21V4h13l-3 4 3 4H5"/></svg>', 'Anúncios']];
        $g['Sistema'] = [['trocar_senha.php', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9a3 3 0 100 6 3 3 0 000-6zM12 2v3M12 19v3M2 12h3M19 12h3"/></svg>', 'Minha conta']];
    } else {
        $it = [];
        if ($u['status'] === 'aceito') { $it[] = ['home.php', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg>', 'Início']; $it[] = ['associado.php', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l3 6 6 1-4.5 4 1 6-5.500-3-5.500 3 1-6L3 10l6-1z"/></svg>', 'Associado']; }
        if (pode_alto_escalao($u)) $it[] = ['associacao.php', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v18M5 7h14M5 7l-3 7h6zM19 7l-3 7h6z"/></svg>', 'Área da Associação'];
        $it[] = ['meus_dados.php', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0"/></svg>', 'Meus dados'];
        $it[] = ['meus_documentos.php', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h9l4 4v14H6zM9 12h7M9 16h7"/></svg>', 'Meus documentos'];
        if ($u['perfil'] === 'comerciante') $it[] = ['comercio.php', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 10h16v10H4zM3 10l2-6h14l2 6"/></svg>', 'Meu comércio'];
        $g['Minha área'] = $it;
        $g['Sistema'] = [['trocar_senha.php', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9a3 3 0 100 6 3 3 0 000-6zM12 2v3M12 19v3M2 12h3M19 12h3"/></svg>', 'Minha conta']];
    }
    $g['Sistema'][] = ['2fa.php', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 11h12v10H6zM8 11V7a4 4 0 018 0v4"/></svg>', 'Verificação em duas etapas'];
    $g['Sistema'][] = ['index.php', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 11l9-8 9 8M5 10v10h14V10"/></svg>', 'Página inicial'];
    $g['Sistema'][] = ['logout.php', '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 7l-5 5 5 5M4 12h11a5 5 0 015 5"/></svg>', 'Sair'];
>>>>>>> 530b0f4 (Atualização completa do CampClub)
    $pag = basename($_SERVER['SCRIPT_NAME']);
    if ($pag === 'adm.php') $pag .= '?aba=' . ($_GET['aba'] ?? 'pendentes');
    echo '<nav class="sidebar" aria-label="Menu principal">' . marca();
    foreach ($g as $cat => $itens) {
        echo '<p>' . $cat . '</p>';
        foreach ($itens as [$url, $ic, $nome]) echo '<a href="' . $url . '"' . ($url === $pag ? ' aria-current="page"' : '') . '><span aria-hidden="true">' . $ic . '</span>' . $nome . '</a>';
    }
    echo '</nav><div id="veu"></div>';
}
function cabecalho($titulo, $u = null, $largo = false, $home = false) {
    topo_html($titulo, $u ? 'app' : 'public');
    if ($u) {
        menu_lateral($u);
        echo '<header class="topbar"><button type="button" id="btnMenu" class="icon-btn" aria-label="Abrir ou recolher menu">&#9776;</button><div class="crumbs">CAMPING CLUBE / ' . h($titulo) . '</div>' . botao_tema()
           . '<details class="profile"><summary>' . h($u['perfil'] === 'adm' ? 'ADM' : explode(' ', $u['nome'])[0]) . '</summary><div><a href="trocar_senha.php">Minha conta</a><a href="logout.php">Sair</a></div></details></header>';
    } else {
        cabecalho_publico();
    }
    echo '<main class="content-wrapper"><div class="card' . ($largo ? ' wide' : ($u ? '' : ' auth')) . '">';
    if (!$home) echo '<div class="page-header"><h1>' . h($titulo) . '</h1></div>';
    mostrar_flash();
    if ($u && $u['perfil'] !== 'adm' && $u['status'] !== 'aceito') {
        if ($u['status'] === 'recusado') echo '<div class="erro"><b>Cadastro recusado.</b> Procure o ADM da associação. Você ainda pode corrigir seus dados e documentos abaixo.</div>';
        else echo '<div class="aviso"><b>Cadastro em Análise.</b> Preencha seus dados' . ($u['perfil'] === 'morador' ? ', os dados da sua moradia' : ' e os do seu comércio') . ' e envie documentos (ex.: comprovante de residência) para o ADM conferir.</div>';
    }
}
function rodape_html() {
<<<<<<< HEAD
    echo '<footer>' . marca() . '<div>Águas Lindas de Goiás, GO</div><div><a href="index.php">Início</a><a href="contatos.php">Contatos</a><a href="index.php#localizacao">Localização</a></div><div>Redes sociais: em breve</div><div>Ricardo@lexandreFA — Software Engineer</div></footer><script src="assets/js/app.js"></script></body></html>';
=======
    echo '<footer>' . marca() . '<div>Águas Lindas de Goiás, GO</div><div><a href="index.php">Início</a><a href="contatos.php">Contatos</a><a href="index.php#localizacao">Localização</a></div><div>Redes sociais: em breve</div><div>@ricardinnh_o<br>Ricardo@lexandreFA - Software Engineer</div></footer><script src="assets/js/app.js"></script></body></html>';
>>>>>>> 530b0f4 (Atualização completa do CampClub)
}
function rodape() { echo '</div></main>'; rodape_html(); }

function botao_acao($acao, $texto, $voltar) {
    return '<form method="post" action="acoes.php" class="inline">' . csrf_campo()
         . '<input type="hidden" name="acao" value="' . h($acao) . '">'
         . '<input type="hidden" name="voltar" value="' . h($voltar) . '">'
         . '<button class="sec">' . h($texto) . '</button></form>';
}
function bloco_status($u, $voltar) {
    $rot = ['aceito' => 'Cadastro Aceito', 'recusado' => 'Cadastro recusado', 'em_analise' => 'Cadastro em Análise'];
    echo '<div class="box"><b>' . $rot[$u['status']] . '</b><br>';
    switch ($u['associado_status']) {
        case 'nao': echo 'Você ainda não é associado. ' . botao_acao('solicitar_associado', 'Solicitar ser associado', $voltar); break;
        case 'em_analise': echo 'Associado: solicitação em análise.'; break;
        case 'recusado': echo 'Associado: solicitação recusada.'; break;
        case 'aceito':
            echo 'Associado nº ' . (int)$u['numero_cadastro'] . '. ';
            $a = $u['alto_escalao'];
            if ($a === 'nao') echo botao_acao('solicitar_alto', 'Solicitar acesso à área da associação', $voltar);
            elseif ($a === 'solicitado') echo 'Acesso à área da associação: aguardando o ADM.';
            elseif ($a === 'liberado') echo '<a href="associacao.php">Abrir área da associação</a>';
            else echo 'Acesso à área da associação: bloqueado.';
    }
    echo '</div>';
}

/* ---------- censo e comércio (validação + gravação) ---------- */
function ler_censo($in) {
    $q = mb_strtoupper(trim($in['quadra'] ?? '')); $l = mb_strtoupper(trim($in['lote'] ?? ''));
    $tipo = $in['tipo_moradia'] ?? '';
    $mais = (($in['mais_de_uma_casa'] ?? '0') === '1') && $tipo === 'casa';
    $casas = $mais ? (int)($in['qtd_casas'] ?? 0) : 1;
    $p = (int)($in['qtd_pessoas'] ?? 0);
    $erro = null;
    if ($q === '' || $l === '' || mb_strlen($q) > 20 || mb_strlen($l) > 20) $erro = 'Informe quadra e lote (até 20 caracteres).';
    elseif (!in_array($tipo, ['casa', 'apartamento'], true)) $erro = 'Escolha casa ou apartamento.';
    elseif ($mais && ($casas < 2 || $casas > 20)) $erro = 'Casas no terreno: informe de 2 a 20.';
    elseif ($p < 1 || $p > 50) $erro = 'Pessoas na moradia: informe de 1 a 50.';
    return [['quadra' => $q, 'lote' => $l, 'tipo' => $tipo, 'mais' => (int)$mais, 'casas' => $casas, 'pessoas' => $p], $erro];
}
function salvar_censo($pdo, $uid, $d) {
    // UNIQUE(usuario_id): reenviar o formulário (F5) só atualiza a mesma linha
    $pdo->prepare('INSERT INTO censo (usuario_id,quadra,lote,tipo_moradia,mais_de_uma_casa,qtd_casas,qtd_pessoas) VALUES (?,?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE quadra=VALUES(quadra), lote=VALUES(lote), tipo_moradia=VALUES(tipo_moradia),
        mais_de_uma_casa=VALUES(mais_de_uma_casa), qtd_casas=VALUES(qtd_casas), qtd_pessoas=VALUES(qtd_pessoas)')
        ->execute([$uid, $d['quadra'], $d['lote'], $d['tipo'], $d['mais'], $d['casas'], $d['pessoas']]);
}
function ler_comercio($in) {
    $cnpj = preg_replace('/\D/', '', $in['cnpj'] ?? '');
    $d = ['nome' => trim($in['nome_comercio'] ?? ''), 'ramo' => trim($in['ramo'] ?? ''), 'cnpj' => $cnpj,
          'endereco' => trim($in['endereco'] ?? ''), 'descricao' => trim($in['descricao'] ?? '')];
    $erro = null;
    if ($d['nome'] === '' || mb_strlen($d['nome']) > 120) $erro = 'Informe o nome do comércio (até 120 caracteres).';
    elseif ($d['ramo'] === '' || mb_strlen($d['ramo']) > 80) $erro = 'Informe o ramo (até 80 caracteres).';
    elseif ($cnpj !== '' && !validar_cnpj($cnpj)) $erro = 'CNPJ inválido (deixe em branco se não tiver).';
    elseif ($d['endereco'] === '' || mb_strlen($d['endereco']) > 200) $erro = 'Informe o local (até 200 caracteres).';
    elseif (mb_strlen($d['descricao']) > 1000) $erro = 'A descrição pode ter até 1000 caracteres.';
    return [$d, $erro];
}
function salvar_comercio($pdo, $uid, $d) {
    $pdo->prepare('INSERT INTO comercios (usuario_id,nome_comercio,ramo,cnpj,endereco,descricao) VALUES (?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE nome_comercio=VALUES(nome_comercio), ramo=VALUES(ramo), cnpj=VALUES(cnpj), endereco=VALUES(endereco), descricao=VALUES(descricao)')
        ->execute([$uid, $d['nome'], $d['ramo'], $d['cnpj'] === '' ? null : $d['cnpj'], $d['endereco'], $d['descricao']]);
}
function form_censo($c = []) {
    $tipo = $c['tipo_moradia'] ?? ''; $mais = !empty($c['mais_de_uma_casa']);
    $casas = max(2, (int)($c['qtd_casas'] ?? 2));
    echo '<label>Quadra</label><input name="quadra" maxlength="20" required value="' . h($c['quadra'] ?? '') . '">'
       . '<label>Lote</label><input name="lote" maxlength="20" required value="' . h($c['lote'] ?? '') . '">'
       . '<label>Tipo de moradia</label><select name="tipo_moradia" id="tipoMor" required>'
       . '<option value="">Selecione</option>'
       . '<option value="casa"' . ($tipo === 'casa' ? ' selected' : '') . '>Casa</option>'
       . '<option value="apartamento"' . ($tipo === 'apartamento' ? ' selected' : '') . '>Apartamento</option></select>'
       . '<input type="hidden" name="mais_de_uma_casa" id="maisFlag" value="' . ($mais ? '1' : '0') . '">'
       . '<button type="button" class="sec" id="btnMais">Casas no terreno +1</button>'
       . '<div id="boxCasas" class="hidden"><label>Quantas casas no terreno?</label>'
       . '<input type="number" name="qtd_casas" min="2" max="20" value="' . $casas . '"></div>'
       . '<label>Quantas pessoas moram com você? (contando com você)</label><input type="number" name="qtd_pessoas" min="1" max="50" required value="' . h($c['qtd_pessoas'] ?? '') . '">'
<<<<<<< HEAD
       . '<script>(function(){var t=document.getElementById("tipoMor"),f=document.getElementById("maisFlag"),b=document.getElementById("btnMais"),x=document.getElementById("boxCasas");'
=======
       . '<script nonce="' . NONCE . '">(function(){var t=document.getElementById("tipoMor"),f=document.getElementById("maisFlag"),b=document.getElementById("btnMais"),x=document.getElementById("boxCasas");'
>>>>>>> 530b0f4 (Atualização completa do CampClub)
       . 'function ui(){var casa=t.value==="casa";b.style.display=casa?"inline-block":"none";if(!casa)f.value="0";var on=f.value==="1";'
       . 'x.classList.toggle("hidden",!on);b.classList.toggle("ativo",on);b.textContent=on?"Casas no terreno +1 (ativado)":"Casas no terreno +1";}'
       . 't.addEventListener("change",ui);b.addEventListener("click",function(){f.value=f.value==="1"?"0":"1";ui();});ui();})();</script>';
}
function form_comercio($m = []) {
    echo '<label>Nome do comércio</label><input name="nome_comercio" maxlength="120" required value="' . h($m['nome_comercio'] ?? '') . '">'
       . '<label>Ramo</label><input name="ramo" maxlength="80" required value="' . h($m['ramo'] ?? '') . '">'
       . '<label>CNPJ (opcional)</label><input name="cnpj" maxlength="18" placeholder="00.000.000/0000-00" value="' . h($m['cnpj'] ?? '') . '">'
       . '<label>Local (endereço da loja ou barraquinha)</label><input name="endereco" maxlength="200" required value="' . h($m['endereco'] ?? '') . '">'
       . '<label>Descrição (opcional)</label><textarea name="descricao" rows="4" maxlength="1000">' . h($m['descricao'] ?? '') . '</textarea>';
}

/* ---------- documentos e foto do comércio ---------- */
function salvar_upload($pdo, $uid, $tipo = 'documento') {
    $f = $_FILES['documento'] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) { flash('erro', 'Escolha um arquivo.'); return; }
    if ($f['error'] !== UPLOAD_ERR_OK) { flash('erro', 'Falha no envio do arquivo (limite do servidor?).'); return; }
    if ($f['size'] > 5 * 1024 * 1024) { flash('erro', 'Arquivo maior que 5 MB.'); return; }
    $tipos = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
    if ($tipo === 'foto_comercio') unset($tipos['application/pdf']);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($tipos[$mime])) { flash('erro', $tipo === 'foto_comercio' ? 'A foto precisa ser JPG ou PNG.' : 'Envie apenas PDF, JPG ou PNG.'); return; }
    $dir = __DIR__ . '/uploads';
    if (!is_dir($dir)) { mkdir($dir, 0755, true); file_put_contents($dir . '/.htaccess', "Require all denied\n"); }
    $nome = bin2hex(random_bytes(16)) . '.' . $tipos[$mime];
    if (!move_uploaded_file($f['tmp_name'], "$dir/$nome")) { flash('erro', 'Não foi possível salvar o arquivo.'); return; }
    if ($tipo === 'foto_comercio') {   // só existe 1 foto: a nova substitui a antiga
        $q = $pdo->prepare("SELECT id, arquivo FROM documentos WHERE usuario_id=? AND tipo='foto_comercio'"); $q->execute([$uid]);
        foreach ($q as $old) { @unlink("$dir/" . basename($old['arquivo'])); $pdo->prepare('DELETE FROM documentos WHERE id=?')->execute([$old['id']]); }
    }
    $pdo->prepare('INSERT INTO documentos (usuario_id,tipo,nome_original,arquivo) VALUES (?,?,?,?)')
        ->execute([$uid, $tipo, mb_substr(basename($f['name']), 0, 150), $nome]);
    flash('ok', $tipo === 'foto_comercio' ? 'Foto do comércio enviada.' : 'Documento enviado.');
}
function secao_documentos($pdo, $uid, $voltar, $editavel = true) {
    $q = $pdo->prepare("SELECT * FROM documentos WHERE usuario_id = ? AND tipo='documento' ORDER BY id DESC");
    $q->execute([$uid]);
    if ($editavel) {
        echo '<form method="post" action="acoes.php" enctype="multipart/form-data">' . csrf_campo()
           . '<input type="hidden" name="acao" value="upload"><input type="hidden" name="voltar" value="' . h($voltar) . '">'
           . '<input type="file" name="documento" accept=".pdf,.jpg,.jpeg,.png"><button class="sec">Enviar documento (PDF/JPG/PNG até 5 MB)</button></form>';
    }
    echo '<ul>';
    foreach ($q as $d) {
        echo '<li><a href="download.php?id=' . (int)$d['id'] . '">' . h($d['nome_original']) . '</a> <small>' . h($d['criado_em']) . '</small>';
        if ($editavel) {
            echo ' <form method="post" action="acoes.php" class="inline">' . csrf_campo()
               . '<input type="hidden" name="acao" value="remover_doc"><input type="hidden" name="id" value="' . (int)$d['id'] . '">'
               . '<input type="hidden" name="voltar" value="' . h($voltar) . '"><button class="sec">remover</button></form>';
        }
        echo '</li>';
    }
    echo '</ul>';
}
function docs_links($pdo, $uid) {
    $q = $pdo->prepare('SELECT id, tipo, nome_original FROM documentos WHERE usuario_id=? ORDER BY id'); $q->execute([$uid]);
    $o = [];
    foreach ($q as $d) $o[] = '<a href="download.php?id=' . (int)$d['id'] . '">' . h($d['tipo'] === 'foto_comercio' ? 'Foto do comércio' : $d['nome_original']) . '</a>';
    return $o ? implode('<br>', $o) : '-';
}

/* ---------- totais e estatísticas (só ADM e alto escalão) ---------- */
function totais($pdo) {
    // por lote: casas = maior valor entre "casas informadas" e "moradores-casa" -> sem inflar com duplicatas
    $t = $pdo->query("SELECT COUNT(*) AS lotes, COALESCE(SUM(casas),0) AS casas, COALESCE(SUM(casas>1),0) AS lotes_multi,
            COALESCE(SUM(aptos),0) AS aptos, COALESCE(SUM(pessoas),0) AS pessoas FROM (
          SELECT c.quadra, c.lote,
            GREATEST(COALESCE(MAX(CASE WHEN c.tipo_moradia='casa' THEN c.qtd_casas END),0), SUM(c.tipo_moradia='casa')) AS casas,
            SUM(c.tipo_moradia='apartamento') AS aptos, SUM(c.qtd_pessoas) AS pessoas
          FROM censo c JOIN usuarios u ON u.id=c.usuario_id WHERE u.status='aceito' GROUP BY c.quadra, c.lote) t")->fetch();
    $t['moradores'] = (int)$pdo->query("SELECT COUNT(*) FROM usuarios WHERE perfil='morador' AND status='aceito'")->fetchColumn();
    $t['comerciantes'] = (int)$pdo->query("SELECT COUNT(*) FROM usuarios WHERE perfil='comerciante' AND status='aceito'")->fetchColumn();
    $t['associados'] = (int)$pdo->query("SELECT COUNT(*) FROM usuarios WHERE associado_status='aceito'")->fetchColumn();
    // idades dos cadastrados aceitos: adolescente < 18, adulto 18-59, idoso 60+
    $i = $pdo->query("SELECT ROUND(AVG(idade),1) AS media, COALESCE(SUM(idade<18),0) AS adol, COALESCE(SUM(idade BETWEEN 18 AND 59),0) AS adultos,
            COALESCE(SUM(idade>=60),0) AS idosos FROM usuarios WHERE status='aceito' AND perfil<>'adm' AND idade IS NOT NULL")->fetch();
    return $t + ['idade_media' => $i['media'], 'adol' => (int)$i['adol'], 'adultos' => (int)$i['adultos'], 'idosos' => (int)$i['idosos']];
}
function bloco_totais($t) {
    $l = ['pessoas' => 'Pessoas no Camping Club', 'casas' => 'Casas', 'aptos' => 'Apartamentos', 'lotes' => 'Lotes com cadastro',
          'lotes_multi' => 'Lotes com mais de uma casa', 'moradores' => 'Moradores', 'comerciantes' => 'Comerciantes', 'associados' => 'Associados',
          'idade_media' => 'Idade média', 'adol' => 'Adolescentes (até 17)', 'adultos' => 'Adultos (18 a 59)', 'idosos' => 'Idosos (60+)'];
    echo '<div class="tiles">';
    foreach ($l as $k => $nome) {
        $v = $t[$k] === null ? '-' : $t[$k];
        echo '<div class="tile' . ($k === 'pessoas' ? ' big' : '') . '"><b>' . h($v) . '</b><span>' . h($nome) . '</span></div>';
    }
    echo '</div><small>Totais contam só cadastros aceitos. As faixas etárias usam a idade informada por cada cadastrado.</small>';
}
