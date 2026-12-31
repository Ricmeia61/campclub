<?php
// Tabela de usuários do ADM: selects salvam NA HORA (sem botão OK), em qualquer linha, em qualquer ordem
function rot_status() { return ['em_analise' => 'Em análise', 'aceito' => 'Aceito', 'recusado' => 'Recusado']; }
function rot_assoc()  { return ['nao' => 'Não é associado', 'em_analise' => 'Em análise', 'aceito' => 'Aceito', 'recusado' => 'Recusado']; }
function rot_alto()   { return ['nao' => 'Sem acesso', 'solicitado' => 'Pediu acesso', 'liberado' => 'Liberado', 'bloqueado' => 'Bloqueado']; }

function sel_auto($id, $acao, $atual, $opc) {
    $s = '<select class="auto" data-id="' . (int)$id . '" data-acao="' . h($acao) . '" data-atual="' . h($atual) . '">';
    foreach ($opc as $k => $n) {
        $dis = ($k === 'solicitado') ? ' disabled' : '';
        $s .= '<option value="' . h($k) . '"' . ($k === $atual ? ' selected' : '') . $dis . '>' . h($n) . '</option>';
    }
    return $s . '</select><span class="st"></span>';
}
function consulta_usuarios($pdo, $filtro = '', $ordem = 'DESC') {
    $ordem = $ordem === 'ASC' ? 'ASC' : 'DESC';
    return $pdo->query("SELECT u.*, c.quadra, c.lote, c.tipo_moradia, c.qtd_casas, c.qtd_pessoas, m.nome_comercio, m.ramo
        FROM usuarios u LEFT JOIN censo c ON c.usuario_id=u.id LEFT JOIN comercios m ON m.usuario_id=u.id
        WHERE u.perfil<>'adm' $filtro ORDER BY u.id $ordem")->fetchAll();
}
function tabela_usuarios($pdo, $rows, $editavel) {
    if ($editavel) {
        echo '<div class="bar"><input id="busca" placeholder="Buscar nome, e-mail, quadra..."> '
           . '<button type="button" class="lote" data-valor="aceito">Aceitar selecionados</button>'
           . '<button type="button" class="lote" data-valor="recusado">Recusar selecionados</button>'
           . '<button type="button" class="lote" data-valor="em_analise">Voltar p/ análise</button></div>';
    }
    echo '<div class="scroll"><table class="tb"><tr>' . ($editavel ? '<th><input type="checkbox" id="todos"></th>' : '')
       . '<th>#</th><th>Nome / contato</th><th>Dados (conferir moradia)</th><th>Cadastro</th><th>Associado</th><th>Área da associação</th><th>Docs</th>'
       . ($editavel ? '<th></th>' : '') . '</tr>';
    foreach ($rows as $x) {
        $dados = $x['perfil'] === 'morador'
            ? ($x['quadra'] ? 'Q ' . h($x['quadra']) . ' L ' . h($x['lote']) . '<br>' . h($x['tipo_moradia']) . ', ' . (int)$x['qtd_casas'] . ' casa(s), ' . (int)$x['qtd_pessoas'] . ' pessoa(s)' : '<i>sem dados da moradia</i>')
            : ($x['nome_comercio'] ? h($x['nome_comercio']) . '<br>' . h($x['ramo']) : '<i>sem dados do comércio</i>');
        echo '<tr data-id="' . (int)$x['id'] . '">' . ($editavel ? '<td><input type="checkbox" class="sel"></td>' : '')
           . '<td>' . (int)$x['id'] . '</td><td><b>' . h($x['nome']) . '</b> (' . h($x['perfil']) . ($x['idade'] ? ', ' . (int)$x['idade'] . ' anos' : '') . ')<br>'
           . h($x['email']) . '<br>' . h($x['telefone']) . '</td><td>' . $dados . '</td><td>';
        echo $editavel ? sel_auto($x['id'], 'cadastro', $x['status'], rot_status()) : h(rot_status()[$x['status']]);
        echo '</td><td><span class="num">' . ($x['numero_cadastro'] ? 'nº ' . (int)$x['numero_cadastro'] : '') . '</span><br>';
        echo $editavel ? sel_auto($x['id'], 'associado', $x['associado_status'], rot_assoc()) : h(rot_assoc()[$x['associado_status']]);
        echo '</td><td>';
        echo $editavel ? sel_auto($x['id'], 'alto', $x['alto_escalao'], rot_alto()) : h(rot_alto()[$x['alto_escalao']]);
        echo '</td><td>' . docs_links($pdo, $x['id']) . '</td>'
           . ($editavel ? '<td><a href="adm_editar.php?id=' . (int)$x['id'] . '">Editar</a></td>' : '') . '</tr>';
    }
    if (!$rows) echo '<tr><td colspan="9"><i>Nada por aqui.</i></td></tr>';
    echo '</table></div><div id="toast"></div>';
    if ($editavel) adm_js();
}
function adm_js() {
<<<<<<< HEAD
    echo '<script>(function(){var CSRF=' . json_encode(csrf_token()) . ';var tt;
=======
    echo '<script nonce="' . NONCE . '">(function(){var CSRF=' . json_encode(csrf_token()) . ';var tt;
>>>>>>> 530b0f4 (Atualização completa do CampClub)
function toast(t){var e=document.getElementById("toast");e.textContent=t;e.style.display="block";clearTimeout(tt);tt=setTimeout(function(){e.style.display="none"},3500);}
function enviar(d,cb){var fd=new FormData();for(var k in d){if(Array.isArray(d[k])){d[k].forEach(function(v){fd.append(k+"[]",v)});}else fd.append(k,d[k]);}fd.append("csrf",CSRF);
fetch("adm_acao.php",{method:"POST",body:fd,credentials:"same-origin",headers:{"X-Requested-With":"fetch"}}).then(function(r){return r.json()}).then(cb).catch(function(){cb({ok:false,msg:"Falha de conexão."})});}
function marca(sel,txt,erro){var s=sel.parentNode.querySelector(".st");if(!s)return;s.textContent=txt;s.className="st"+(erro?" x":"");}
document.querySelectorAll("select.auto").forEach(function(sel){sel.addEventListener("change",function(){
 enviar({acao:sel.dataset.acao,id:sel.dataset.id,valor:sel.value},function(r){
  if(r.ok){sel.dataset.atual=sel.value;marca(sel,"✓ salvo");if(r.numero){var n=sel.closest("tr").querySelector(".num");if(n)n.textContent="nº "+r.numero;}
   if(r.alto){var a=sel.closest("tr").querySelector("select[data-acao=alto]");if(a){a.value=r.alto;a.dataset.atual=r.alto;}}}
  else{sel.value=sel.dataset.atual;marca(sel,"✗ "+r.msg,true);toast(r.msg);}});});});
var todos=document.getElementById("todos");if(todos)todos.addEventListener("change",function(){document.querySelectorAll("tr[data-id]").forEach(function(tr){if(tr.style.display!=="none")tr.querySelector(".sel").checked=todos.checked;});});
document.querySelectorAll("button.lote").forEach(function(b){b.addEventListener("click",function(){
 var trs=[].filter.call(document.querySelectorAll("tr[data-id]"),function(tr){return tr.querySelector(".sel").checked;});
 if(!trs.length){toast("Marque pelo menos um cadastro.");return;}
 var ids=trs.map(function(tr){return tr.dataset.id;});
 enviar({acao:"cadastro_lote",valor:b.dataset.valor,ids:ids},function(r){
  if(r.ok){trs.forEach(function(tr){var s=tr.querySelector("select[data-acao=cadastro]");s.value=b.dataset.valor;s.dataset.atual=b.dataset.valor;marca(s,"✓ salvo");tr.querySelector(".sel").checked=false;});toast(r.msg);}
  else toast(r.msg);});});});
var bu=document.getElementById("busca");if(bu)bu.addEventListener("input",function(){var q=bu.value.toLowerCase();document.querySelectorAll("tr[data-id]").forEach(function(tr){tr.style.display=tr.textContent.toLowerCase().indexOf(q)>-1?"":"none";});});
})();</script>';
}
