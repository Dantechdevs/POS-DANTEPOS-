@php
$rows = [
    ['Stock levels', 'Counted by hand', 'Updated with every sale'],
    ['Daily profit and reports', 'Hours of adding up', 'Ready in seconds'],
    ['Staff accountability', 'Hard to trace errors', 'Every sale tied to a user'],
    ['Multiple branches', 'Separate books to merge', 'One dashboard for all'],
    ['Customer credit', 'Notebook entries', 'Tracked per customer'],
    ['Receipts and barcodes', 'Handwritten receipts', 'Printed receipts and barcode scanning'],
    ['Setup and support', 'You work it out alone', 'Local team sets up and trains you'],
];
@endphp
<style>
.cp-wrap{max-width:940px;margin:0 auto;overflow-x:auto}
.cp{width:100%;border-collapse:separate;border-spacing:0;min-width:560px}
.cp th,.cp td{padding:16px 20px;text-align:left;border-bottom:1px solid #151b30}
.cp thead th{color:#7f8aa8;font-size:.82rem;text-transform:uppercase;letter-spacing:.1em}
.cp thead th.us{color:#fff;background:linear-gradient(90deg,#2563eb,#7c3aed);border-radius:14px 14px 0 0}
.cp td:first-child{color:#fff;font-weight:700}
.cp td.us{background:#0d1530;color:#e5e9f7;border-left:1px solid #223061;border-right:1px solid #223061}
.cp tr:last-child td.us{border-bottom:1px solid #223061;border-radius:0 0 14px 14px}
.cp .no::before{content:"\2715";color:#f87171;font-weight:800;margin-right:10px}
.cp .yes::before{content:"\2713";color:#4ade80;font-weight:800;margin-right:10px}
</style>
<section class="dps" id="compare">
    <div class="dps-wrap">
        <div class="dps-head rv">
            <span class="dps-k">Compare</span>
            <h2>Why switch from paper and Excel?</h2>
            <p>The old way works until the business grows. Here is what changes.</p>
        </div>
        <div class="cp-wrap rv">
            <table class="cp">
                <thead><tr><th></th><th>Paper / Excel</th><th class="us">DantePOS</th></tr></thead>
                <tbody>
                @foreach ($rows as $r)
                    <tr><td>{{ $r[0] }}</td><td class="no">{{ $r[1] }}</td><td class="us yes">{{ $r[2] }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
