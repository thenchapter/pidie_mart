{{-- Pemilih lokasi: $id (unik), $lat, $lng --}}
<div id="{{ $id }}" style="height:260px" class="rounded border" aria-label="Peta pemilih lokasi"></div>
<div class="d-flex flex-wrap align-items-center gap-2 mt-2">
 <button type="button" class="btn btn-sm btn-outline-secondary" id="{{ $id }}-gps"><i class="fa-solid fa-location-crosshairs"></i> Gunakan lokasi saya</button>
 <span class="small text-muted">Klik peta atau geser pin untuk menandai lokasi.</span>
</div>
<input type="hidden" name="latitude" id="{{ $id }}-lat" value="{{ $lat ?? '' }}">
<input type="hidden" name="longitude" id="{{ $id }}-lng" value="{{ $lng ?? '' }}">
@push('scripts')
<script>
(function(){
 var id=@json($id), center=@json(config('pidiemart.map_center')), shop=@json($shop ?? null);
 if(shop){center=[shop.lat,shop.lng];}
 var latEl=document.getElementById(id+'-lat'), lngEl=document.getElementById(id+'-lng');
 var lat=parseFloat(latEl.value), lng=parseFloat(lngEl.value), has=!isNaN(lat)&&!isNaN(lng);
 var map=L.map(id).setView(has?[lat,lng]:center, has?16:12);
 L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; OpenStreetMap'}).addTo(map);
 if(shop){
  L.marker([shop.lat,shop.lng],{icon:L.divIcon({className:'',html:'<div class="shop-pin"><i class="fa-solid fa-basket-shopping"></i></div>',iconSize:[40,40],iconAnchor:[8,40]})}).addTo(map).bindPopup(shop.name);
  L.circle([shop.lat,shop.lng],{radius:shop.radiusM,color:'#1b5e20',weight:2,fillColor:'#3d8b40',fillOpacity:.1,interactive:false}).addTo(map);
 }
 var m=null;
 function setPin(a,b){
  latEl.value=a.toFixed(6); lngEl.value=b.toFixed(6);
  if(m){m.setLatLng([a,b]);}else{m=L.marker([a,b],{draggable:true}).addTo(map);m.on('dragend',function(){var p=m.getLatLng();setPin(p.lat,p.lng);});}
 }
 if(has) setPin(lat,lng);
 map.on('click',function(e){setPin(e.latlng.lat,e.latlng.lng);});
 document.getElementById(id+'-gps').addEventListener('click',function(){
  if(!navigator.geolocation){alert('Peramban tidak mendukung lokasi.');return;}
  navigator.geolocation.getCurrentPosition(function(p){setPin(p.coords.latitude,p.coords.longitude);map.setView([p.coords.latitude,p.coords.longitude],16);},function(){alert('Lokasi tidak bisa dibaca. Tandai manual di peta.');});
 });
 window.pmMaps=window.pmMaps||{}; window.pmMaps[id]=map;
})();
</script>
@endpush
