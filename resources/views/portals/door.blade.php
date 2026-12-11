@extends('layouts.auth')

@section('title', $title)

@section('content')
    <a href="{{ $siteUrl }}" class="auth-back-link">← Retour au site</a>

    <h1 class="auth-title">{{ $title }}</h1>
    <p class="auth-subtitle">{{ $lead }}</p>

    @if ($primaryUrl)
        <a href="{{ $primaryUrl }}" class="auth-submit">{{ $primaryLabel }}</a>
    @endif
@endsection
