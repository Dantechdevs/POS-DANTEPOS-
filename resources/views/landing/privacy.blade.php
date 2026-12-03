@extends('landing.layout')
@section('title', 'Privacy Policy | DantePOS')
@section('desc', 'How DantePOS collects, uses and protects your personal data in line with the Kenya Data Protection Act, 2019.')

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
    <h1>Privacy Policy</h1>
    <small>Last updated: 27 November 2026</small>

    <h2>Who we are</h2>
    <p>DantePOS is a point of sale system provided by Dantech Developers ("we", "us"). This policy explains how we handle personal data collected through this website, in line with the Kenya Data Protection Act, 2019.</p>

    <h2>What we collect</h2>
    <ul>
        <li>Details you give us in our forms: your name, phone number, business type and any message.</li>
        <li>Messages you send us on WhatsApp, by phone or by email.</li>
        <li>Basic usage data such as pages visited and button clicks, if analytics is enabled on this site. This may use cookies.</li>
    </ul>

    <h2>How we use it</h2>
    <ul>
        <li>To contact you about a demo, quote or the free checklist you asked for.</li>
        <li>To improve this website and understand which pages and campaigns work.</li>
        <li>To meet legal and accounting obligations.</li>
    </ul>

    <h2>Sharing</h2>
    <p>We do not sell your personal data. We may share it with service providers who help us run this site (for example hosting and analytics providers), and where the law requires it.</p>

    <h2>Retention and security</h2>
    <p>We keep enquiry details only as long as needed to follow up and serve you, then delete or anonymise them. We use reasonable technical and organisational measures to protect your data.</p>

    <h2>Your rights</h2>
    <p>You may ask to see, correct or delete the personal data we hold about you, and to object to its use for marketing. To do so, email <a href="mailto:{{ $mail }}">{{ $mail }}</a>.</p>

    <h2>Changes</h2>
    <p>We may update this policy and will change the date above when we do.</p>
</div>
@endsection
