@php
// Edit these with your real numbers when you have them (e.g. businesses served).
$stats = [
    ['n' => 6,   's' => '',  'l' => 'Industries supported'],
    ['n' => 100, 's' => '%', 'l' => 'Web-based, works on any device'],
    ['t' => '24/7',          'l' => 'Access to your sales data'],
    ['n' => 3,   's' => '',  'l' => 'Plans to fit every business size'],
];
@endphp
<style>
.st-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.st-card{text-align:center;padding:28px 16px;border-radius:18px;background:linear-gradient(160deg,#0b1020,#0a0f1c);border:1px solid #1c2440}
.st-card b{display:block;font-size:2.4rem;font-weight:800;color:#fff;line-height:1.1;background:linear-gradient(90deg,#60a5fa,#a78bfa);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent}
.st-card span{display:block;margin-top:8px;font-size:.92rem}
@media(max-width:800px){.st-grid{grid-template-columns:repeat(2,1fr)}}
</style>
<section class="dps alt" style="padding:56px 0">
    <div class="dps-wrap">
        <div class="st-grid">
            @foreach ($stats as $s)
                <div class="st-card rv" style="transition-delay:{{ $loop->index * 90 }}ms">
                    @if (isset($s['t']))
                        <b>{{ $s['t'] }}</b>
                    @else
                        <b data-count="{{ $s['n'] }}" data-suffix="{{ $s['s'] }}">{{ $s['n'] }}{{ $s['s'] }}</b>
                    @endif
                    <span>{{ $s['l'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>
