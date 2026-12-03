@php
$industries = [
    ['supermarket',  'Supermarkets',          'Fast checkout, barcode scanning, stock control'],
    ['pharmacy',     'Pharmacies',            'Batch & expiry tracking, fast dispensing'],
    ['hardware',     'Hardware Shops',        'Thousands of SKUs, credit & quotations'],
    ['beauty-salon', 'Beauty Salons',         'Services, products, staff commissions'],
    ['retail',       'Retail Shops',          'Sales, discounts, loyalty and reports'],
    ['wholesale',    'Wholesale & Warehouse', 'Bulk pricing, multi-branch stock'],
];
$slugs=['supermarket'=>'supermarkets','pharmacy'=>'pharmacies','hardware'=>'hardware-shops','beauty-salon'=>'beauty-salons','retail'=>'retail-shops','wholesale'=>'wholesale'];
@endphp

<style>
.ind-marquee{overflow:hidden;width:100%;position:relative;padding:10px 0}
.ind-marquee::before,.ind-marquee::after{content:"";position:absolute;top:0;bottom:0;width:80px;z-index:2;pointer-events:none}
.ind-marquee::before{left:0;background:linear-gradient(to right,var(--ind-fade,#000),transparent)}
.ind-marquee::after{right:0;background:linear-gradient(to left,var(--ind-fade,#000),transparent)}
.ind-track{display:flex;gap:20px;width:max-content;animation:ind-scroll 40s linear infinite}
.ind-marquee:hover .ind-track{animation-play-state:paused}
.ind-card{display:block;text-decoration:none;position:relative;flex:0 0 320px;height:200px;border-radius:16px;overflow:hidden;box-shadow:0 8px 24px rgba(0,0,0,.18)}
.ind-card picture{display:block;width:100%;height:100%}
.ind-card img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s}
.ind-card:hover img{transform:scale(1.06)}
.ind-card .ind-cap{position:absolute;inset:auto 0 0 0;padding:34px 16px 14px;color:#fff;background:linear-gradient(to top,rgba(0,0,0,.85),rgba(0,0,0,0))}
.ind-cap h4{margin:0;font-size:1.05rem;font-weight:700}
.ind-cap p{margin:2px 0 0;font-size:.8rem;opacity:.9}
@keyframes ind-scroll{from{transform:translateX(0)}to{transform:translateX(calc(-50% - 10px))}}
@media (prefers-reduced-motion:reduce){.ind-track{animation:none}}
@media (max-width:640px){.ind-card{flex-basis:260px;height:170px}}
</style>

<div class="ind-marquee">
    <div class="ind-track">
        @foreach (array_merge($industries, $industries) as $i)
            <a class="ind-card" href="{{ url('/pos-for-'.$slugs[$i[0]]) }}">
                <picture>@if (file_exists(public_path('images/industries/'.$i[0].'.webp')))<source type="image/webp" srcset="{{ asset('images/industries/'.$i[0].'.webp') }}">@endif<img src="{{ asset('images/industries/'.$i[0].'.jpg') }}" alt="{{ $i[1] }}" loading="lazy"></picture>
                <div class="ind-cap"><h4>{{ $i[1] }}</h4><p>{{ $i[2] }}</p></div>
            </a>
        @endforeach
    </div>
</div>
