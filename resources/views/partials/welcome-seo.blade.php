@php
$seoTitle = 'DantePOS | POS System for Kenyan Businesses';
$seoDesc  = 'DantePOS is a point of sale system built for Kenyan supermarkets, pharmacies, hardware shops, salons, retail shops and wholesalers. Fast checkout, stock control, reports and multi-branch management.';
$seoImg   = asset('images/industries/supermarket.jpg');
@endphp
<meta name="description" content="{{ $seoDesc }}">
<meta name="keywords" content="POS system Kenya, point of sale Kenya, supermarket POS, pharmacy POS, hardware POS, retail POS software, inventory management Kenya, DantePOS">
<meta name="theme-color" content="#2563eb">
<link rel="canonical" href="{{ url('/') }}">
<link rel="icon" type="image/png" href="{{ asset('images/dantepos-logo.png') }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="DantePOS">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDesc }}">
<meta property="og:url" content="{{ url('/') }}">
<meta property="og:image" content="{{ $seoImg }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDesc }}">
<meta name="twitter:image" content="{{ $seoImg }}">
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'SoftwareApplication',
    'name' => 'DantePOS',
    'applicationCategory' => 'BusinessApplication',
    'operatingSystem' => 'Web',
    'description' => $seoDesc,
    'url' => url('/'),
    'image' => $seoImg,
    'publisher' => [
        '@type' => 'Organization',
        'name' => 'Dantech Developers',
        'email' => 'dantechdevs@gmail.com',
        'telephone' => '+254712328150',
        'url' => 'https://github.com/Dantechdevs',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
