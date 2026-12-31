(function(){
var d=document,r=d.documentElement,b=d.body;
function on(id,f){var e=d.getElementById(id);if(e)e.addEventListener('click',f);}
on('tema',function(){var t=r.dataset.theme==='dark'?'light':'dark';r.dataset.theme=t;try{localStorage.setItem('cc-tema',t)}catch(e){}});
function menu(){var c=matchMedia('(max-width:860px)').matches?'menu-open':'shell-off';b.classList.toggle(c);}
on('btnMenu',menu);on('veu',function(){b.classList.remove('menu-open')});
d.addEventListener('keydown',function(e){if(e.key==='Escape')b.classList.remove('menu-open')});
d.addEventListener('click',function(e){
  var a=e.target.closest('a[href]');
  if(!a||e.defaultPrevented||e.button||e.ctrlKey||e.metaKey||e.shiftKey||e.altKey||a.target||a.hasAttribute('download'))return;
  if(a.origin!==location.origin||a.pathname.indexOf('download.php')>-1||(a.hash&&a.pathname===location.pathname))return;
  b.classList.add('leaving');
});
addEventListener('pageshow',function(){b.classList.remove('leaving')});
})();
(function(){var d=document,h=d.querySelector('header.site');
if(h){var s=function(){h.classList.toggle('rolado',scrollY>20)};addEventListener('scroll',s,{passive:true});s();
d.getElementById('btnNav').addEventListener('click',function(){h.classList.toggle('aberto')});}
d.querySelectorAll('[data-olho]').forEach(function(b){b.addEventListener('click',function(){var i=d.getElementById(b.dataset.olho),v=i.type==='password';i.type=v?'text':'password';b.textContent=v?'Ocultar':'Mostrar';});});})();
