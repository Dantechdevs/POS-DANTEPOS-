@php
$sw = [
 // nav / footer / marquee
 'Features'=>'Vipengele','Industries'=>'Sekta','Pricing'=>'Bei','Contact'=>'Wasiliana nasi','Get a Demo'=>'Pata Demo','Login'=>'Ingia',
 'Product'=>'Bidhaa','Built for'=>'Imeundwa kwa','Supermarkets'=>'Supermarket','Pharmacies'=>'Famasia','Hardware Shops'=>'Maduka ya Vifaa',
 'Beauty Salons'=>'Saluni','Retail Shops'=>'Maduka ya Rejareja','Wholesale'=>'Jumla','Wholesale & Warehouse'=>'Jumla na Ghala',
 'Who Can Use This POS System?'=>'Nani Anaweza Kutumia Mfumo Huu wa POS?',
 'POS software built for businesses across Kenya, from small shops to multi-branch operations.'=>'Programu ya POS iliyoundwa kwa biashara kote Kenya, kuanzia maduka madogo hadi biashara zenye matawi mengi.',
 'Ready to run your business smarter?'=>'Uko tayari kuendesha biashara yako kwa busara zaidi?',
 // hero
 'Made for Kenyan businesses'=>'Imetengenezwa kwa biashara za Kenya',
 'Know your stock, sales and profit'=>'Jua stoo, mauzo na faida yako','in real time'=>'papo hapo',
 'DantePOS is the point of sale for supermarkets, pharmacies, hardware shops, salons and wholesalers. Sell faster, stop stock losses and see exactly how your business is doing from any device.'=>'DantePOS ni mfumo wa mauzo kwa supermarket, famasia, maduka ya vifaa vya ujenzi, saluni na wauzaji wa jumla. Uza haraka, zuia hasara ya bidhaa na uone hali ya biashara yako kupitia kifaa chochote.',
 'Get a Free Demo'=>'Pata Demo Bure','Try the Live Demo'=>'Jaribu Demo ya Moja kwa Moja',
 'Setup and training included'=>'Usanidi na mafunzo vimejumuishwa','Works on PC, tablet and phone'=>'Inafanya kazi kwenye kompyuta, tablet na simu',
 'Built and supported in Kenya'=>'Imejengwa na kusaidiwa hapa Kenya',
 'See the real system, not a slideshow'=>'Ona mfumo halisi, si picha tu',
 'Open the live demo and try a sale, check stock and view reports yourself.'=>'Fungua demo ya moja kwa moja ujaribu kuuza, kukagua stoo na kuangalia ripoti mwenyewe.',
 // stats
 'Industries supported'=>'Sekta zinazosaidiwa','Web-based, works on any device'=>'Inatumia mtandao, inafanya kazi kwenye kifaa chochote',
 'Access to your sales data'=>'Upatikanaji wa data ya mauzo yako','Plans to fit every business size'=>'Mipango kwa kila ukubwa wa biashara',
 // roi
 'Savings calculator'=>'Kikokotoo cha akiba','How much could better stock control save you?'=>'Udhibiti bora wa stoo unaweza kukuokolea kiasi gani?',
 'Monthly sales (KES)'=>'Mauzo ya kila mwezi (KES)','Estimated gain per month'=>'Faida inayokadiriwa kwa mwezi',
 'From recovered losses'=>'Kutokana na hasara iliyorejeshwa','From time saved'=>'Kutokana na muda uliookolewa','Per year'=>'Kwa mwaka',
 'Send me a detailed plan'=>'Nitumie mpango kamili',
 // compare
 'Compare'=>'Linganisha','Why switch from paper and Excel?'=>'Kwa nini uache karatasi na Excel?','Paper / Excel'=>'Karatasi / Excel',
 'Stock levels'=>'Kiwango cha stoo','Daily profit and reports'=>'Faida ya kila siku na ripoti','Staff accountability'=>'Uwajibikaji wa wafanyakazi',
 'Multiple branches'=>'Matawi mengi','Customer credit'=>'Mikopo ya wateja','Receipts and barcodes'=>'Risiti na barcode','Setup and support'=>'Usanidi na msaada',
 // pricing
 'A plan for every business size'=>'Mpango kwa kila ukubwa wa biashara','Most popular'=>'Maarufu zaidi','Get a quote'=>'Pata bei',
 'Custom quote'=>'Bei maalum','tailored to you'=>'kulingana na biashara yako',
 // faq
 'FAQ'=>'Maswali','Questions shop owners ask us'=>'Maswali ambayo wamiliki wa maduka hutuuliza',
 'Can DantePOS take M-Pesa payments?'=>'Je, DantePOS inapokea malipo ya M-Pesa?','Does it work with KRA eTIMS?'=>'Je, inafanya kazi na KRA eTIMS?',
 'Can I keep selling when the internet is down?'=>'Naweza kuendelea kuuza mtandao ukikatika?','Can I manage more than one branch?'=>'Naweza kusimamia tawi zaidi ya moja?',
 'What equipment do I need?'=>'Ninahitaji vifaa gani?','Do you help with setup and training?'=>'Mnasaidia na usanidi na mafunzo?','How is my data protected?'=>'Data yangu italindwaje?',
 // checklist + demo
 'Free: Shop Stock Control Checklist'=>'Bure: Orodha ya Kudhibiti Stoo ya Duka','Get the checklist'=>'Pata orodha',
 'Free demo'=>'Demo bure','See DantePOS running your kind of business'=>'Ona DantePOS ikifanya kazi kwenye biashara kama yako',
 'Your name'=>'Jina lako','Phone number'=>'Namba ya simu','Business type'=>'Aina ya biashara','Request My Demo'=>'Omba Demo Yangu',
 'Prefer WhatsApp? Chat now'=>'Unapendelea WhatsApp? Ongea sasa','Call us'=>'Tupigie','Chat with us'=>'Ongea nasi',
];
@endphp
<style>
.dpi-pill{position:fixed;left:20px;bottom:24px;z-index:9997;display:flex;border-radius:999px;overflow:hidden;background:#0b1020;border:1px solid #2a3558;box-shadow:0 6px 18px rgba(0,0,0,.4)}
.dpi-pill button{padding:8px 14px;border:0;background:transparent;color:#a8b0c3;font-weight:700;font-size:.8rem;cursor:pointer;font-family:inherit}
.dpi-pill button.on{background:#2563eb;color:#fff}
</style>
<div class="dpi-pill" role="group" aria-label="Language"><button type="button" data-lang="en" class="on">EN</button><button type="button" data-lang="sw">SW</button></div>
<script>
(function(){
  var D={!! json_encode($sw, JSON_UNESCAPED_UNICODE) !!};
  var nodes=[],norm=function(t){return t.replace(/\s+/g,' ').trim()};
  var core=/\S[\s\S]*\S|\S/;
  function collect(){
    var w=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT,{acceptNode:function(n){
      var p=n.parentNode&&n.parentNode.nodeName;
      if(p==='SCRIPT'||p==='STYLE'||p==='NOSCRIPT')return NodeFilter.FILTER_REJECT;
      return NodeFilter.FILTER_ACCEPT;}});
    var n;while(n=w.nextNode()){var k=norm(n.nodeValue);if(k&&Object.prototype.hasOwnProperty.call(D,k)){nodes.push({n:n,en:k,sw:D[k]});}}
  }
  function set(lang){
    nodes.forEach(function(o){o.n.nodeValue=o.n.nodeValue.replace(core,lang==='sw'?o.sw:o.en);});
    document.documentElement.lang=lang;
    document.querySelectorAll('.dpi-pill button').forEach(function(b){b.classList.toggle('on',b.getAttribute('data-lang')===lang)});
    try{localStorage.setItem('dp_lang',lang);}catch(e){}
  }
  function init(){
    collect();
    document.querySelectorAll('.dpi-pill button').forEach(function(b){b.addEventListener('click',function(){set(b.getAttribute('data-lang'))})});
    var saved=null;try{saved=localStorage.getItem('dp_lang');}catch(e){}
    if(saved==='sw')set('sw');
  }
  document.readyState!=='loading'?init():document.addEventListener('DOMContentLoaded',init);
})();
</script>
