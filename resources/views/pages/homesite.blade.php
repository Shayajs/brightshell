@use('App\Support\BrightshellBrand')

@push('head')
    <title>BrightShell — L’application que votre activité ouvre vraiment</title>
    <meta name="title" content="BrightShell — L’application que votre activité ouvre vraiment">
    <meta name="description" content="BrightShell construit des applications mobiles, des sites et des serveurs pour les dirigeants qui ont besoin d’un outil utilisé chaque jour. Projets sur mesure, un seul interlocuteur : Lucas Espinar.">
    <meta name="robots" content="index, follow">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('homesite') }}">
    <meta property="og:title" content="BrightShell — L’application que votre activité ouvre vraiment">
    <meta property="og:description" content="Apps mobiles, sites et serveurs. Un outil qui tourne, pas une maquette. Lucas Espinar, fondateur.">
    <meta property="og:image" content="{{ BrightshellBrand::siteLogoUrl() }}">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="BrightShell">
    <link rel="canonical" href="{{ route('homesite') }}">
@endpush

@push('vite')
    @vite(['resources/js/home-gate.js'])
@endpush

@extends('layouts.app', ['bodyClass' => 'homesite-page vitrine-top-chrome'])

@php
    $backgroundMinimal = true;
    $mainClass = 'homesite-main';
    $showNavLinks = true;
    $showScrollIndicator = false;
@endphp

@section('content')
    @include('pages.partials.homesite-content')
@endsection

@section('top-nav-links')
    <li>
        <a href="{{ route('home') }}" data-homesite-back>Accueil</a>
    </li>
    <li>
        <a href="#apps">Apps</a>
    </li>
    <li>
        <a href="#realisations">Réalisations</a>
    </li>
    <li>
        <a href="{{ route('cv') }}">CV</a>
    </li>
    <li>
        <a href="{{ route('contact') }}" class="nav-link-btn nav-link-btn--primary">Contact</a>
    </li>
@endsection
