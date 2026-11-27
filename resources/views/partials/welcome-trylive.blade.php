@php
$u  = config('landing.demo_url') ?: url('/login');
$du = config('landing.demo_user');
$dp = config('landing.demo_pass');
$wa = config('landing.whatsapp');
@endphp
<style>
.tl-box{display:flex;flex-wrap:wrap;gap:20px;align-items:center;justify-content:space-between;padding:30px 34px;border-radius:20px;background:#0b1020;border:1px solid #223061}
.tl-box h3{margin:0 0 4px;color:#fff;font-size:1.4rem;font-weight:800}
.tl-box p{margin:0}
.tl-modal{position:fixed;inset:0;z-index:10000;display:flex;align-items:center;justify-content:center;padding:20px;background:rgba(0,0,0,.72)}
.tl-modal[hidden]{display:none}
.tl-card{position:relative;width:100%;max-width:440px;padding:32px;border-radius:20px;background:#0b1020;border:1px solid #2a3558;color:#cdd5ea}
.tl-card h3{margin:0 0 10px;color:#fff;font-size:1.4rem}
.tl-x{position:absolute;right:14px;top:10px;background:none;border:0;color:#a8b0c3;font-size:1.8rem;cursor:pointer}
.tl-cred{display:grid;gap:10px;margin:16px 0 22px}
.tl-cred div{padding:12px 14px;border-radius:12px;background:#05070d;border:1px solid #1c2440}
.tl-cred span{display:block;font-size:.75rem;text-transform:uppercase;letter-spacing:.1em;color:#7f8aa8}
.tl-cred b{color:#fff;font-size:1.05rem;word-break:break-all}
</style>
<section class="dps" style="padding:56px 0" id="try-live">
    <div class="dps-wrap">
        <div class="tl-box rv">
            <div>
                <h3>See the real system, not a slideshow</h3>
                <p>Open the live demo and try a sale, check stock and view reports yourself.</p>
            </div>
            <a class="dps-btn" href="{{ $u }}" data-trylive>Try the Live Demo</a>
        </div>
    </div>
</section>
<div class="tl-modal" id="tlModal" hidden>
    <div class="tl-card" role="dialog" aria-modal="true" aria-labelledby="tlTitle">
        <button type="button" class="tl-x" data-tlclose aria-label="Close">&times;</button>
        <h3 id="tlTitle">Live demo</h3>
        @if ($du && $dp)
            <p>Sign in with these demo details and explore. Please do not enter real customer data.</p>
            <div class="tl-cred"><div><span>Username</span><b>{{ $du }}</b></div><div><span>Password</span><b>{{ $dp }}</b></div></div>
            <a class="dps-btn" href="{{ $u }}" target="_blank" rel="noopener">Open the demo</a>
        @else
            <p>Demo access is shared on request. Message us and we will send you a login right away.</p>
            <a class="dps-btn" style="margin-top:14px" href="https://wa.me/{{ $wa }}?text={{ urlencode('Hello DantePOS, please send me demo access.') }}" target="_blank" rel="noopener">Ask for demo access</a>
        @endif
    </div>
</div>
<script>
(function(){
  var m=document.getElementById('tlModal');if(!m)return;
  function open(){m.hidden=false;}
  function close(){m.hidden=true;}
  document.addEventListener('click',function(e){
    if(e.target.closest('[data-trylive]')){e.preventDefault();open();return;}
    if(e.target.closest('[data-tlclose]')||e.target===m){close();}
  });
  document.addEventListener('keydown',function(e){if(e.key==='Escape')close();});
})();
</script>
