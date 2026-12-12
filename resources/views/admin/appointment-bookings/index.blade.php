@use('App\Models\AppointmentBooking')

@extends('layouts.admin')
@section('title', 'Demandes de rendez-vous')
@section('topbar_label', 'Agenda')

@php
    $chip = fn (bool $on) => 'rounded-lg border px-3 py-1.5 text-xs font-semibold transition '.($on
        ? 'border-indigo-500/50 bg-indigo-500/10 text-indigo-300'
        : 'border-zinc-700 text-zinc-400 hover:border-zinc-600');
    $statusClasses = [
        AppointmentBooking::STATUS_PENDING => 'border-amber-500/40 bg-amber-500/10 text-amber-300',
        AppointmentBooking::STATUS_CONFIRMED => 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300',
        AppointmentBooking::STATUS_CANCELLED => 'border-zinc-700 bg-zinc-800/60 text-zinc-400',
    ];
@endphp

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-white">Demandes de rendez-vous</h1>
            <p class="mt-1 text-sm text-zinc-500">
                {{ $bookings->total() }} demande(s) pour ce filtre
                @if ($pendingCount > 0)
                    · <span class="text-amber-300">{{ $pendingCount }} en attente de réponse</span>
                @endif
            </p>
        </div>
        <a href="{{ route('agenda.manage') }}" class="rounded-lg border border-zinc-700 px-3 py-2 text-xs font-semibold text-zinc-300 hover:border-zinc-600">Gérer les créneaux</a>
    </div>

    @include('layouts.partials.flash')

    <div class="flex flex-wrap items-center gap-2">
        <span class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Statut :</span>
        @foreach (AppointmentBooking::statusChoices() as $value => $label)
            <a href="{{ route('admin.appointment-bookings.index', ['status' => $value, 'when' => $currentWhen]) }}" class="{{ $chip($currentStatus === $value) }}">{{ $label }}</a>
        @endforeach
        <a href="{{ route('admin.appointment-bookings.index', ['status' => 'all', 'when' => $currentWhen]) }}" class="{{ $chip(! array_key_exists($currentStatus, AppointmentBooking::statusChoices())) }}">Tous</a>

        <span class="ml-4 text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Période :</span>
        <a href="{{ route('admin.appointment-bookings.index', ['status' => $currentStatus, 'when' => 'upcoming']) }}" class="{{ $chip($currentWhen === 'upcoming') }}">À venir</a>
        <a href="{{ route('admin.appointment-bookings.index', ['status' => $currentStatus, 'when' => 'past']) }}" class="{{ $chip($currentWhen === 'past') }}">Passés</a>
    </div>

    <div class="grid gap-4">
        @forelse ($bookings as $booking)
            <article @class([
                'rounded-2xl border bg-zinc-900/50 p-5 ring-1 ring-white/5',
                'border-amber-500/30' => $booking->status === AppointmentBooking::STATUS_PENDING,
                'border-zinc-800' => $booking->status !== AppointmentBooking::STATUS_PENDING,
            ])>
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="font-display text-lg font-bold text-white">
                            @if ($booking->halfDayLines() !== [])
                                {{ implode(' · ', $booking->halfDayLines()) }}
                            @else
                                {{ $booking->slot?->formattedRange() ?? 'Sans horaire' }}
                            @endif
                        </p>
                        <p class="mt-1 text-sm text-zinc-300">
                            {{ $booking->fullName() }}
                            · <a href="mailto:{{ $booking->email }}" class="font-mono text-xs text-indigo-400 hover:text-indigo-300">{{ $booking->email }}</a>
                            @if ($booking->phone)
                                · <a href="tel:{{ $booking->phone }}" class="font-mono text-xs text-indigo-400 hover:text-indigo-300">{{ $booking->phone }}</a>
                            @endif
                        </p>
                        <p class="mt-1 text-xs text-zinc-500">Demandé le {{ $booking->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    <span class="rounded-md border px-2 py-1 text-xs font-semibold {{ $statusClasses[$booking->status] ?? '' }}">{{ $booking->statusLabel() }}</span>
                </div>

                @if ($booking->message)
                    <p class="mt-4 whitespace-pre-line rounded-lg border border-zinc-800 bg-zinc-950/60 px-4 py-3 text-sm text-zinc-300">{{ $booking->message }}</p>
                @endif

                <form method="POST" action="{{ route('admin.appointment-bookings.update', $booking) }}" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    @method('PATCH')
                    <label class="min-w-[16rem] flex-1">
                        <span class="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Mot pour le visiteur (optionnel, joint à l’e-mail)</span>
                        <input type="text" name="note" maxlength="2000" class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-zinc-200 placeholder:text-zinc-600" placeholder="Ex. Je vous appelle sur ce numéro.">
                    </label>
                    @if ($booking->status !== AppointmentBooking::STATUS_CONFIRMED)
                        <button type="submit" name="status" value="{{ AppointmentBooking::STATUS_CONFIRMED }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-500">Confirmer</button>
                    @endif
                    @if ($booking->status !== AppointmentBooking::STATUS_CANCELLED)
                        <button type="submit" name="status" value="{{ AppointmentBooking::STATUS_CANCELLED }}" class="rounded-lg border border-red-500/40 px-4 py-2 text-xs font-semibold text-red-300 hover:bg-red-500/10" onclick="return confirm({{ \Illuminate\Support\Js::from(($booking->status === AppointmentBooking::STATUS_PENDING ? 'Refuser cette demande et prévenir ' : 'Annuler ce rendez-vous et prévenir ').$booking->first_name.' par e-mail ?') }})">{{ $booking->status === AppointmentBooking::STATUS_PENDING ? 'Refuser' : 'Annuler' }}</button>
                    @endif
                </form>
            </article>
        @empty
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900/50 p-8">
                @include('layouts.partials.empty-state', [
                    'title' => 'Aucune demande',
                    'text' => 'Aucune demande de rendez-vous pour ce filtre.',
                ])
            </div>
        @endforelse
    </div>

    <div class="flex justify-end">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
