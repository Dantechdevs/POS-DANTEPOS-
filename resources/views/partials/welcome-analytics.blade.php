@php $ga = config('landing.ga_id'); $px = config('landing.pixel_id'); @endphp
@if ($ga)
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','{{ $ga }}');</script>
@endif
@if ($px)
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init','{{ $px }}');fbq('track','PageView');
</script>
@endif
<script>
window.dpTrack=function(name,params){
  try{
    var map={lead:'generate_lead',whatsapp_click:'whatsapp_click',call_click:'call_click'};
    if(window.gtag){gtag('event',map[name]||name,params||{});}
    if(window.fbq){fbq('track',name==='lead'?'Lead':'Contact',params||{});}
  }catch(e){}
};
document.addEventListener('click',function(e){
  var a=e.target.closest&&e.target.closest('a[href*="wa.me"],a[href^="tel:"]');
  if(a){dpTrack(a.getAttribute('href').indexOf('tel:')===0?'call_click':'whatsapp_click',{link:a.getAttribute('href').slice(0,60)});}
});
</script>
