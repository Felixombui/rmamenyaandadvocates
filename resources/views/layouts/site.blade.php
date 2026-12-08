<!DOCTYPE html>
<html lang="en-KE">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
@php
  $title = $title ?? ($firm['short_name'].' | Advocates in Westlands, Nairobi');
  $description = $description ?? 'Founder-led Nairobi law firm in Westlands.';
  $keywords = $keywords ?? $firm['keywords_base'];
  $robots = $robots ?? 'index, follow';
  $canonical = $canonical ?? $firm['public_url'].'/';
  $og_type = $og_type ?? 'website';
  $og_image = $og_image ?? $firm['public_url'].'/assets/logo-full.png';
  $nav = $nav ?? '';
  $crumbs = $crumbs ?? [];
  $schemas = $schemas ?? ['organization'];
@endphp
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ $keywords }}">
<meta name="author" content="{{ $firm['legal_name'] }}">
<meta name="robots" content="{{ $robots }}">
<meta name="googlebot" content="{{ $robots }}">
<meta name="theme-color" content="#0a2150">
<meta name="color-scheme" content="light">
<meta name="format-detection" content="telephone=yes">
<meta name="geo.region" content="KE-30">
<meta name="geo.placename" content="Westlands, Nairobi">
<meta name="geo.position" content="{{ $firm['geo']['lat'] }};{{ $firm['geo']['lng'] }}">
<meta name="ICBM" content="{{ $firm['geo']['lat'] }}, {{ $firm['geo']['lng'] }}">
<link rel="canonical" href="{{ $canonical }}">
<link rel="alternate" hreflang="en-KE" href="{{ $canonical }}">
<link rel="alternate" hreflang="en" href="{{ $canonical }}">
<link rel="alternate" hreflang="x-default" href="{{ $canonical }}">
<meta property="og:type" content="{{ $og_type }}">
<meta property="og:site_name" content="{{ $firm['legal_name'] }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="en_KE">
<meta property="og:image" content="{{ $og_image }}">
<meta property="og:image:alt" content="{{ $firm['legal_name'] }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $og_image }}">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
<link rel="icon" type="image/png" href="{{ asset('assets/favicon-192.png') }}" sizes="192x192">
<link rel="apple-touch-icon" href="{{ asset('assets/favicon-192.png') }}">
<link rel="manifest" href="{{ route('manifest') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}?v=5">
<script src="{{ asset('js/site-config.js') }}?v=4"></script>
@include('seo.schemas')
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>
@include('partials.header')
<main id="main">
    @yield('content')
</main>
@include('partials.footer')
@include('partials.whatsapp')
<script src="{{ asset('js/main.js') }}?v=4"></script>
</body>
</html>
