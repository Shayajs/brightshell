<?php

namespace App\Support;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Notifications envoyées à Lucas (adresse pro + copies perso).
 * Un envoi par destinataire : l’échec d’une boîte ne bloque pas les autres.
 */
final class AdminNotifier
{
    /** @return list<string> */
    public static function recipients(): array
    {
        $primary = (string) (config('brightshell.contact_recipient') ?: config('mail.from.address'));

        return collect([$primary, ...(array) config('brightshell.notify_copy', [])])
            ->map(fn ($address) => strtolower(trim((string) $address)))
            ->filter(fn (string $address) => filter_var($address, FILTER_VALIDATE_EMAIL) !== false)
            ->unique()
            ->values()
            ->all();
    }

    /** @param array<string, mixed> $context */
    public static function send(Mailable $mailable, string $logKey, array $context = []): void
    {
        foreach (self::recipients() as $recipient) {
            try {
                Mail::to($recipient)->send(clone $mailable);
            } catch (\Throwable $e) {
                Log::warning($logKey, [...$context, 'recipient' => $recipient, 'error' => $e->getMessage()]);
            }
        }
    }
}
