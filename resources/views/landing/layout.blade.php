<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', 'DantePOS | POS System for Kenyan Businesses')</title>
<meta name="description" content="@yield('desc', 'DantePOS is a point of sale system built for Kenyan businesses.')">
<meta name="theme-color" content="#2563eb">
<link rel="canonical" href="{{ url()->current() }}">
<link rel="icon" type="image/png" href="{{ asset('images/dantepos-logo.png') }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="DantePOS">
<meta property="og:title" content="@yield('title', 'DantePOS')">
<meta property="og:description" content="@yield('desc', 'DantePOS point of sale for Kenyan businesses.')">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@yield('og_image', asset('images/industries/supermarket.jpg'))">
<meta name="twitter:card" content="summary_large_image">
@include('partials.welcome-analytics')
<style>
*{box-sizing:border-box}
body{margin:0;background:#000;color:#a8b0c3;font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;line-height:1.6}
.lp-nav{position:sticky;top:0;z-index:50;background:rgba(0,0,0,.84);backdrop-filter:blur(10px);border-bottom:1px solid #151b30}
.lp-nav-in{max-width:1180px;margin:0 auto;padding:12px 24px;display:flex;align-items:center;justify-content:space-between;gap:16px}
.lp-brand{display:flex;align-items:center;gap:10px;color:#fff;font-weight:800;font-size:1.2rem;text-decoration:none}
.lp-brand img{width:40px;height:40px;border-radius:50%;background:#fff;object-fit:contain}
.lp-links{display:flex;gap:26px}
.lp-links a{color:#cdd5ea;text-decoration:none;font-weight:600}
.lp-links a:hover{color:#fff}
@media(max-width:760px){.lp-links{display:none}}
@media print{.lp-nav,.dpf,.dps-wa,.mb-bar,.dpi-pill,.no-print{display:none!important}body{background:#fff;color:#000}}
</style>
</head>
<body>
@include('partials.welcome-extras')
<header class="lp-nav">
    <div class="lp-nav-in">
        <a class="lp-brand" href="{{ url('/') }}"><img src="{{ asset('images/dantepos-logo.png') }}" alt="DantePOS"> DantePOS</a>
        <nav class="lp-links">
            <a href="{{ url('/') }}#features">Features</a>
            <a href="{{ url('/') }}#industries">Industries</a>
            <a href="{{ url('/') }}#pricing">Pricing</a>
            <a href="{{ url('/') }}#contact">Contact</a>
        </nav>
        <a class="dps-btn" style="padding:10px 22px" href="@yield('demo_href', url('/') . '#demo')">Get a Demo</a>
    </div>
</header>
@yield('content')
@include('partials.welcome-footer')
@include('partials.welcome-mobilebar')
@include('partials.welcome-i18n')
@stack('scripts')
</body>
</html>
