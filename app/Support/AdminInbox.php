<?php

namespace App\Support;

use App\Models\AppointmentBooking;
use App\Models\ContactMessage;

/**
 * Compteurs « à traiter » affichés dans l’admin (menu, tableau de bord).
 */
final class AdminInbox
{
    public static function count(string $key): int
    {
        return match ($key) {
            'contacts' => once(fn () => ContactMessage::query()->unread()->count()),
            'bookings' => once(fn () => AppointmentBooking::query()->where('status', AppointmentBooking::STATUS_PENDING)->count()),
            default => 0,
        };
    }

    public static function total(): int
    {
        return self::count('contacts') + self::count('bookings');
    }
}
