@extends('landing.layout')
@section('title', 'Free Shop Stock Control Checklist | DantePOS')
@section('desc', 'A free printable stock control checklist for Kenyan shop owners: daily, weekly and monthly routines to cut losses.')

@section('content')
@php
$sections = [
    'Every day' => [
        'Count the cash in the till and compare it with the sales report before closing',
        'Record all stock received today against the delivery note',
        'Write down items that sold out or are running low',
        'Record damaged, expired or returned goods',
        'Close the register and back up your records',
    ],
    'Every week' => [
        'Count your fastest-moving items and compare with system stock',
        'Check items close to expiry and sell or discount them first',
        'List your top 10 sellers and your slowest movers',
        'Follow up customers with unpaid credit',
        'Compare supplier prices with your selling prices',
    ],
    'Every month' => [
        'Do a full stock count, one section at a time',
        'Review profit by product and category',
        'Check supplier statements against what you received',
        'Review who has access to what and remove anyone who left',
        'Set reorder levels for the month ahead',
    ],
    'Red flags to investigate' => [
        'The same item is short again and again',
        'Many discounts or voided sales from one cashier',
        'Cash is short on the same days or shifts',
        'Stock you "never sold" keeps disappearing',
        'Expired goods found that nobody flagged',
    ],
];
@endphp
<style>
.ck{max-width:820px;margin:0 auto;padding:56px 24px 80px}
.ck h1{color:#fff;font-size:clamp(1.9rem,4vw,2.6rem);margin:0 0 8px}
.ck .lead{margin:0 0 28px;font-size:1.05rem}
.ck h2{color:#fff;font-size:1.2rem;margin:30px 0 12px;padding-bottom:8px;border-bottom:1px solid #1c2440}
.ck ul{list-style:none;margin:0;padding:0}
.ck li{display:flex;gap:12px;align-items:flex-start;padding:7px 0;color:#cdd5ea}
.ck li i{flex:0 0 18px;height:18px;margin-top:4px;border:2px solid #2563eb;border-radius:4px}
.ck-foot{margin-top:36px;padding:22px;border-radius:16px;background:#0b1020;border:1px solid #1c2440}
@media print{.ck h1,.ck h2{color:#000}.ck li{color:#000}.ck li i{border-color:#000}.ck-foot{border-color:#999;background:#fff}}
</style>
<div class="ck">
    <h1>Shop Stock Control Checklist</h1>
    <p class="lead">A simple routine to cut stock losses. Print it, pin it up and tick it off.</p>
    <button type="button" class="dps-btn no-print" onclick="window.print()">Print or save as PDF</button>

    @foreach ($sections as $title => $items)
        <h2>{{ $title }}</h2>
        <ul>@foreach ($items as $it)<li><i></i><span>{{ $it }}</span></li>@endforeach</ul>
    @endforeach

    <div class="ck-foot">
        <b style="color:#fff">Tired of counting by hand?</b> DantePOS updates stock with every sale and flags low stock for you.
        <a href="{{ url('/') }}#demo" style="color:#60a5fa">Get a free demo</a>.
    </div>
</div>
@endsection
