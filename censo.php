<?php
require 'config.php';
exigir_login();
$msg = ''; $erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quadra = trim($_POST['quadra'] ?? '');
    $lote = trim($_POST['lote'] ?? '');
    $tipo = $_POST['tipo_moradia'] ?? '';
    $mais = ($_POST['mais_de_uma_casa'] ?? 'nao') === 'sim' ? 1 : 0;
    $qtdCasas = $mais ? max(2, (int)($_POST['qtd_casas'] ?? 2)) : 1;
    $pessoas = (int)($_POST['qtd_pessoas'] ?? 0);

    if ($quadra === '' || $lote === '' || !in_array($tipo, ['casa','apartamento']) || $pessoas < 1) {
        $erro = 'Preencha todos os campos.';
    } else {
        $ins = $pdo->prepare('INSERT INTO censo (usuario_id,quadra,lote,tipo_moradia,mais_de_uma_casa_no_lote,qtd_casas_no_lote,qtd_pessoas) VALUES (?,?,?,?,?,?,?)');
        $ins->execute([$_SESSION['usuario_id'], $quadra, $lote, $tipo, $mais, $qtdCasas, $pessoas]);
        $msg = 'Resposta salva no banco de dados!';
    }
}

$resumo = $pdo->query("SELECT COUNT(*) AS registros, COALESCE(SUM(qtd_pessoas),0) AS pessoas,
  SUM(tipo_moradia='casa') AS casas, SUM(tipo_moradia='apartamento') AS aptos,
  SUM(mais_de_uma_casa_no_lote) AS lotes_multi FROM censo")->fetch();
$meus = $pdo->prepare('SELECT * FROM censo WHERE usuario_id = ? ORDER BY id DESC LIMIT 10');
$meus->execute([$_SESSION['usuario_id']]);

cabecalho('Censo do Campclub');
echo '<p>Olá, <b>' . h($_SESSION['usuario_nome']) . '</b> · <a href="logout.php">Sair</a></p>';
if ($msg) echo '<div class="ok">' . h($msg) . '</div>';
if ($erro) echo '<div class="erro">' . h($erro) . '</div>';
?>
<form method="post">
  <label>Quadra</label><input name="quadra" required>
  <label>Lote</label><input name="lote" required>

  <label>Qual o tipo de moradia?</label>
  <select name="tipo_moradia" required>
    <option value="">Selecione</option>
    <option value="casa">Casa</option>
    <option value="apartamento">Apartamento</option>
  </select>

  <label>Tem mais de uma casa no lote?</label>
  <select name="mais_de_uma_casa" id="mais">
    <option value="nao">Não</option>
    <option value="sim">Sim</option>
  </select>

  <div id="boxCasas" class="hidden">
    <label>Quantas casas no lote?</label>
    <input type="number" name="qtd_casas" id="qtdCasas" min="2" value="2">
  </div>

  <label>Quantas pessoas moram nesta casa/apartamento?</label>
  <input type="number" name="qtd_pessoas" min="1" required>
  <button>Salvar resposta</button>
</form>

<h3>Resumo geral (teste)</h3>
<p>Registros: <b><?= (int)$resumo['registros'] ?></b> · Pessoas: <b><?= (int)$resumo['pessoas'] ?></b><br>
Casas: <b><?= (int)$resumo['casas'] ?></b> · Apartamentos: <b><?= (int)$resumo['aptos'] ?></b> ·
Lotes com +1 casa: <b><?= (int)$resumo['lotes_multi'] ?></b></p>

<h3>Minhas últimas respostas</h3>
<table><tr><th>Quadra/Lote</th><th>Tipo</th><th>Casas</th><th>Pessoas</th></tr>
<?php foreach ($meus as $r): ?>
<tr><td><?= h($r['quadra']) ?>/<?= h($r['lote']) ?></td><td><?= h($r['tipo_moradia']) ?></td>
<td><?= (int)$r['qtd_casas_no_lote'] ?></td><td><?= (int)$r['qtd_pessoas'] ?></td></tr>
<?php endforeach; ?></table>

<script>
const mais = document.getElementById('mais'), box = document.getElementById('boxCasas');
mais.addEventListener('change', () => box.classList.toggle('hidden', mais.value !== 'sim'));
</script>
<?php rodape();
