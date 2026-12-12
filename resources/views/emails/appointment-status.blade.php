<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $confirmed ? 'Rendez-vous confirmé' : 'Rendez-vous annulé' }}</title>
</head>
<body style="margin:0;font-family:system-ui,sans-serif;background:#0c0c0f;color:#e4e4e7;line-height:1.55;padding:24px;">
    <div style="max-width:36rem;margin:0 auto;background:#18181b;border-radius:12px;padding:28px;border:1px solid #27272a;">
        <p style="margin:0 0 6px;color:#a1a1aa;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.12em;">BrightShell · Rendez-vous</p>
        <h1 style="margin:0 0 16px;font-size:1.2rem;color:#fafafa;">
            {{ $confirmed ? 'Votre rendez-vous est confirmé' : 'Votre rendez-vous est annulé' }}
        </h1>

        <p style="margin:0 0 16px;">Bonjour {{ $booking->first_name }},</p>

        @if (! empty($halfDays))
            <p style="margin:0 0 18px;padding:12px 14px;background:#0c0c0f;border-radius:8px;border:1px solid #27272a;font-weight:600;color:{{ $confirmed ? '#86efac' : '#fca5a5' }};">
                {{ implode(' · ', $halfDays) }}
            </p>
        @elseif ($slot)
            <p style="margin:0 0 18px;padding:12px 14px;background:#0c0c0f;border-radius:8px;border:1px solid #27272a;font-weight:600;color:{{ $confirmed ? '#86efac' : '#fca5a5' }};{{ $confirmed ? '' : 'text-decoration:line-through;' }}">
                {{ $slot->formattedRange() }}
            </p>
        @endif

        @if ($confirmed)
            <p style="margin:0 0 16px;">C’est noté. Je place l’heure et je vous reviens.</p>
        @else
            <p style="margin:0 0 16px;">Je ne pourrai pas donner suite à cette demande. Vous pouvez répondre à cet e-mail si besoin.</p>
        @endif

        @if ($note)
            <pre style="white-space:pre-wrap;word-wrap:break-word;background:#0c0c0f;border-radius:8px;padding:14px 16px;border:1px solid #27272a;color:#e4e4e7;font-family:inherit;font-size:0.92rem;margin:0 0 16px;">{{ $note }}</pre>
        @endif

        <p style="margin:0;">Lucas Espinar<br><span style="color:#a1a1aa;">BrightShell</span></p>
    </div>
</body>
</html>
