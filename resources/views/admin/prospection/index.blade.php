@extends('layouts.admin')

@section('title', 'Prospection')
@section('topbar_label', 'Prospection')

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-white sm:text-3xl">Prospection</h1>
            <p class="mt-2 text-sm leading-relaxed text-zinc-400">
                La prospection B2B reste sur son portail dédié. Cet espace est la porte d’entrée depuis l’administration.
            </p>
        </div>

        @if ($prospectsUrl !== '')
            <a
                href="{{ $prospectsUrl }}"
                class="inline-flex items-center gap-2 rounded-xl border border-orange-500/40 bg-orange-500/10 px-4 py-3 text-sm font-semibold text-orange-100 transition hover:bg-orange-500/20"
            >
                Ouvrir le portail prospects
            </a>
        @else
            <p class="rounded-xl border border-zinc-800 bg-zinc-900/60 px-4 py-3 text-sm text-zinc-400">
                Le portail prospects n’est pas configuré sur cet environnement.
            </p>
        @endif
    </div>
@endsection
