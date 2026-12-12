{{ $confirmed ? 'Votre rendez-vous est confirmé' : 'Votre rendez-vous est annulé' }}

Bonjour {{ $booking->first_name }},

@if ($slot)
Créneau : {{ $slot->formattedRange() }}

@endif
@if ($confirmed)
C’est noté de mon côté, à très bientôt.
@else
Je ne pourrai pas assurer ce créneau. Vous pouvez en choisir un autre : {{ route('agenda.index') }}
ou simplement répondre à cet e-mail.
@endif
@if ($note)

{{ $note }}
@endif

Lucas Espinar
BrightShell
