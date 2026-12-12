[RDV] Nouvelle demande de rendez-vous

@if (! empty($halfDays))
Demi-journées : {{ implode(' · ', $halfDays) }}

@elseif ($slot)
Créneau : {{ $slot->formattedRange() }}

@endif
De     : {{ $booking->fullName() }} <{{ $booking->email }}>
@if ($booking->phone)
Téléphone : {{ $booking->phone }}
@endif

@if ($booking->message)
------------------------------------------------------------
{{ $booking->message }}
------------------------------------------------------------

@endif
Admin : {{ route('admin.appointment-bookings.index') }}

Reçu le {{ $booking->created_at->format('d/m/Y à H:i') }}@if ($booking->ip) — IP {{ $booking->ip }}@endif
