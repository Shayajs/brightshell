<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppointmentBooking extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_CANCELLED = 'cancelled';

    public const PERIOD_MORNING = 'morning';

    public const PERIOD_MIDDAY = 'midday';

    protected $fillable = [
        'appointment_slot_id',
        'half_days',
        'status',
        'first_name',
        'last_name',
        'email',
        'phone',
        'message',
        'ip',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'half_days' => 'array',
        ];
    }

    /** @return array<string, string> */
    public static function periodLabels(): array
    {
        return [
            self::PERIOD_MORNING => 'Matin',
            self::PERIOD_MIDDAY => 'Entre midi et après-midi',
        ];
    }

    /**
     * @param  list<string>  $keys  Valeurs « Y-m-d|morning »
     * @return list<array{date: string, period: string}>
     */
    public static function normalizeHalfDays(array $keys): array
    {
        $order = [self::PERIOD_MORNING => 0, self::PERIOD_MIDDAY => 1];
        $rows = [];

        foreach ($keys as $key) {
            [$date, $period] = explode('|', (string) $key, 2);
            $rows[] = ['date' => $date, 'period' => $period];
        }

        usort($rows, function (array $a, array $b) use ($order): int {
            return [$a['date'], $order[$a['period']] ?? 9] <=> [$b['date'], $order[$b['period']] ?? 9];
        });

        return $rows;
    }

    /** @return list<string> */
    public function halfDayLines(): array
    {
        $labels = self::periodLabels();

        return collect($this->half_days ?? [])
            ->filter(fn ($row) => is_array($row) && isset($row['date'], $row['period']))
            ->map(function (array $row) use ($labels): string {
                $day = mb_ucfirst(Carbon::parse($row['date'])->locale('fr')->isoFormat('dddd D MMMM'));

                return $day.' · '.($labels[$row['period']] ?? $row['period']);
            })
            ->all();
    }

    public function halfDaySummary(): string
    {
        $lines = $this->halfDayLines();

        if ($lines === []) {
            return '';
        }

        if (count($lines) === 1) {
            return $lines[0];
        }

        return $lines[0].' +'.(count($lines) - 1);
    }

    /** @return BelongsTo<AppointmentSlot, $this> */
    public function slot(): BelongsTo
    {
        return $this->belongsTo(AppointmentSlot::class, 'appointment_slot_id');
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    /** @return array<string, string> */
    public static function statusChoices(): array
    {
        return [
            self::STATUS_PENDING => 'En attente',
            self::STATUS_CONFIRMED => 'Confirmé',
            self::STATUS_CANCELLED => 'Annulé',
        ];
    }

    public function statusLabel(): string
    {
        return self::statusChoices()[$this->status] ?? $this->status;
    }
}
