[{{ $typeLabel }}] Nouveau message de contact

De     : {{ $contact->fullName() }} <{{ $contact->email }}>
@if ($contact->phone)
Téléphone : {{ $contact->phone }}
@endif
@if ($contact->company)
Société : {{ $contact->company }}
@endif
@if ($contact->subject)
Sujet  : {{ $contact->subject }}
@endif
@if ($contact->reference)
Référence : {{ $contact->reference }}
@endif
@if ($contact->project_title)
Titre  : {{ $contact->project_title }}
@endif
@if ($contact->project_kind)
Type   : {{ \App\Models\ContactMessage::projectKindChoices()[$contact->project_kind] ?? $contact->project_kind }}
@endif
@if ($contact->budget_range)
Budget : {{ \App\Models\ContactMessage::budgetChoices()[$contact->budget_range] ?? $contact->budget_range }}
@endif
@if ($contact->deadline)
Délai  : {{ \App\Models\ContactMessage::deadlineChoices()[$contact->deadline] ?? $contact->deadline }}
@endif

------------------------------------------------------------
{{ $contact->body }}
------------------------------------------------------------

@if ($contact->attachments->isNotEmpty())
Pièces jointes ({{ $contact->attachments->count() }}) :
@foreach ($contact->attachments as $attachment)
- {{ $attachment->original_name }} ({{ $attachment->humanSize() }})
@endforeach
À récupérer depuis l’admin BrightShell.

@endif
Admin : {{ route('admin.contact-messages.show', $contact) }}

Reçu le {{ $contact->created_at->format('d/m/Y à H:i') }}@if ($contact->ip) — IP {{ $contact->ip }}@endif
