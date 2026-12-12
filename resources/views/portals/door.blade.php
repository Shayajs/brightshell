@extends('layouts.auth')

@section('title', $title)

@section('content')
    <a href="{{ $siteUrl }}" class="auth-back-link">← Retour au site</a>

    <h1 class="auth-title">{{ $title }}</h1>
    <p class="auth-subtitle">{{ $lead }}</p>

    <div class="bs-actions bs-actions--stack">
        @if ($primaryUrl)
            <a href="{{ $primaryUrl }}" class="auth-submit">{{ $primaryLabel }}</a>
        @endif
        <a href="{{ $siteUrl }}" class="bs-btn bs-btn--secondary bs-btn--block">Site BrightShell</a>
    </div>
@endsection
