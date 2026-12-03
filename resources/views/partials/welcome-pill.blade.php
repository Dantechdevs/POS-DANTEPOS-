<style>
.rot .pill{background-size:cover!important;background-position:center!important;background-repeat:no-repeat!important;background-color:#0b1020!important;transition:background-image .3s}
.rot .pill::before,.rot .pill::after{display:none!important}
.rot .pill img{display:none!important}
</style>
<script>
(function(){
  var base={!! json_encode(asset('images/industries')) !!};
  var map={'Supermarket':'supermarket','Retail Shop':'retail','Pharmacy':'pharmacy','Hardware Store':'hardware','Salon':'beauty-salon','Wholesale':'wholesale'};
  Object.keys(map).forEach(function(k){var im=new Image();im.src=base+'/'+map[k]+'.jpg';});
  function apply(){
    var el=document.getElementById('rw'),pill=document.querySelector('.rot .pill');
    if(!el||!pill)return;
    var f=map[el.textContent.trim()];
    if(f){pill.style.setProperty('background-image','url('+base+'/'+f+'.jpg)','important');}
  }
  function init(){
    var el=document.getElementById('rw');if(!el)return;
    apply();
    new MutationObserver(apply).observe(el,{childList:true,characterData:true,subtree:true});
  }
  document.readyState!=='loading'?init():document.addEventListener('DOMContentLoaded',init);
})();
</script>
