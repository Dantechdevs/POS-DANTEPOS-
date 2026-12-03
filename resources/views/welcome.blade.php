@php
    // Fill these in and the buttons appear. Leave empty to hide them.
    $whatsapp = '';            // e.g. 254712345678 (no + or spaces)
    $email    = '';            // e.g. hello@dantepos.co.ke
    $signin   = Route::has('login') ? route('login') : url('/login');
    $signinUrl = auth()->check() ? url('/home') : $signin;
    $demoText = auth()->check() ? 'Open the till' : 'Get a Demo';
    $logo = asset('images/dantepos-logo.png');
    $shotDash = asset('images/landing/dashboard.webp');
    $shotPos  = asset('images/landing/pos-screen.webp');
    $shotDevices = asset('images/screens/devices.jpg');
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>DantePOS | POS software for Kenyan shops</title>
<link rel="icon" href="{{ $logo }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<style>
:root{--blue:#2563EB;--blue-d:#1D4ED8;--green:#16A34A;--ink:#0B1020;--mute:#5B6478;--line:#E4E9F5;--bg:#fff;--tint:#EEF6FF;--card:#fff;--dark:#000}
html[data-theme=dark]{--ink:#F1F5FF;--mute:#A3AEC7;--line:#242C45;--bg:#0A0F1F;--tint:#0F1730;--card:#121A33;--dark:#000}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;font-family:Inter,system-ui,sans-serif;color:var(--ink);background:var(--bg);line-height:1.55;overflow-x:hidden}
a{color:inherit;text-decoration:none}h1,h2,h3{margin:0;letter-spacing:-.02em}
.wrap{max-width:1180px;margin:0 auto;padding:0 24px}
.btn{display:inline-block;padding:15px 30px;border-radius:14px;font-weight:600;border:2px solid transparent;cursor:pointer;font-size:17px;transition:.15s}
.btn-b{background:var(--blue);color:#fff}.btn-b:hover{background:var(--blue-d)}
.btn-o{border-color:var(--ink);color:var(--ink);background:transparent}.btn-o:hover{background:var(--ink);color:var(--bg)}
.btn-g{background:#16A34A;color:#fff}.btn-g:hover{background:#15803D}
/* nav */
header{position:sticky;top:0;z-index:30;background:color-mix(in srgb,var(--bg) 92%,transparent);backdrop-filter:blur(8px);border-bottom:1px solid var(--line)}
.nav{display:flex;align-items:center;justify-content:space-between;gap:16px;padding-block:12px}
.logo{display:flex;align-items:center;gap:12px;font-weight:700;font-size:22px}
.logo img{height:46px;width:46px;border-radius:50%;object-fit:contain;background:#fff}
.links{display:flex;align-items:center;gap:30px;font-weight:500}
.links a:hover{color:var(--blue)}
.right{display:flex;align-items:center;gap:14px}
.right .btn{padding:11px 24px;border-radius:999px;font-size:16px}
.tg{width:40px;height:40px;border-radius:50%;border:0;background:transparent;color:var(--ink);cursor:pointer;display:flex;align-items:center;justify-content:center}
.tg svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
/* hero */
.hero{text-align:center;padding:76px 0 0;background:radial-gradient(900px 400px at 50% 0,var(--tint),transparent 70%)}
.kick{font-size:14px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--green)}
h1{font-size:clamp(38px,6.6vw,84px);line-height:1.05;font-weight:800;margin-top:22px}
.rot{display:inline-flex;align-items:center;gap:.25em;vertical-align:middle}
.rot em{font-style:italic;color:var(--blue);display:inline-block;min-width:1ch;transition:opacity .3s,transform .3s}
.rot em.out{opacity:0;transform:translateY(.25em)}
.pill{display:inline-block;width:1.65em;height:.95em;border-radius:999px;border:3px solid var(--tint);box-shadow:0 0 0 2px var(--blue);background:#0B1020 url("{{ $shotPos }}") center/cover;flex:none}
.lead{font-size:clamp(17px,2vw,22px);color:var(--mute);max-width:780px;margin:26px auto 0}
.cta{display:flex;flex-wrap:wrap;justify-content:center;gap:16px;margin-top:36px}
.frame{max-width:1060px;margin:60px auto 0;border-radius:18px 18px 0 0;overflow:hidden;border:1px solid var(--line);border-bottom:0;box-shadow:0 -6px 70px rgba(37,99,235,.22);background:var(--card)}
.frame img{display:block;width:100%;height:auto}
/* marquee */
.marq{overflow:hidden;background:var(--blue);color:#fff;padding:16px 0;font-weight:600;font-size:17px;white-space:nowrap}
.track{display:flex;gap:46px;width:max-content;animation:mv 38s linear infinite}
.marq:hover .track,.mi:hover .track{animation-play-state:paused}
.track span:after{content:"\2022";margin-left:46px;opacity:.6}
@keyframes mv{to{transform:translateX(-50%)}}
/* sections */
section{padding:92px 0}
.c{text-align:center}
.k{font-size:13px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--blue)}
h2{font-size:clamp(28px,4.4vw,48px);line-height:1.1;font-weight:800;margin-top:12px;text-wrap:balance}
.sub{font-size:18px;color:var(--mute);max-width:680px;margin:14px auto 0}
.tint{background:var(--tint)}
.acc{max-width:1000px;margin:46px auto 0;display:flex;flex-direction:column;gap:14px;text-align:left}
.acc details{background:var(--card);border:1px solid var(--line);border-radius:18px;padding:0 28px}
.acc summary{list-style:none;cursor:pointer;font-weight:600;font-size:20px;padding:24px 0;display:flex;justify-content:space-between;align-items:center}
.acc summary::-webkit-details-marker{display:none}
.acc summary:after{content:"";width:10px;height:10px;border-right:2px solid var(--blue);border-bottom:2px solid var(--blue);transform:rotate(45deg);transition:.2s;margin-right:4px}
.acc details[open] summary:after{transform:rotate(-135deg)}
.feat{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px 48px;padding:0 0 28px}
.feat b{display:block;font-size:17px}.feat span{color:var(--mute);font-size:15px}
/* action */
.act{display:grid;grid-template-columns:1fr 1.2fr;gap:48px;align-items:center;text-align:left;margin-top:8px}
.shotbox{border-radius:16px;overflow:hidden;border:1px solid var(--line);box-shadow:0 20px 60px rgba(20,40,120,.2);background:var(--card)}
.shotbox img{display:block;width:100%;height:auto}
/* product band */
.band{background:linear-gradient(120deg,#0B1020,#10265F 60%,#1D4ED8);color:#fff;padding:96px 0}
.band .grid{display:grid;grid-template-columns:1.1fr 1fr;gap:48px;align-items:center}
.band .k{color:#6EE7A0}
.band h2{font-size:clamp(30px,4.6vw,54px)}
.band p{color:#C9D5F5;font-size:19px}
.band ul{list-style:none;margin:22px 0 30px;padding:0;display:flex;flex-direction:column;gap:12px;font-size:18px}
.band li:before{content:"\2713";color:#6EE7A0;font-weight:800;margin-right:12px}
.band .shotbox{border-color:rgba(255,255,255,.2)}
/* devices */
.devimg{max-width:1100px;margin:46px auto 0}.devimg img{display:block;width:100%;height:auto;border-radius:22px}
.dev{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;margin-top:46px}
.dcard{background:var(--card);border:1px solid var(--line);border-radius:22px;overflow:hidden;text-align:left}
.dart{height:240px;background:var(--tint);display:flex;align-items:center;justify-content:center;padding:20px}
.dcard h3{font-size:22px;padding:24px 26px 4px}.dcard p{margin:0;padding:0 26px 26px;color:var(--mute)}
.phone{width:104px;height:200px;border:6px solid #0B1020;border-radius:22px;overflow:hidden;background:#fff;position:relative}
.phone div{position:absolute;inset:0;background:url("{{ $shotPos }}") 18% 0/auto 100%}
.tab{width:270px;height:190px;border:7px solid #0B1020;border-radius:16px;overflow:hidden;background:url("{{ $shotDash }}") top left/cover}
.pc{width:300px;height:176px;border:7px solid #0B1020;border-radius:12px 12px 0 0;background:url("{{ $shotPos }}") top left/cover;position:relative}
.pc:after{content:"";position:absolute;left:50%;bottom:-22px;width:130px;height:14px;background:#0B1020;border-radius:0 0 10px 10px;transform:translateX(-50%)}
/* industries */
.dark{background:var(--dark);color:#fff;padding:92px 0}
.dark .sub{color:#B6C0D8}.dark .k{color:#6EE7A0}
.mi{overflow:hidden;margin-top:46px}
.mi .track{gap:20px;animation-duration:50s}
.mi .track span:after{display:none}
.tile{width:300px;height:380px;border-radius:22px;padding:26px;display:flex;flex-direction:column;justify-content:flex-end;text-align:left;position:relative;overflow:hidden;color:#fff;flex:none}
.tile svg{position:absolute;top:22px;right:22px;width:64px;height:64px;stroke:rgba(255,255,255,.85);fill:none;stroke-width:1.4;stroke-linecap:round;stroke-linejoin:round}
.tile b{font-size:22px;display:block}.tile small{font-size:15px;opacity:.9;white-space:normal;display:block;margin-top:4px}
/* pricing */
.plans{display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:24px;margin-top:48px;text-align:left;align-items:stretch}
.plan{background:var(--card);border:1px solid var(--line);border-radius:22px;padding:36px;display:flex;flex-direction:column;gap:16px}
.plan.pop{border:2px solid var(--blue);position:relative}
.plan.pop:before{content:"Most Popular";position:absolute;top:-15px;left:50%;transform:translateX(-50%);background:var(--blue);color:#fff;font-size:13px;font-weight:600;padding:5px 18px;border-radius:999px}
.plan h3{font-size:24px}.plan .p{font-size:34px;font-weight:800}.plan .d{color:var(--mute);margin-top:-8px}
.plan ul{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px}
.plan li:before{content:"\2713";color:var(--green);font-weight:800;margin-right:12px}
.plan .btn{margin-top:auto;text-align:center}
/* faq */
.faq{max-width:860px;margin:44px auto 0;text-align:left}
.faq details{background:var(--card);border:1px solid var(--line);border-radius:16px;padding:20px 26px;margin-bottom:14px}
.faq summary{font-weight:600;font-size:18px;cursor:pointer}.faq p{margin:12px 0 0;color:var(--mute)}
.end{background:#000;color:#fff;text-align:center;padding:92px 0}
.end p{color:#B6C0D8;font-size:19px;margin:14px 0 0}.end .cta{margin-top:32px}
footer{background:#0A0F1F;color:#8F9BB8;text-align:center;padding:26px;font-size:14px}
.fab{position:fixed;right:22px;z-index:25;width:58px;height:58px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 28px rgba(0,0,0,.28);border:0;cursor:pointer}
.fab svg{width:28px;height:28px}
.up{bottom:96px;background:var(--blue)}.up svg{stroke:#fff;fill:none;stroke-width:2.4;stroke-linecap:round;stroke-linejoin:round}
.wa{bottom:22px;background:#22C55E}.wa svg{fill:#fff}
@media(max-width:900px){.links{display:none}.act,.band .grid{grid-template-columns:1fr}.hero{padding-top:44px}section{padding:64px 0}.band,.dark{padding:64px 0}}
@media(prefers-reduced-motion:reduce){.track{animation:none}}
</style>
@include('partials.welcome-seo')
@include('partials.welcome-analytics')
</head>
<body>

<header><div class="wrap nav">
<a class="logo" href="#top"><img src="{{ $logo }}" alt="DantePOS">DantePOS</a>
<nav class="links"><a href="#features">Features</a><a href="#industries">Industries</a><a href="#pricing">Pricing</a><a href="#contact">Contact</a></nav>
<div class="right">
<button class="tg" id="tg" aria-label="Switch light or dark"><svg viewBox="0 0 24 24"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg></button>
<a class="btn btn-b" href="{{ $signinUrl }}">{{ $demoText }}</a>
</div>
</div></header>

<main id="top">
<div class="hero"><div class="wrap">
<div class="kick">POS Software &middot; Inventory &middot; M-Pesa &middot; eTIMS &middot; Reports</div>
<h1>POS Software for Your <span class="rot"><em id="rw">Supermarket</em><i class="pill"></i></span></h1>
<p class="lead">The complete point of sale for Kenyan businesses. Manage sales, stock, customers, M-Pesa payments and reports from one place, in the browser on any device.</p>
<div class="cta"><a class="btn btn-b" href="{{ $signinUrl }}">{{ $demoText }}</a><a class="btn btn-o" href="#pricing">View Pricing</a></div>
<div class="frame"><img src="{{ $shotDash }}" alt="DantePOS dashboard"></div>
</div></div>

<div class="marq" aria-hidden="true"><div class="track">
@for($i=0;$i<2;$i++)
<span>Fast barcode checkout</span><span>M-Pesa till and STK push</span><span>eTIMS invoices</span><span>Reward points</span><span>Gift cards</span><span>Credit sales</span><span>Stock counts</span><span>Expiry watch</span><span>Multi-branch</span><span>Works on any device</span>
@endfor
</div></div>

<section id="features" class="tint"><div class="wrap c">
<div class="k">POS Features</div>
<h2>Everything You Need in a Point of Sale System</h2>
<p class="sub">Open a group to see what is inside.</p>
<div class="acc">
<details open><summary>Sales &amp; Checkout</summary><div class="feat">
<div><b>Access anytime, anywhere</b><span>Online system from any device.</span></div>
<div><b>Barcode scanning</b><span>Scan and sell faster.</span></div>
<div><b>Cash, M-Pesa and credit</b><span>One payment or split a sale across several.</span></div>
<div><b>Hold and resume sales</b><span>Park a basket and come back to it.</span></div>
<div><b>Discounts &amp; reward points</b><span>Thank regular customers on every purchase.</span></div>
<div><b>Gift cards</b><span>Sell and redeem at the till.</span></div>
</div></details>
<details><summary>Inventory &amp; Stock</summary><div class="feat">
<div><b>Spreadsheet import</b><span>Load your whole product list in one go.</span></div>
<div><b>Stock counts</b><span>Count a shelf or a category at a time.</span></div>
<div><b>Reorder list</b><span>See what is running low before it runs out.</span></div>
<div><b>Expiry watch</b><span>Find stock close to its date.</span></div>
<div><b>Branch transfers</b><span>Move stock between locations.</span></div>
<div><b>Barcode labels</b><span>Print labels for shelves and packs.</span></div>
</div></details>
<details><summary>Payments &amp; Compliance</summary><div class="feat">
<div><b>M-Pesa till and STK push</b><span>A sale is marked paid only after the payment is confirmed.</span></div>
<div><b>M-Pesa reconciliation</b><span>Match payments against sales.</span></div>
<div><b>eTIMS invoices</b><span>Send tax invoices and retry any that fail.</span></div>
<div><b>VAT in KSh</b><span>Prices, tax and totals in Kenyan shillings.</span></div>
</div></details>
<details><summary>Customers, Accounts &amp; Reports</summary><div class="feat">
<div><b>Customer accounts</b><span>Sell on credit and keep statements.</span></div>
<div><b>Suppliers and purchases</b><span>Record what you buy and what you owe.</span></div>
<div><b>Profit by product</b><span>See which items earn their shelf space.</span></div>
<div><b>Cash register</b><span>Open and close each cashier's till with a summary.</span></div>
</div></details>
<details><summary>Control &amp; Security</summary><div class="feat">
<div><b>Roles and permissions</b><span>Decide who can sell, refund or see reports.</span></div>
<div><b>Activity trail</b><span>See who did what and when.</span></div>
<div><b>Backups</b><span>Regular database backups you can keep off the server.</span></div>
</div></details>
</div>
</div></section>

<section><div class="wrap c">
<div class="k">See it in action</div>
<h2>A till your cashiers learn in minutes</h2>
<p class="sub">Search or scan, pick a payment, done. Category and brand buttons keep the fast sellers one tap away.</p>
<div class="shotbox" style="max-width:1060px;margin:44px auto 0"><img src="{{ $shotPos }}" alt="DantePOS till screen"></div>
</div></section>

<style>
.paygrid{display:grid;grid-template-columns:1fr 1fr;gap:28px;max-width:1100px;margin:44px auto 0;text-align:left}
.paygrid figure{margin:0}
.paygrid figcaption{margin-top:14px;font-size:15px;line-height:1.5;opacity:.85}
.paygrid figcaption b{display:block;font-size:17px;margin-bottom:4px;opacity:1}
@media(max-width:800px){.paygrid{grid-template-columns:1fr}}
</style>
<section class="tint"><div class="wrap c">
<div class="k">Payments</div>
<h2>Take payment the way Kenyans pay</h2>
<p class="sub">Cash with the change worked out for you, or an M-Pesa STK push sent straight to the customer's phone.</p>
<div class="paygrid">
<figure><div class="shotbox"><img src="{{ asset('images/landing/cash-payment.webp') }}" alt="DantePOS cash payment showing change to give" loading="lazy"></div><figcaption><b>Cash, with change worked out</b>Type the amount received or tap a note, and the change to give shows at once.</figcaption></figure>
<figure><div class="shotbox"><img src="{{ asset('images/landing/mpesa-payment.webp') }}" alt="DantePOS M-Pesa STK push payment" loading="lazy"></div><figcaption><b>M-Pesa STK push</b>Enter the customer's number and send the prompt. You can also record a till payment by its M-Pesa code.</figcaption></figure>
</div>
</div></section>

<div class="band"><div class="wrap grid">
<div>
<div class="k">The product</div>
<h2>Smarter POS. Better Business.</h2>
<p>One point of sale for the counter and the books. Staff sell quickly, owners see stock, customers and money in real time.</p>
<ul><li>Sales and billing</li><li>Inventory in real time</li><li>Customer records and credit</li><li>Reports and analytics</li><li>M-Pesa and eTIMS built in</li></ul>
<a class="btn btn-g" href="{{ $signinUrl }}">{{ $demoText }}</a>
</div>
<div class="shotbox"><img src="{{ $shotDash }}" alt="DantePOS dashboard"></div>
</div></div>

<section><div class="wrap c">
<div class="k">Works everywhere</div>
<h2>One POS System. Every Device.</h2>
<p class="sub">Run DantePOS from your phone, tablet or computer. Check sales, manage stock and view reports wherever you are in Kenya.</p>
<div class="devimg"><img src="{{ $shotDevices }}" alt="DantePOS on a computer, tablet, phone and receipt printer"></div>
</div></section>

<section id="industries" class="dark"><div class="wrap c">
<div class="k">Industries</div>
<h2>Who Can Use This POS System?</h2>
@include('partials.industries-marquee')
<p class="sub">POS software built for businesses across Kenya, from small shops to multi-branch operations.</p>
</div>
</section>

<section id="pricing" class="tint"><div class="wrap c">
<div class="k">Pricing</div>
<h2>POS Software Pricing. Clear Value.</h2>
<p class="sub">Priced in Kenya shillings and quoted to fit your shop. Tell us your tills and branches and we will send a clear quote.</p>
<div class="plans">
<div class="plan"><h3>Single Shop</h3><div class="d">One branch</div><div class="p">Ask for a quote</div><ul><li>Sales, stock and reports</li><li>Receipt printing</li><li>Users and permissions</li></ul><a class="btn btn-o" href="#contact">Get a quote</a></div>
<div class="plan pop"><h3>Growing Shop</h3><div class="d">More tills and users</div><div class="p">Ask for a quote</div><ul><li>Everything in Single Shop</li><li>M-Pesa STK push</li><li>eTIMS invoices</li><li>Several tills</li></ul><a class="btn btn-b" href="#contact">Get a quote</a></div>
<div class="plan"><h3>Several Branches</h3><div class="d">Tailored to your business</div><div class="p">Custom</div><ul><li>Everything in Growing Shop</li><li>Stock transfers between branches</li><li>Reports across branches</li></ul><a class="btn btn-o" href="#contact">Talk to us</a></div>
</div>
</div></section>

<section><div class="wrap c">
<div class="k">FAQ</div>
<h2>Frequently Asked Questions</h2>
<div class="faq">
<details open><summary>How does M-Pesa work at the till?</summary><p>The cashier chooses M-Pesa and the customer gets a payment prompt on their phone. The sale is marked paid only after the payment is confirmed.</p></details>
<details><summary>Can I move my products over from Excel?</summary><p>Yes. Import a spreadsheet with names, units, prices and barcodes. The importer checks the whole file first and lists every problem before it saves anything.</p></details>
<details><summary>What hardware do I need?</summary><p>A computer, tablet or phone with a browser, plus a USB barcode scanner and a receipt printer if you want printed receipts.</p></details>
<details><summary>Is my data backed up?</summary><p>Yes. The system takes regular database backups and you can keep a copy off the server.</p></details>
<details><summary>How do I get a demo?</summary><p>Press Get a Demo to open the live system, or contact us below and we will walk you through it with your own products.</p></details>
</div>
</div></section>

<div class="end" id="contact"><div class="wrap">
<h2>Ready to get started?</h2>
<p>Request a demo or contact us directly.</p>
<div class="cta">
<a class="btn btn-b" href="{{ $signinUrl }}">{{ $demoText }}</a>
@if($email)<a class="btn btn-o" style="color:#fff;border-color:#fff" href="mailto:{{ $email }}">Email</a>@endif
@if($whatsapp)<a class="btn btn-g" href="https://wa.me/{{ $whatsapp }}">WhatsApp</a>@endif
</div>
</div></div>
</main>

@include('partials.welcome-extras')
@include('partials.welcome-trylive')
@include('partials.welcome-stats')
@include('partials.welcome-roi')
@include('partials.welcome-gallery')
@include('partials.welcome-compare')
@include('partials.welcome-pricing')
@include('partials.welcome-testimonials')
@include('partials.welcome-faq')
@include('partials.welcome-checklist')
@include('partials.welcome-demo')
@include('partials.welcome-mobilebar')
@include('partials.welcome-pill')
@include('partials.welcome-i18n')
@include('partials.welcome-footer')

<button class="fab up" id="up" aria-label="Back to top"><svg viewBox="0 0 24 24"><path d="M5 15l7-7 7 7"/></svg></button>
@if($whatsapp)
<a class="fab wa" href="https://wa.me/{{ $whatsapp }}" aria-label="Chat on WhatsApp"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm5.2 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.5-3.9-4.7-4.1-.1-.2-1.1-1.5-1.1-2.8s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.4.6c-.1.2-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1.1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.8-.1 1.4z"/></svg></a>
@endif

<script>
(function(){
  var words=['Supermarket','Retail Shop','Pharmacy','Hardware Store','Salon','Wholesale'],i=0,el=document.getElementById('rw');
  setInterval(function(){el.classList.add('out');setTimeout(function(){i=(i+1)%words.length;el.textContent=words[i];el.classList.remove('out');},300);},2400);
  var root=document.documentElement;
  try{var t=localStorage.getItem('dp-theme');if(t)root.setAttribute('data-theme',t);}catch(e){}
  document.getElementById('tg').onclick=function(){var n=root.getAttribute('data-theme')==='dark'?'light':'dark';root.setAttribute('data-theme',n);try{localStorage.setItem('dp-theme',n);}catch(e){}};
  document.getElementById('up').onclick=function(){window.scrollTo({top:0,behavior:'smooth'});};
})();
</script>
</body>
</html>
