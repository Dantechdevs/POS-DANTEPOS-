@php
// Add REAL clients only. Section stays hidden while these arrays are empty.
// $testimonials = [['quote' => '...', 'name' => 'Jane W.', 'business' => 'Rahisi Supermarket, Nairobi']];
// $clients      = ['Rahisi Supermarket', 'St August Hospital'];
$testimonials = [];
$clients = [];
@endphp
@if (count($testimonials) || count($clients))
<style>
.ts-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:22px}
.ts-card{padding:28px;border-radius:20px;background:#0b1020;border:1px solid #1c2440}
.ts-card p{margin:0 0 18px;color:#e5e9f7;line-height:1.75;font-size:1.02rem}
.ts-card b{display:block;color:#fff}
.ts-card span{font-size:.88rem}
.ts-logos{display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-top:36px}
.ts-logos span{padding:10px 20px;border-radius:999px;background:#0b1020;border:1px solid #1c2440;color:#cdd5ea;font-weight:700}
</style>
<section class="dps" id="testimonials">
    <div class="dps-wrap">
        <div class="dps-head rv">
            <span class="dps-k">Trusted by</span>
            <h2>What our customers say</h2>
        </div>
        @if (count($testimonials))
        <div class="ts-grid">
            @foreach ($testimonials as $t)
                <div class="ts-card rv" style="transition-delay:{{ $loop->index * 90 }}ms"><p>&ldquo;{{ $t['quote'] }}&rdquo;</p><b>{{ $t['name'] }}</b><span>{{ $t['business'] }}</span></div>
            @endforeach
        </div>
        @endif
        @if (count($clients))
        <div class="ts-logos rv">@foreach ($clients as $c)<span>{{ $c }}</span>@endforeach</div>
        @endif
    </div>
</section>
@endif
