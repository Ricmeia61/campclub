var s=document.getElementById('senha'),o=document.getElementById('olho'),b=document.getElementById('entrar');
o.onclick=function(){var v=s.type==='password';s.type=v?'text':'password';o.textContent=v?'Ocultar':'Mostrar';o.setAttribute('aria-pressed',v)};
document.getElementById('f').onsubmit=function(){b.disabled=true;b.textContent='Entrando...'};
addEventListener('pageshow',function(){b.disabled=false;b.textContent='Entrar'});
