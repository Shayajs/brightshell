@use('App\Support\BrightshellDomain')

@extends('layouts.agenda')

@section('title', 'Prendre rendez-vous')

@section('body_class', 'agenda-visit')

@section('content')
@php
    $selected = array_map('strval', (array) old('half_days', []));
    $weeks = collect($halfDays)->groupBy('weekKey')->map(function ($options) {
        $first = \Illuminate\Support\Carbon::parse($options->first()['date'])->locale('fr');
        $last = \Illuminate\Support\Carbon::parse($options->last()['date'])->locale('fr');
        if ($first->isSameDay($last)) {
            $label = $first->isoFormat('D MMMM');
        } elseif ($first->month === $last->month) {
            $label = $first->isoFormat('D').' – '.$last->isoFormat('D MMMM');
        } else {
            $label = $first->isoFormat('D MMM').' – '.$last->isoFormat('D MMM');
        }

        return [
            'label' => $label,
            'days' => $options->groupBy('date'),
        ];
    })->values();
    $picked = count($selected);
@endphp
<div class="agenda-visit__glow" aria-hidden="true"></div>
<div class="agenda-visit__page">
    <header class="agenda-visit__header">
        <a href="{{ BrightshellDomain::publicSiteUrl() }}" class="agenda-visit__back">← BrightShell</a>
        <p class="agenda-visit__kicker">Rendez-vous</p>
        <div class="agenda-visit__heading">
            <h1 class="agenda-visit__title">Prendre rendez-vous</h1>
            @if ($previewMode)
                <a href="{{ route('agenda.manage') }}" class="agenda-visit__preview-back">← Retour à la gestion</a>
            @endif
        </div>
        <p class="agenda-visit__lead">Dites ce dont vous avez besoin, et les demi-journées qui vous arrangent. L’heure exacte vient ensuite.</p>
    </header>

    @if ($previewMode)
        <p class="agenda-visit__banner">Aperçu visiteur — l’envoi est désactivé.</p>
    @endif

    @include('layouts.partials.flash')

    <form method="post" action="{{ route('agenda.book') }}" class="agenda-visit__form" data-agenda-form>
        @csrf
        <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

        <section class="agenda-visit__card" aria-labelledby="agenda-when">
            <p class="agenda-visit__step" id="agenda-when">01 · Quand</p>
            @if ($weeks->isEmpty())
                <p class="agenda-visit__empty">Aucune demi-journée n’est ouverte pour le moment. Vous pouvez écrire via <a href="{{ route('contact') }}">la page contact</a>.</p>
            @else
                <div class="agenda-weekbar">
                    <button type="button" class="agenda-weekbar__nav" data-agenda-prev aria-label="Semaine précédente">←</button>
                    <p class="agenda-weekbar__label" data-agenda-week-label>{{ $weeks[0]['label'] }}</p>
                    <button type="button" class="agenda-weekbar__nav" data-agenda-next aria-label="Semaine suivante">→</button>
                </div>
                <p class="agenda-visit__hint">Matin, ou entre midi et l’après-midi. Plusieurs choix possibles.</p>
                @foreach ($weeks as $index => $week)
                    <div class="agenda-week" data-agenda-week data-label="{{ $week['label'] }}" @if($index !== 0) hidden @endif>
                        @foreach ($week['days'] as $options)
                            <div class="agenda-day">
                                <div class="agenda-day__when">
                                    <span class="agenda-day__num">{{ $options->first()['dayNumber'] }}</span>
                                    <span class="agenda-day__name">{{ $options->first()['weekday'] }}</span>
                                </div>
                                <div class="agenda-day__slots">
                                    @foreach ($options as $option)
                                        <label class="agenda-chip">
                                            <input
                                                type="checkbox"
                                                name="half_days[]"
                                                value="{{ $option['key'] }}"
                                                class="agenda-chip__input"
                                                @checked(in_array($option['key'], $selected, true))
                                            >
                                            <span>{{ $option['period'] === 'morning' ? 'Matin' : 'Midi – après-midi' }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
                <p class="agenda-count" data-agenda-count>
                    @if ($picked === 0)
                        Aucune demi-journée choisie
                    @elseif ($picked === 1)
                        1 demi-journée choisie
                    @else
                        {{ $picked }} demi-journées choisies
                    @endif
                </p>
            @endif
        </section>

        <section class="agenda-visit__card" aria-labelledby="agenda-who">
            <p class="agenda-visit__step" id="agenda-who">02 · Vous</p>
            <div class="agenda-visit__grid">
                @include('layouts.partials.form-field', ['name' => 'first_name', 'label' => 'Prénom', 'required' => true])
                @include('layouts.partials.form-field', ['name' => 'last_name', 'label' => 'Nom', 'required' => true])
            </div>
            @include('layouts.partials.form-field', ['name' => 'email', 'label' => 'E-mail', 'type' => 'email', 'required' => true])
            @include('layouts.partials.form-field', ['name' => 'phone', 'label' => 'Téléphone', 'type' => 'tel'])
        </section>

        <section class="agenda-visit__card" aria-labelledby="agenda-need">
            <p class="agenda-visit__step" id="agenda-need">03 · Le sujet</p>
            @include('layouts.partials.form-field', ['name' => 'message', 'label' => 'Votre besoin', 'type' => 'textarea', 'rows' => 4, 'required' => true])
            <button type="submit" @if($previewMode || $weeks->isEmpty()) disabled @endif class="agenda-visit__submit">
                @if ($previewMode) Envoi désactivé @else Envoyer la demande @endif
            </button>
        </section>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const weeks = Array.from(document.querySelectorAll('[data-agenda-week]'));
    const label = document.querySelector('[data-agenda-week-label]');
    const prev = document.querySelector('[data-agenda-prev]');
    const next = document.querySelector('[data-agenda-next]');
    const count = document.querySelector('[data-agenda-count]');
    if (!weeks.length) return;

    let index = weeks.findIndex((week) => week.querySelector('input:checked'));
    if (index < 0) index = 0;

    const show = (nextIndex) => {
        index = Math.max(0, Math.min(weeks.length - 1, nextIndex));
        weeks.forEach((week, i) => { week.hidden = i !== index; });
        if (label) label.textContent = weeks[index].dataset.label || '';
        if (prev) prev.disabled = index === 0;
        if (next) next.disabled = index === weeks.length - 1;
    };

    const recount = () => {
        if (!count) return;
        const n = document.querySelectorAll('.agenda-chip__input:checked').length;
        count.textContent = n === 0
            ? 'Aucune demi-journée choisie'
            : (n === 1 ? '1 demi-journée choisie' : n + ' demi-journées choisies');
    };

    prev?.addEventListener('click', () => show(index - 1));
    next?.addEventListener('click', () => show(index + 1));
    document.querySelectorAll('.agenda-chip__input').forEach((input) => {
        input.addEventListener('change', recount);
    });
    show(index);
    recount();
})();
</script>
@endpush
