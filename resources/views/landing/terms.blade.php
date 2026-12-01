@extends('landing.layout')
@section('title', 'Terms of Use | DantePOS')
@section('desc', 'Terms for using the DantePOS website, demo and enquiry services.')

@section('content')
@php $mail = config('landing.email'); @endphp
<style>
.lg{max-width:820px;margin:0 auto;padding:64px 24px 80px}
.lg h1{color:#fff;font-size:clamp(1.9rem,4vw,2.6rem);margin:0 0 6px}
.lg h2{color:#fff;font-size:1.25rem;margin:34px 0 8px}
.lg p,.lg li{line-height:1.8}
.lg small{color:#7f8aa8}
.lg a{color:#60a5fa}
</style>
<div class="lg">
    <h1>Terms of Use</h1>
    <small>Last updated: 27 November 2026</small>

    <h2>About these terms</h2>
    <p>These terms apply to your use of this website and the DantePOS demo, provided by Dantech Developers. By using them you agree to these terms.</p>

    <h2>Website and demo use</h2>
    <ul>
        <li>The demo is for evaluation only. Do not enter real customer, financial or personal data into it.</li>
        <li>Demo data may be reset or deleted at any time without notice.</li>
        <li>Do not attempt to disrupt, copy, reverse engineer or gain unauthorised access to the system.</li>
    </ul>

    <h2>Information on this site</h2>
    <p>We work to keep the information here accurate, but features, plans and availability may change. Estimates from our calculators are illustrations based on the numbers you enter, not guarantees of results.</p>

    <h2>Quotes and services</h2>
    <p>Pricing, setup, training and support for a live installation are agreed in writing with you before work begins. Those agreed terms apply to the service itself.</p>

    <h2>Liability</h2>
    <p>To the extent the law allows, we are not liable for losses arising from use of this website or the demo. Nothing here limits any right you have under Kenyan law that cannot be limited.</p>

    <h2>Governing law</h2>
    <p>These terms are governed by the laws of Kenya.</p>

    <h2>Contact</h2>
    <p>Questions about these terms: <a href="mailto:{{ $mail }}">{{ $mail }}</a>.</p>
</div>
@endsection
