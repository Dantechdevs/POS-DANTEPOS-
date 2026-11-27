@php
$wa = '254712328150';
// Set 'price' to a string like 'KES 2,500' and 'per' to '/month' when you decide. null shows "Custom quote".
$plans = [
    ['name' => 'Starter', 'for' => 'A single shop getting started', 'price' => null, 'per' => '', 'popular' => false,
     'features' => ['Fast sales and printed receipts', 'Product and stock management', 'Barcode scanning', 'Daily sales reports', 'One location']],
    ['name' => 'Business', 'for' => 'Growing shops with a team', 'price' => null, 'per' => '', 'popular' => true,
     'features' => ['Everything in Starter', 'Multiple users with roles', 'Customer credit and debtors', 'Purchases and suppliers', 'Expense tracking and profit reports']],
    ['name' => 'Enterprise', 'for' => 'Chains, distributors and wholesalers', 'price' => null, 'per' => '', 'popular' => false,
     'features' => ['Everything in Business', 'Multi-branch stock control', 'Custom reports and integrations', 'Staff training and onboarding', 'Priority support']],
];
@endphp
<style>
.pr-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;align-items:stretch}
.pr-card{position:relative;display:flex;flex-direction:column;padding:34px 28px;border-radius:22px;background:#0b1020;border:1px solid #1c2440}
.pr-card.pop{background:linear-gradient(160deg,#10183a,#0b1020);border-color:#2563eb;box-shadow:0 24px 60px rgba(37,99,235,.28);transform:scale(1.03)}
.pr-badge{position:absolute;top:-14px;left:50%;transform:translateX(-50%);padding:5px 16px;border-radius:999px;background:linear-gradient(90deg,#2563eb,#7c3aed);color:#fff;font-size:.75rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase}
.pr-card h3{margin:0;color:#fff;font-size:1.35rem;font-weight:800}
.pr-for{margin:6px 0 20px;font-size:.92rem}
.pr-price{color:#fff;font-size:1.9rem;font-weight:800;margin-bottom:22px}
.pr-price small{font-size:.9rem;font-weight:500;color:#a8b0c3}
.pr-card ul{list-style:none;margin:0 0 28px;padding:0;flex:1}
.pr-card li{position:relative;padding:0 0 12px 28px;font-size:.95rem;color:#cdd5ea}
.pr-card li::before{content:"";position:absolute;left:0;top:3px;width:18px;height:18px;border-radius:50%;background:#2563eb url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 12.5l4.5 4.5L19 7.500'/%3E%3C/svg%3E") center/12px no-repeat}
.pr-card .dps-btn{text-align:center}
@media(max-width:900px){.pr-grid{grid-template-columns:1fr;max-width:460px;margin:0 auto}.pr-card.pop{transform:none}}
</style>
<section class="dps alt" id="pricing">
    <div class="dps-wrap">
        <div class="dps-head rv">
            <span class="dps-k">Pricing</span>
            <h2>A plan for every business size</h2>
            <p>Simple, honest pricing. Tell us about your business and we will send a quote the same day.</p>
        </div>
        <div class="pr-grid">
            @foreach ($plans as $p)
                <div class="pr-card rv {{ $p['popular'] ? 'pop' : '' }}" style="transition-delay:{{ $loop->index * 100 }}ms">
                    @if ($p['popular'])<span class="pr-badge">Most popular</span>@endif
                    <h3>{{ $p['name'] }}</h3>
                    <p class="pr-for">{{ $p['for'] }}</p>
                    <div class="pr-price">
                        @if ($p['price']) {{ $p['price'] }} <small>{{ $p['per'] }}</small>
                        @else Custom quote <small>tailored to you</small>
                        @endif
                    </div>
                    <ul>@foreach ($p['features'] as $f)<li>{{ $f }}</li>@endforeach</ul>
                    <a class="dps-btn {{ $p['popular'] ? '' : 'ghost' }}" href="https://wa.me/{{ $wa }}?text={{ urlencode('Hello DantePOS, I am interested in the ' . $p['name'] . ' plan.') }}" target="_blank" rel="noopener">Get a quote</a>
                </div>
            @endforeach
        </div>
    </div>
</section>
