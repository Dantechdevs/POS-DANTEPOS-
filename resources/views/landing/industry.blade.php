@extends('landing.layout')
@section('title', $d['title'])
@section('desc', $d['desc'])
@section('demo_href', '#demo')
@section('og_image', asset('images/industries/' . $d['image'] . '-hero.jpg'))

@section('content')
@php $wa = config('landing.whatsapp'); @endphp
<style>
.ip-hero{padding:72px 0 64px;background:radial-gradient(900px 420px at 85% -10%,rgba(37,99,235,.32),transparent 60%),#000}
.ip-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:48px;align-items:center}
.ip-hero h1{margin:0 0 16px;color:#fff;font-size:clamp(2rem,4.2vw,3.2rem);font-weight:800;line-height:1.12;letter-spacing:-.02em}
.ip-hero p{font-size:1.12rem;line-height:1.75;margin:0 0 28px;max-width:540px}
.ip-cta{display:flex;flex-wrap:wrap;gap:14px}
.ip-img{border-radius:20px;overflow:hidden;border:1px solid #1c2440;box-shadow:0 30px 70px rgba(37,99,235,.28)}
.ip-img img{display:block;width:100%;height:auto}
.ip-pains{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.ip-card{padding:28px;border-radius:18px;background:#0b1020;border:1px solid #1c2440}
.ip-card h3{margin:0 0 8px;color:#fff;font-size:1.1rem}
.ip-card p{margin:0;line-height:1.7}
.ip-feat{display:grid;grid-template-columns:repeat(2,1fr);gap:14px 36px;max-width:860px;margin:0 auto;list-style:none;padding:0}
.ip-feat li{position:relative;padding-left:32px;color:#cdd5ea}
.ip-feat li::before{content:"\2713";position:absolute;left:0;top:1px;width:20px;height:20px;border-radius:50%;background:#2563eb;color:#fff;font-size:.72rem;display:flex;align-items:center;justify-content:center}
.ip-more{display:flex;flex-wrap:wrap;gap:10px;justify-content:center}
.ip-more a{padding:9px 18px;border-radius:999px;border:1px solid #2a3558;text-decoration:none;color:#cdd5ea;font-weight:600;transition:.2s}
.ip-more a:hover{border-color:#2563eb;color:#fff}
@media(max-width:860px){.ip-grid{grid-template-columns:1fr}.ip-pains{grid-template-columns:1fr}.ip-feat{grid-template-columns:1fr}}
</style>

<section class="ip-hero">
    <div class="dps-wrap ip-grid">
        <div>
            <h1>{{ $d['h1'] }}</h1>
            <p>{{ $d['sub'] }}</p>
            <div class="ip-cta">
                <a class="dps-btn" href="#demo">Get a Free Demo</a>
                <a class="dps-btn ghost" href="https://wa.me/{{ $wa }}?text={{ urlencode('Hello DantePOS, I run a ' . strtolower($d['type']) . ' and would like to know more.') }}" target="_blank" rel="noopener">Chat on WhatsApp</a>
            </div>
        </div>
        <div class="ip-img"><img src="{{ asset('images/industries/' . $d['image'] . '-hero.jpg') }}" alt="{{ $d['name'] }} using DantePOS"></div>
    </div>
</section>

<section class="dps alt">
    <div class="dps-wrap">
        <div class="dps-head rv">
            <span class="dps-k">Sound familiar?</span>
            <h2>Problems {{ strtolower($d['name']) }} face every day</h2>
        </div>
        <div class="ip-pains">
            @foreach ($d['pains'] as $p)
                <div class="ip-card rv" style="transition-delay:{{ $loop->index * 90 }}ms"><h3>{{ $p[0] }}</h3><p>{{ $p[1] }}</p></div>
            @endforeach
        </div>
    </div>
</section>

<section class="dps">
    <div class="dps-wrap">
        <div class="dps-head rv">
            <span class="dps-k">What you get</span>
            <h2>Built for how {{ strtolower($d['name']) }} work</h2>
        </div>
        <ul class="ip-feat">
            @foreach ($d['features'] as $f)<li class="rv">{{ $f }}</li>@endforeach
        </ul>
    </div>
</section>

<section class="dps alt" style="padding:56px 0">
    <div class="dps-wrap">
        <div class="dps-head rv" style="margin-bottom:24px"><h2 style="font-size:1.5rem">DantePOS for other businesses</h2></div>
        <div class="ip-more">
            @foreach ($all as $s => $x)
                @if ($s !== $slug)<a href="{{ url('/pos-for-' . $s) }}">{{ $x['name'] }}</a>@endif
            @endforeach
        </div>
    </div>
</section>

@include('partials.welcome-demo')
@endsection

@push('scripts')
<script>
(function(){var s=document.getElementById('dmType');if(s){s.value=@json($d['type']);}})();
</script>
@endpush
