@php
    $adminZoneKey = \App\Support\AdminZones::current();
    $adminZones = \App\Support\AdminZones::all();
@endphp

@if ($adminZoneKey === null)
    @include('layouts.partials.nav-section', ['label' => 'Espaces'])
    @foreach ($adminZones as $zone)
        @include('layouts.partials.nav-item', [
            'href' => route($zone['home']),
            'active' => false,
            'label' => $zone['label'],
            'icon' => $zone['icon'],
        ])
    @endforeach
@else
    @include('layouts.partials.nav-section', ['label' => $adminZones[$adminZoneKey]['label']])
    @foreach (\App\Support\AdminZones::resolvedLinks($adminZoneKey) as $link)
        @include('layouts.partials.nav-item', $link)
    @endforeach
@endif
