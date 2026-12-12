@use('App\Support\BrightshellBrand')

@push('head')
    <!-- Primary Meta Tags -->
    <title>BrightShell - Développement Web Full Stack | Solutions Innovantes</title>
    <meta name="title" content="BrightShell - Développement Web Full Stack | Solutions Innovantes">
    <meta name="description" content="BrightShell propose des solutions de développement web full stack sur mesure. Développement d'applications web modernes, systèmes de gestion, bases de données et interfaces utilisateur innovantes. Expertise en PHP, Symfony, JavaScript, TypeScript et architecture T3 Stack.">
    <meta name="keywords" content="développement web, full stack, PHP, Symfony, Laravel, JavaScript, TypeScript, développement sur mesure, applications web, systèmes de gestion, bases de données, interface utilisateur, SEO, DevOps, Bussac-Forêt, France">
    <meta name="author" content="BrightShell - Lucas ESPINAR">
    <meta name="robots" content="index, follow">
    <meta name="language" content="French">
    <meta name="revisit-after" content="7 days">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="BrightShell - Développement Web Full Stack | Solutions Innovantes">
    <meta property="og:description" content="Créateur de site web ou de solutions web, créateur de logiciels, venez visiter notre site internet si vous souhaitez découvrir nos solutions et nos prestations !">
    <meta property="og:image" content="{{ BrightshellBrand::siteLogoUrl() }}">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="BrightShell">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url('/') }}">
    <meta property="twitter:title" content="BrightShell - Développement Web Full Stack | Solutions Innovantes">
    <meta property="twitter:description" content="Créateur de site web ou de solutions web, créateur de logiciels, venez visiter notre site internet si vous souhaitez découvrir nos solutions et nos prestations !">
    <meta property="twitter:image" content="{{ BrightshellBrand::siteLogoUrl() }}">
    <meta property="twitter:creator" content="@lucas_shaya">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url('/') }}">
@endpush

@push('schema')
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "LocalBusiness",
      "name": "BrightShell",
      "description": "Solutions de développement web full stack sur mesure. Applications web modernes, systèmes de gestion, bases de données et interfaces utilisateur innovantes.",
      "url": "{{ url('/') }}",
      "logo": "{{ BrightshellBrand::siteLogoUrl() }}",
      "image": "{{ BrightshellBrand::siteLogoUrl() }}",
      "address": {
        "@@type": "PostalAddress",
        "addressLocality": "Bussac-Forêt",
        "addressCountry": "FR"
      },
      "founder": {
        "@@type": "Person",
        "name": "Lucas ESPINAR"
      },
      "areaServed": "FR",
      "serviceType": "Développement Web Full Stack",
      "priceRange": "€€"
    }
    </script>
@endpush

@extends('layouts.app', ['bodyClass' => 'home-vitrine home-vitrine--immersive vitrine-top-chrome'])

@php
    $showNavLinks = true;
    $showScrollIndicator = false;
@endphp

@section('content')
    <div class="home-gate-stage" id="home-gate-stage" data-home-gate-stage>
        <div class="home-gate-panel" data-home-gate-panel>
            <canvas id="hero-canvas" class="home-aurora-canvas" aria-hidden="true"></canvas>

            <!-- Logo : silhouette masquée + lumière / grain (volume sans asset 3D) -->
            <div
                class="logo-container"
                style="--logo-url: url('{{ BrightshellBrand::siteLogoUrl() }}')"
            >
                <div
                    class="main-logo-stack"
                    role="img"
                    aria-label="Logo BrightShell - Développement Web Full Stack - Solutions innovantes"
                >
                    <span class="main-logo-bloom" aria-hidden="true"></span>
                    <span class="main-logo-depth" aria-hidden="true"></span>
                    <span class="main-logo-lit" aria-hidden="true"></span>
                    <span class="main-logo-sheen" aria-hidden="true"></span>
                </div>
            </div>

            <!-- Brand Name with wireframe typography -->
            <div class="brand-name" id="brand-name-clipped">
                <!-- Le texte clippé sera généré ici par JavaScript -->
            </div>
        </div>
    </div>

    <button
        type="button"
        class="home-scroll-hint"
        data-home-gate-trigger
        aria-label="Découvrir le site"
    >
        <span class="home-scroll-hint__stack" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
        </span>
    </button>
@endsection

@push('vite')
    @vite(['resources/js/app.js', 'resources/js/home-gate.js'])
@endpush

@section('top-nav-links')
    <li>
        <button type="button" class="nav-link-btn nav-link-btn--primary" data-home-gate-trigger>
            Découvrir
        </button>
    </li>
    <li>
        <a href="{{ route('homesite') }}#realisations" data-home-gate-trigger data-home-gate-hash="realisations">Réalisations</a>
    </li>
    <li>
        <a href="{{ route('cv') }}">CV</a>
    </li>
    <li>
        <a href="{{ route('contact') }}">Contact</a>
    </li>
@endsection
