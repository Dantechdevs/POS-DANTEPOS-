@php
// REAL clients only go here. Each needs permission from the client.
// $testimonials = [['quote' => '...', 'name' => 'Jane W.', 'business' => 'Rahisi Supermarket, Nairobi', 'type' => 'Supermarket']];
// $clients      = ['Rahisi Supermarket'];
$testimonials = [
    ['quote' => 'DantePOS has made our sales and stock management easier and more efficient.', 'name' => 'Rahisi Supermarket', 'business' => 'Makueni', 'type' => 'Supermarket'],
    ['quote' => 'Managing daily sales and payments has never been this simple.', 'name' => 'Nadia', 'business' => 'Beauty Salon'],
    ['quote' => 'DantePOS is reliable, easy to use, and perfect for managing our business.', 'name' => 'Jackie', 'business' => 'Hardware Shop'],
    ['quote' => 'DantePOS has improved how we track sales and manage our stock.', 'name' => 'John', 'business' => 'Retail Shop'],
];
$clients = [];

// Sample cards so you can SEE the design. They only ever show when the page is opened
// on this computer (127.0.0.1 / localhost) and only while the lists above are empty.
$isSample = false;
if (! count($testimonials) && ! count($clients) && in_array(request()->getHost(), ['127.0.0.1', 'localhost'], true)) {
    $isSample = true;
    foreach (['Supermarket', 'Pharmacy', 'Hardware', 'Beauty salon', 'Retail shop'] as $ty) {
        $testimonials[] = ['quote' => 'Sample quote. Replace this with what a real client told you.', 'name' => 'Client name', 'business' => 'Shop name, Town', 'type' => $ty];
    }
}
$useMarquee = count($testimonials) >= 4;
@endphp
@if (count($testimonials) || count($clients))
<style>
.ts-ribbon{display:inline-block;margin-top:16px;font-size:12px;padding:5px 14px;border-radius:999px;background:#FEF3C7;color:#92400E;font-weight:600}
.ts-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:22px;margin-top:40px}
.ts-card{position:relative;padding:30px 28px 24px;border-radius:22px;background:linear-gradient(160deg,#10183a,#0b1020);border:1px solid #1f2a55;display:flex;flex-direction:column;gap:20px;text-align:left;white-space:normal}
.ts-card:before{content:"\201C";position:absolute;top:8px;right:22px;font:800 96px/1 Georgia,serif;color:#2563EB;opacity:.35}
.ts-card p{margin:0;padding-right:36px;color:#e8ecfa;line-height:1.7;font-size:1.04rem;position:relative}
.ts-who{display:flex;align-items:center;gap:14px;margin-top:auto;padding-top:18px;border-top:1px solid #1f2a55}
.ts-av{width:46px;height:46px;border-radius:50%;background:linear-gradient(135deg,#2563EB,#7C3AED);color:#fff;font-weight:700;display:flex;align-items:center;justify-content:center;flex:none}
.ts-who b{display:block;color:#fff;font-size:1rem}.ts-who span{font-size:.88rem;color:#9fb0dc}
.ts-tag{margin-left:auto;font-size:.72rem;padding:4px 10px;border-radius:999px;background:#13204a;color:#93b4ff;font-weight:600;white-space:nowrap}
.ts-mq{overflow:hidden;margin-top:40px;-webkit-mask-image:linear-gradient(90deg,transparent,#000 6%,#000 94%,transparent);mask-image:linear-gradient(90deg,transparent,#000 6%,#000 94%,transparent)}
.ts-track{display:flex;gap:22px;width:max-content;animation:ts-mv 60s linear infinite}
.ts-track:hover{animation-play-state:paused}
.ts-mq .ts-card{width:360px;flex:none}
@keyframes ts-mv{to{transform:translateX(-50%)}}
.ts-logos{display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-top:36px}
.ts-logos span{padding:10px 20px;border-radius:999px;background:#0b1020;border:1px solid #1c2440;color:#cdd5ea;font-weight:700}
@media(prefers-reduced-motion:reduce){.ts-track{animation:none}}
</style>
<section class="dps" id="testimonials">
    <div class="dps-wrap">
        <div class="dps-head rv">
            <span class="dps-k">Trusted by</span>
            <h2>What our customers say</h2>
            @if ($isSample)<span class="ts-ribbon">Sample cards: visible on this computer only</span>@endif
        </div>
        @if (count($testimonials))
            @if ($useMarquee)<div class="ts-mq rv"><div class="ts-track">@else<div class="ts-grid rv">@endif
            @for ($r = 0; $r < ($useMarquee ? 2 : 1); $r++)
                @foreach ($testimonials as $t)
                <figure class="ts-card" style="margin:0" @if($r) aria-hidden="true" @endif>
                    <p>&ldquo;{{ $t['quote'] }}&rdquo;</p>
                    <figcaption class="ts-who">
                        <span class="ts-av">{{ strtoupper(mb_substr($t['name'], 0, 1)) }}</span>
                        <span><b>{{ $t['name'] }}</b><span>{{ $t['business'] }}</span></span>
                        @if (! empty($t['type']))<em class="ts-tag" style="font-style:normal">{{ $t['type'] }}</em>@endif
                    </figcaption>
                </figure>
                @endforeach
            @endfor
            @if ($useMarquee)</div></div>@else</div>@endif
        @endif
        @if (count($clients))
        <div class="ts-logos rv">@foreach ($clients as $c)<span>{{ $c }}</span>@endforeach</div>
        @endif
    </div>
</section>
@endif
