<a
    href="{{ $href }}"
    @if (! empty($external ?? false)) target="_blank" rel="noopener noreferrer" @endif
    @class([
        'flex min-h-11 min-w-0 w-full items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500',
        'bg-indigo-500/10 text-white ring-1 ring-inset ring-indigo-500/20' => $active,
        'text-zinc-400 hover:bg-zinc-800/60 hover:text-zinc-100' => !$active,
    ])
    @if($active) aria-current="page" @endif
>
    <svg class="h-4 w-4 shrink-0 opacity-80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">{!! $icon !!}</svg>
    <span class="truncate">{{ $label }}</span>
    @if (is_int($badge ?? null) && $badge > 0)
        <span class="ml-auto inline-flex min-w-5 shrink-0 items-center justify-center rounded-full bg-amber-500 px-1.5 text-[10px] font-bold leading-5 text-zinc-950" aria-label="{{ $badge }} à traiter">{{ $badge > 99 ? '99+' : $badge }}</span>
    @endif
</a>
