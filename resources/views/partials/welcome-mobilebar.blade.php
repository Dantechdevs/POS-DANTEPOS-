@php
$wa = config('landing.whatsapp', '254712328150');
$ph = preg_replace('/\s+/', '', config('landing.phone', '+254712328150'));
@endphp
<style>
.mb-bar{display:none}
@media(max-width:768px){
  .mb-bar{position:fixed;left:0;right:0;bottom:0;z-index:9998;display:flex;gap:10px;padding:10px 14px calc(10px + env(safe-area-inset-bottom,0px));background:rgba(5,7,13,.94);backdrop-filter:blur(10px);border-top:1px solid #1c2440}
  .mb-bar a{flex:1;text-align:center;padding:12px;border-radius:12px;font-weight:700;text-decoration:none}
  .mb-call{background:#2563eb;color:#fff}
  .mb-wa{background:#25d366;color:#04210f}
  .dps-wa{display:none!important}
  body{padding-bottom:76px}
  .dpi-pill{bottom:88px!important}
}
</style>
<div class="mb-bar">
    <a class="mb-call" href="tel:{{ $ph }}">Call us</a>
    <a class="mb-wa" href="https://wa.me/{{ $wa }}?text={{ urlencode('Hello DantePOS, I would like to know more.') }}" target="_blank" rel="noopener">WhatsApp</a>
</div>
