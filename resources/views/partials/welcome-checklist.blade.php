<style>
.ckb{display:flex;flex-wrap:wrap;gap:28px;align-items:center;justify-content:space-between;padding:36px;border-radius:22px;background:linear-gradient(120deg,#10183a,#0b1020);border:1px solid #223061}
.ckb h3{margin:0 0 6px;color:#fff;font-size:1.5rem;font-weight:800}
.ckb p{margin:0;max-width:440px}
.ckb form{display:flex;flex-wrap:wrap;gap:10px;flex:1;min-width:280px;max-width:520px}
.ckb input[type=text],.ckb input[type=tel]{flex:1 1 180px;padding:13px 15px;border-radius:12px;border:1px solid #2a3558;background:#05070d;color:#fff;font-size:1rem;font-family:inherit}
.ckb .dm-hp{position:absolute!important;left:-9999px!important;opacity:0}
#ckMsg{flex:1 0 100%;font-size:.95rem}
#ckMsg.ok{color:#4ade80}#ckMsg.ok a{color:#fff;font-weight:700;text-decoration:underline}#ckMsg.err{color:#f87171}
</style>
<section class="dps" style="padding:56px 0" id="checklist">
    <div class="dps-wrap">
        <div class="ckb rv">
            <div>
                <h3>Free: Shop Stock Control Checklist</h3>
                <p>A daily, weekly and monthly routine to cut stock losses. Printable and free.</p>
            </div>
            <form id="ckForm" action="{{ url('/demo-request') }}" method="POST">
                @csrf
                <div class="dm-hp" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                <input type="hidden" name="business_type" value="Checklist download">
                <input type="hidden" name="message" value="Requested the stock control checklist">
                <input type="text" name="name" required maxlength="120" placeholder="Your name">
                <input type="tel" name="phone" required maxlength="20" placeholder="Phone number">
                <button type="submit" class="dps-btn">Get the checklist</button>
                <div id="ckMsg" role="status"></div>
            </form>
        </div>
    </div>
</section>
<script>
(function(){
  var f=document.getElementById('ckForm');if(!f)return;
  f.addEventListener('submit',function(e){
    e.preventDefault();
    var b=f.querySelector('button[type=submit]'),m=document.getElementById('ckMsg');
    b.disabled=true;m.className='';m.textContent='';
    fetch(f.action,{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:new FormData(f)})
    .then(function(r){return r.json().then(function(j){return {ok:r.ok,j:j}})})
    .then(function(x){
      if(x.ok){
        m.className='ok';
        m.innerHTML='Thank you! <a href="{{ url('/stock-control-checklist') }}" target="_blank" rel="noopener">Open your checklist</a>';
        window.dpTrack&&dpTrack('lead',{form:'checklist'});
        f.reset();
      }else{m.className='err';m.textContent='Please check your name and phone number and try again.';}
    })
    .catch(function(){m.className='err';m.textContent='Network error. Please try again.';})
    .finally(function(){b.disabled=false;});
  });
})();
</script>
