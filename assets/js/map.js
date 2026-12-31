(function(){var e=document.getElementById('mapa');if(!e||!window.L)return;e.textContent='';
var tem=e.dataset.lat!==''&&e.dataset.lng!=='',c=tem?[+e.dataset.lat,+e.dataset.lng]:[-15.7617,-48.2817];
var m=L.map(e,{scrollWheelZoom:false}).setView(c,tem?16:13);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; OpenStreetMap'}).addTo(m);
if(tem)L.marker(c).addTo(m).bindPopup('CAMPING CLUBE').openPopup();})();
