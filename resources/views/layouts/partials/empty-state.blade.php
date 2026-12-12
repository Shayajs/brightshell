{{--
  Empty state partagé (portails / admin).
  Props: $title, $text (optionnel), $actionUrl / $actionLabel (optionnels)
--}}
<div class="bs-empty" role="status">
    <p class="bs-empty__title">{{ $title }}</p>
    @if (!empty($text))
        <p class="bs-empty__text">{{ $text }}</p>
    @endif
    @if (!empty($actionUrl) && !empty($actionLabel))
        <div class="bs-actions bs-empty__actions">
            <a href="{{ $actionUrl }}" class="bs-btn bs-btn--portal">{{ $actionLabel }}</a>
        </div>
    @endif
</div>
