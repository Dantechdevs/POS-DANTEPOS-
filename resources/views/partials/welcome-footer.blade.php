@php
$f = [
    'phone'    => '+254 712 328 150',
    'whatsapp' => '254712328150',
    'email'    => 'dantechdevs@gmail.com',
    'location' => 'Nairobi, Kenya',
];
@endphp

<style>
.dpf{background:#05070d;color:#a8b0c3;font-family:inherit;position:relative;overflow:hidden}
.dpf::before{content:"";position:absolute;inset:0 0 auto 0;height:1px;background:linear-gradient(90deg,transparent,#2563eb,transparent)}
.dpf a{color:#a8b0c3;text-decoration:none;transition:color .2s,transform .2s}
.dpf a:hover{color:#fff}
.dpf-wrap{max-width:1180px;margin:0 auto;padding:0 24px}
.dpf-cta{margin:-1px 0 0;padding:56px 0 8px}
.dpf-cta-box{display:flex;flex-wrap:wrap;gap:20px;align-items:center;justify-content:space-between;padding:32px 36px;border-radius:20px;background:linear-gradient(120deg,#1d4ed8,#2563eb 55%,#7c3aed);color:#fff;box-shadow:0 18px 50px rgba(37,99,235,.35)}
.dpf-cta-box h3{margin:0 0 4px;font-size:1.5rem;font-weight:800;color:#fff}
.dpf-cta-box p{margin:0;opacity:.9}
.dpf-btn{display:inline-block;padding:14px 28px;border-radius:999px;background:#fff;color:#1d4ed8!important;font-weight:700;box-shadow:0 6px 18px rgba(0,0,0,.25)}
.dpf-btn:hover{transform:translateY(-2px)}
.dpf-grid{display:grid;grid-template-columns:1.6fr 1fr 1fr 1.3fr;gap:40px;padding:56px 0 40px}
.dpf-brand{display:flex;align-items:center;gap:12px;color:#fff;font-weight:800;font-size:1.35rem}
.dpf-brand img{width:46px;height:46px;border-radius:50%;background:#fff;object-fit:contain}
.dpf-about{margin:16px 0 20px;line-height:1.7;font-size:.95rem;max-width:340px}
.dpf-social{display:flex;gap:10px}
.dpf-social a{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#0f1424;border:1px solid #1c2440}
.dpf-social a:hover{background:#2563eb;border-color:#2563eb;transform:translateY(-3px)}
.dpf-social svg{width:18px;height:18px;fill:#fff}
.dpf h5{margin:0 0 16px;color:#fff;font-size:.85rem;letter-spacing:.12em;text-transform:uppercase}
.dpf ul{list-style:none;margin:0;padding:0}
.dpf li{margin-bottom:11px;font-size:.95rem}
.dpf li a:hover{transform:translateX(4px);display:inline-block}
.dpf-contact li{display:flex;gap:10px;align-items:flex-start}
.dpf-contact svg{width:16px;height:16px;fill:#2563eb;flex:0 0 16px;margin-top:4px}
.dpf-badges{display:flex;flex-wrap:wrap;gap:8px;margin-top:18px}
.dpf-badges span{padding:5px 12px;border-radius:999px;font-size:.75rem;font-weight:600;background:#0f1424;border:1px solid #1c2440;color:#cdd5ea}
.dpf-bottom{border-top:1px solid #151b30;padding:22px 0;display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;font-size:.85rem}
.dpf-bottom b{color:#fff}
@media(max-width:900px){.dpf-grid{grid-template-columns:1fr 1fr}}
@media(max-width:560px){.dpf-grid{grid-template-columns:1fr;gap:30px}.dpf-cta-box{padding:26px 22px}.dpf-bottom{flex-direction:column;text-align:center}}
</style>

<footer class="dpf">
    <div class="dpf-wrap">
        <div class="dpf-cta">
            <div class="dpf-cta-box">
                <div>
                    <h3>Ready to run your business smarter?</h3>
                    <p>See DantePOS in action. We will set it up for your shop, pharmacy or warehouse.</p>
                </div>
                <a class="dpf-btn" href="https://wa.me/{{ $f['whatsapp'] }}?text={{ urlencode('Hello, I would like a DantePOS demo') }}" target="_blank" rel="noopener">Get a Demo</a>
            </div>
        </div>

        <div class="dpf-grid">
            <div>
                <div class="dpf-brand"><img src="{{ asset('images/dantepos-logo.png') }}" alt="DantePOS"> DantePOS</div>
                <p class="dpf-about">Point of sale built for Kenyan businesses. Sell faster, track stock, accept M-Pesa and stay on top of every branch.</p>
                </div>

            <div>
                <h5>Product</h5>
                <ul>
                    <li><a href="{{ url('/') }}#features">Features</a></li>
                    <li><a href="{{ url('/') }}#industries">Industries</a></li>
                    <li><a href="{{ url('/') }}#pricing">Pricing</a></li>
                    <li><a href="{{ url('/login') }}">Login</a></li>
                </ul>
            </div>

            <div>
                <h5>Built for</h5>
                <ul>
                    <li><a href="{{ url('/pos-for-supermarkets') }}">Supermarkets</a></li>
                    <li><a href="{{ url('/pos-for-pharmacies') }}">Pharmacies</a></li>
                    <li><a href="{{ url('/pos-for-hardware-shops') }}">Hardware Shops</a></li>
                    <li><a href="{{ url('/pos-for-beauty-salons') }}">Beauty Salons</a></li>
                    <li><a href="{{ url('/pos-for-retail-shops') }}">Retail Shops</a></li>
                    <li><a href="{{ url('/pos-for-wholesale') }}">Wholesale</a></li>
                </ul>
            </div>

            <div id="contact" class="dpf-contact">
                <h5>Contact</h5>
                <ul>
                    <li><svg viewBox="0 0 24 24"><path d="M6.6 10.800a15 15 0 0 0 6.600 6.600l2.200-2.200a1 1 0 0 1 1-.25 11 11 0 0 0 3.600.6 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.500a1 1 0 0 1 1 1c0 1.300.2 2.500.6 3.600a1 1 0 0 1-.25 1Z"/></svg><a href="tel:{{ preg_replace('/\s+/', '', $f['phone']) }}">{{ $f['phone'] }}</a></li>
                    <li><svg viewBox="0 0 24 24"><path d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Zm9 7.3L4.500 7v.2l7.500 5.300L19.500 7.200V7L12 12.300Z"/></svg><a href="mailto:{{ $f['email'] }}">{{ $f['email'] }}</a></li>
                    <li><svg viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7Zm0 9.500A2.500 2.500 0 1 1 12 6.500a2.500 2.500 0 0 1 0 5Z"/></svg>{{ $f['location'] }}</li>
                </ul>
                <div class="dpf-badges"><span>M-Pesa</span><span>Multi-branch</span></div>
            </div>
        </div>

        <div class="dpf-bottom">
            <div>&copy; {{ date('Y') }} <b>DantePOS</b>. All rights reserved.</div>
            <div><a href="{{ url('/privacy-policy') }}">Privacy Policy</a> &middot; <a href="{{ url('/terms') }}">Terms</a></div>
            <div>Built with care in Kenya by <a href="https://github.com/Dantechdevs" target="_blank" rel="noopener"><b>Dantechdevs Developers</b></a></div>
        </div>
    </div>
</footer>
