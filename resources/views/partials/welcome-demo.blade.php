@php $wa = '254712328150'; @endphp
<style>
.dm-grid{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center}
.dm-copy h2{margin:0 0 14px;color:#fff;font-size:clamp(1.7rem,3.2vw,2.4rem);font-weight:800;line-height:1.2}
.dm-copy p{line-height:1.75;margin:0 0 22px}
.dm-copy ul{list-style:none;margin:0 0 26px;padding:0}
.dm-copy li{padding:0 0 12px 30px;position:relative;color:#cdd5ea}
.dm-copy li::before{content:"\2713";position:absolute;left:0;top:0;width:20px;height:20px;border-radius:50%;background:#2563eb;color:#fff;font-size:.72rem;display:flex;align-items:center;justify-content:center}
.dm-form{padding:34px;border-radius:22px;background:linear-gradient(160deg,#10183a,#0b1020);border:1px solid #1c2440;box-shadow:0 24px 60px rgba(37,99,235,.2)}
.dm-form label{display:block;margin:0 0 6px;font-size:.85rem;font-weight:600;color:#cdd5ea}
.dm-form input,.dm-form select,.dm-form textarea{width:100%;box-sizing:border-box;padding:13px 15px;margin-bottom:16px;border-radius:12px;border:1px solid #2a3558;background:#05070d;color:#fff;font-size:1rem;font-family:inherit;outline:none}
.dm-form input:focus,.dm-form select:focus,.dm-form textarea:focus{border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.25)}
.dm-form textarea{min-height:90px;resize:vertical}
.dm-form .dps-btn{width:100%}
.dm-hp{position:absolute!important;left:-9999px!important;opacity:0;height:0;width:0}
#demoMsg{margin-top:14px;font-size:.95rem;line-height:1.6}
#demoMsg.ok{color:#4ade80}
#demoMsg.ok a{color:#fff;font-weight:700;text-decoration:underline}
#demoMsg.err{color:#f87171}
@media(max-width:860px){.dm-grid{grid-template-columns:1fr;gap:32px}.dm-form{padding:24px}}
</style>
<section class="dps alt" id="demo">
    <div class="dps-wrap">
        <div class="dm-grid">
            <div class="dm-copy rv">
                <span class="dps-k">Free demo</span>
                <h2>See DantePOS running your kind of business</h2>
                <p>Tell us about your shop. We will call you, show you the system and set up a trial for your products.</p>
                <ul>
                    <li>Live walkthrough tailored to your industry</li>
                    <li>Help importing your products and prices</li>
                    <li>Staff training included when you go live</li>
                </ul>
                <a class="dps-btn ghost" href="https://wa.me/{{ $wa }}?text={{ urlencode('Hello DantePOS, I would like a demo.') }}" target="_blank" rel="noopener">Prefer WhatsApp? Chat now</a>
            </div>
            <form class="dm-form rv" id="demoForm" action="{{ url('/demo-request') }}" method="POST" style="transition-delay:120ms">
                @csrf
                <div class="dm-hp" aria-hidden="true"><label>Website</label><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                <label for="dmName">Your name</label>
                <input id="dmName" name="name" type="text" required maxlength="120" placeholder="e.g. Jane Wanjiku">
                <label for="dmPhone">Phone number</label>
                <input id="dmPhone" name="phone" type="tel" required maxlength="20" placeholder="e.g. 0712 345 678">
                <label for="dmType">Business type</label>
                <select id="dmType" name="business_type" required>
                    <option value="" disabled selected>Select your business</option>
                    @foreach (['Supermarket', 'Pharmacy', 'Hardware Shop', 'Beauty Salon', 'Retail Shop', 'Wholesale / Warehouse', 'Other'] as $t)
                        <option>{{ $t }}</option>
                    @endforeach
                </select>
                <label for="dmMsg">Anything we should know? (optional)</label>
                <textarea id="dmMsg" name="message" maxlength="1000" placeholder="Number of branches, current system, etc."></textarea>
                <button type="submit" class="dps-btn">Request My Demo</button>
                <div id="demoMsg" role="status"></div>
            </form>
        </div>
    </div>
</section>
<script>
(function(){
  var f=document.getElementById('demoForm'); if(!f) return;
  f.addEventListener('submit',function(e){
    e.preventDefault();
    var b=f.querySelector('button[type=submit]'),m=document.getElementById('demoMsg');
    b.disabled=true;b.textContent='Sending...';m.className='';m.textContent='';
    fetch(f.action,{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:new FormData(f)})
    .then(function(r){return r.json().then(function(j){return {ok:r.ok,j:j}})})
    .then(function(x){
      if(x.ok){
        var d=Object.fromEntries(new FormData(f));
        var t='Hello DantePOS, I am '+d.name+' ('+d.business_type+'). Phone: '+d.phone+'. I would like a demo.';
        m.className='ok';
        m.innerHTML='Thank you! We will call you shortly. <a href="https://wa.me/{{ $wa }}?text='+encodeURIComponent(t)+'" target="_blank" rel="noopener">Chat on WhatsApp now</a>';
        f.reset();
        window.dpTrack&&dpTrack('lead',{form:'demo',type:d.business_type});
      }else{
        m.className='err';
        m.textContent=(x.j&&x.j.message)||'Please check your details and try again.';
      }
    })
    .catch(function(){m.className='err';m.textContent='Network error. Please try again or message us on WhatsApp.';})
    .finally(function(){b.disabled=false;b.textContent='Request My Demo';});
  });
})();
</script>
