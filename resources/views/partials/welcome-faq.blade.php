@php
// Keep these answers matching what your build actually does today.
$faqs = [
    ['Can DantePOS take M-Pesa payments?', 'DantePOS supports M-Pesa as a payment type so every sale and customer payment is recorded against the right method. Ask us during your demo about STK Push setup for your till.'],
    ['Does it work with KRA eTIMS?', 'KRA eTIMS support is part of our compliance roadmap. Contact us for the current status and what your business needs.'],
    ['Can I keep selling when the internet is down?', 'Yes. DantePOS can be installed on your shop PC so selling continues without internet, and your sales sync to the online server when you reconnect.'],
    ['Can I manage more than one branch?', 'Yes. Each branch has its own stock and sales, and you see everything together from one dashboard with transfers between branches.'],
    ['What equipment do I need?', 'Any PC, laptop or tablet with a browser. DantePOS works with barcode scanners and receipt printers, so you can start with what you already have.'],
    ['Do you help with setup and training?', 'Yes. We handle installation, importing your products and training your staff so your team is confident from day one.'],
    ['How is my data protected?', 'Every user gets a role with limited permissions, so cashiers only see what they should. We can also set up regular backups of your data.'],
];
@endphp
<style>
.fq-list{max-width:820px;margin:0 auto;display:grid;gap:14px}
.fq-list details{background:#0b1020;border:1px solid #1c2440;border-radius:16px;transition:border-color .2s}
.fq-list details[open]{border-color:#2563eb}
.fq-list summary{list-style:none;cursor:pointer;padding:20px 56px 20px 24px;color:#fff;font-weight:700;font-size:1.02rem;position:relative}
.fq-list summary::-webkit-details-marker{display:none}
.fq-list summary::after{content:"+";position:absolute;right:22px;top:50%;transform:translateY(-50%);font-size:1.6rem;font-weight:400;color:#60a5fa;transition:transform .25s}
.fq-list details[open] summary::after{transform:translateY(-50%) rotate(45deg)}
.fq-list p{margin:0;padding:0 24px 22px;line-height:1.75}
</style>
<section class="dps" id="faq">
    <div class="dps-wrap">
        <div class="dps-head rv">
            <span class="dps-k">FAQ</span>
            <h2>Questions shop owners ask us</h2>
            <p>Not seeing your question? Send us a message and we will answer it.</p>
        </div>
        <div class="fq-list">
            @foreach ($faqs as $q)
                <details class="rv" style="transition-delay:{{ $loop->index * 60 }}ms">
                    <summary>{{ $q[0] }}</summary>
                    <p>{{ $q[1] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
