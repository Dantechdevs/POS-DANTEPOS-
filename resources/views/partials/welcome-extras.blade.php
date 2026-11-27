@php $wa = '254712328150'; @endphp
<style>
html{scroll-behavior:smooth}
section[id]{scroll-margin-top:96px}
.dps{background:#000;color:#a8b0c3;padding:88px 0;position:relative}
.dps.alt{background:#05070d}
.dps-wrap{max-width:1180px;margin:0 auto;padding:0 24px}
.dps-head{text-align:center;max-width:680px;margin:0 auto 48px}
.dps-k{display:inline-block;font-size:.78rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#60a5fa;margin-bottom:10px}
.dps-head h2{margin:0 0 12px;color:#fff;font-size:clamp(1.7rem,3.2vw,2.5rem);font-weight:800;line-height:1.2}
.dps-head p{margin:0;line-height:1.7}
.dps-btn{display:inline-block;padding:13px 26px;border-radius:999px;font-weight:700;background:#2563eb;color:#fff!important;text-decoration:none;border:0;cursor:pointer;font-size:1rem;font-family:inherit;transition:transform .2s,box-shadow .2s}
.dps-btn:hover{transform:translateY(-2px);box-shadow:0 10px 26px rgba(37,99,235,.45)}
.dps-btn.ghost{background:transparent;border:1px solid #2a3558;color:#e5e9f7!important}
.dps-btn.ghost:hover{box-shadow:none;border-color:#2563eb}
.js .rv{opacity:0;transform:translateY(26px);transition:opacity .7s ease,transform .7s ease}
.js .rv.in{opacity:1;transform:none}
.dps-wa{position:fixed;right:28px;bottom:24px;z-index:9999;width:58px;height:58px;border-radius:50%;background:#25d366;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 24px rgba(0,0,0,.35);text-decoration:none}
.dps-wa svg{width:30px;height:30px;fill:#fff}
.dps-wa::before{content:"";position:absolute;inset:0;border-radius:50%;background:#25d366;animation:dps-pulse 2.2s infinite;z-index:-1}
.dps-wa span{position:absolute;right:70px;background:#0b1020;color:#fff;padding:8px 14px;border-radius:10px;font-size:.85rem;font-weight:600;white-space:nowrap;opacity:0;transform:translateX(8px);transition:.25s;pointer-events:none}
.dps-wa:hover span{opacity:1;transform:none}
@keyframes dps-pulse{0%{transform:scale(1);opacity:.55}100%{transform:scale(1.7);opacity:0}}
@media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}.dps-wa::before{animation:none}.js .rv{opacity:1;transform:none;transition:none}}
@media(max-width:560px){.dps{padding:64px 0}.dps-wa{right:16px;bottom:16px;width:52px;height:52px}.dps-wa span{display:none}}
</style>

<a class="dps-wa" href="https://wa.me/{{ $wa }}?text={{ urlencode('Hello DantePOS, I would like to know more.') }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <span>Chat with us</span>
    <svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.8 14.2c-.2.7-1.4 1.3-2 1.4-.5.1-1.2.1-1.9-.1-.4-.1-1-.3-1.7-.6-3-1.3-4.9-4.3-5-4.5-.1-.2-1.2-1.6-1.2-3s.8-2.1 1-2.4c.3-.3.6-.3.8-.3h.6c.2 0 .4 0 .6.5l.9 2.2c.1.2.1.4 0 .6l-.4.6c-.2.2-.3.4-.1.7.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1.1c.2-.3.4-.2.7-.1l2 1c.3.1.5.2.6.3.1.2.1.8-.1 1.5Z"/></svg>
</a>

<script>
(function(){
  document.documentElement.classList.add('js');
  function ready(fn){document.readyState!=='loading'?fn():document.addEventListener('DOMContentLoaded',fn)}
  ready(function(){
    var els=[].slice.call(document.querySelectorAll('.rv'));
    var counters=[].slice.call(document.querySelectorAll('[data-count]'));
    if(!('IntersectionObserver' in window)){els.forEach(function(e){e.classList.add('in')});return;}
    var io=new IntersectionObserver(function(es){es.forEach(function(en){
      if(en.isIntersecting){en.target.classList.add('in');io.unobserve(en.target);}
    })},{threshold:.12});
    els.forEach(function(e){io.observe(e)});
    var co=new IntersectionObserver(function(es){es.forEach(function(en){
      if(!en.isIntersecting)return;
      var el=en.target,to=+el.getAttribute('data-count'),sf=el.getAttribute('data-suffix')||'',t0=null;
      function step(ts){t0=t0||ts;var p=Math.min((ts-t0)/1400,1);el.textContent=Math.round(to*(1-Math.pow(1-p,3)))+sf;if(p<1)requestAnimationFrame(step);}
      requestAnimationFrame(step);co.unobserve(el);
    })},{threshold:.5});
    counters.forEach(function(c){c.textContent='0'+(c.getAttribute('data-suffix')||'');co.observe(c)});
  });
})();
</script>
