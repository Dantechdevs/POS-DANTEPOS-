@php $demoUrl = config('landing.demo_url') ?: url('/login'); @endphp
<style>
.hx{position:relative;overflow:hidden;background:#000;padding:130px 0 90px}
.hx::before{content:"";position:absolute;width:760px;height:760px;right:-200px;top:-220px;background:radial-gradient(circle,rgba(37,99,235,.38),transparent 65%);pointer-events:none}
.hx::after{content:"";position:absolute;width:620px;height:620px;left:-240px;bottom:-320px;background:radial-gradient(circle,rgba(124,58,237,.28),transparent 65%);pointer-events:none}
.hx-grid{position:relative;z-index:1;display:grid;grid-template-columns:1.05fr .95fr;gap:56px;align-items:center}
.hx-pill{display:inline-block;padding:7px 16px;border-radius:999px;background:#0f1730;border:1px solid #223061;color:#93b4ff;font-size:.82rem;font-weight:700;margin-bottom:20px}
.hx h1{margin:0 0 18px;color:#fff;font-size:clamp(2.1rem,4.6vw,3.7rem);font-weight:800;line-height:1.08;letter-spacing:-.02em}
.hx h1 em{font-style:normal;background:linear-gradient(90deg,#60a5fa,#a78bfa);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent}
.hx p.lead{margin:0 0 28px;font-size:1.12rem;line-height:1.75;max-width:560px}
.hx-cta{display:flex;flex-wrap:wrap;gap:14px;margin-bottom:28px}
.hx-trust{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:10px 24px}
.hx-trust li{position:relative;padding-left:22px;font-size:.92rem;color:#cdd5ea}
.hx-trust li::before{content:"\2713";position:absolute;left:0;color:#4ade80;font-weight:800}
.hx-mock{position:relative;border-radius:18px;background:#0b1020;border:1px solid #1c2440;box-shadow:0 30px 80px rgba(37,99,235,.28);overflow:hidden}
.hxm-top{display:flex;align-items:center;gap:7px;padding:12px 16px;background:#0f1424;border-bottom:1px solid #1c2440}
.hxm-top i{width:11px;height:11px;border-radius:50%;background:#2a3558}
.hxm-top i:nth-child(1){background:#ef4444}.hxm-top i:nth-child(2){background:#f59e0b}.hxm-top i:nth-child(3){background:#22c55e}
.hxm-top span{margin-left:10px;color:#7f8aa8;font-size:.8rem}
.hxm-body{padding:22px}
.hxm-row{display:flex;justify-content:space-between;padding:12px 14px;margin-bottom:8px;border-radius:10px;background:#10183a;color:#cdd5ea;opacity:0;transform:translateX(-14px);transition:.45s}
.hxm-row.on{opacity:1;transform:none}
.hxm-row b{color:#fff}
.hxm-total{display:flex;justify-content:space-between;align-items:center;margin:16px 0 14px;padding-top:16px;border-top:1px dashed #2a3558;color:#cdd5ea}
.hxm-total b{font-size:1.7rem;color:#fff}
.hxm-pay{text-align:center;padding:13px;border-radius:12px;background:linear-gradient(90deg,#2563eb,#7c3aed);color:#fff;font-weight:700}
.hxm-chip{position:absolute;padding:8px 14px;border-radius:999px;background:#0f1730;border:1px solid #223061;color:#cdd5ea;font-size:.78rem;font-weight:600;animation:hxfloat 5s ease-in-out infinite}
.hxm-chip.c1{right:14px;top:62px}.hxm-chip.c2{left:14px;bottom:86px;animation-delay:1.2s}
@keyframes hxfloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
@media(max-width:900px){.hx{padding:110px 0 64px}.hx-grid{grid-template-columns:1fr;gap:40px}.hxm-chip{display:none}}
@media (prefers-reduced-motion:reduce){.hxm-row{opacity:1;transform:none;transition:none}.hxm-chip{animation:none}}
</style>
<section class="hx" id="top">
    <div class="dps-wrap hx-grid">
        <div>
            <span class="hx-pill">Made for Kenyan businesses</span>
            <h1>Know your stock, sales and profit <em>in real time</em></h1>
            <p class="lead">DantePOS is the point of sale for supermarkets, pharmacies, hardware shops, salons and wholesalers. Sell faster, stop stock losses and see exactly how your business is doing from any device.</p>
            <div class="hx-cta">
                <a class="dps-btn" href="#demo">Get a Free Demo</a>
                <a class="dps-btn ghost" href="{{ $demoUrl }}" data-trylive>Try the Live Demo</a>
            </div>
            <ul class="hx-trust">
                <li>Setup and training included</li>
                <li>Works on PC, tablet and phone</li>
                <li>Built and supported in Kenya</li>
            </ul>
        </div>
        <div class="hx-mock" aria-hidden="true">
            <div class="hxm-top"><i></i><i></i><i></i><span>DantePOS Register (sample)</span></div>
            <div class="hxm-body">
                <div id="hxList">
                    <div class="hxm-row"><span>Maize flour 2kg</span><b>KES 150</b></div>
                    <div class="hxm-row"><span>Cooking oil 1L</span><b>KES 380</b></div>
                    <div class="hxm-row"><span>Sugar 1kg</span><b>KES 160</b></div>
                    <div class="hxm-row"><span>Milk 500ml</span><b>KES 65</b></div>
                </div>
                <div class="hxm-total"><span>Total</span><b>KES 755</b></div>
                <div class="hxm-pay">Complete sale</div>
            </div>
            <span class="hxm-chip c1">Stock updated</span>
            <span class="hxm-chip c2">Receipt printed</span>
        </div>
    </div>
</section>
<script>
(function(){
  var rows=document.querySelectorAll('#hxList .hxm-row');if(!rows.length)return;
  var reduce=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(reduce){rows.forEach(function(r){r.classList.add('on')});return;}
  var i=0;
  setInterval(function(){
    if(i<rows.length){rows[i].classList.add('on');i++;}
    else if(i<rows.length+3){i++;}
    else{rows.forEach(function(r){r.classList.remove('on')});i=0;}
  },900);
})();
</script>
