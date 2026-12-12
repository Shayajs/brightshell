{{ $confirmed ? 'Votre rendez-vous est confirmé' : 'Votre rendez-vous est annulé' }}

Bonjour {{ $booking->first_name }},

@if (! empty($halfDays))
Demi-journées : {{ implode(' · ', $halfDays) }}

@elseif ($slot)
Créneau : {{ $slot->formattedRange() }}

@endif
@if ($confirmed)
C’est noté. Je place l’heure et je vous reviens.
@else
Je ne pourrai pas donner suite à cette demande. Vous pouvez répondre à cet e-mail si besoin.
@endif
@if ($note)

{{ $note }}
@endif

Lucas Espinar
BrightShell
