<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AppointmentStatusChanged;
use App\Models\AppointmentBooking;
use App\Models\AppointmentSlot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AppointmentBookingsController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', AppointmentBooking::STATUS_PENDING);
        $when = (string) $request->query('when', 'upcoming');

        $query = AppointmentBooking::query()->with('slot');
        $today = now()->toDateString();
        $startOfToday = now()->startOfDay();

        if (array_key_exists($status, AppointmentBooking::statusChoices())) {
            $query->where('status', $status);
        }

        $firstDay = $this->firstHalfDaySql();

        if ($when === 'past') {
            $query->where(function ($q) use ($today, $startOfToday, $firstDay): void {
                $q->whereRaw($firstDay.' < ?', [$today])
                    ->orWhere(function ($q) use ($startOfToday): void {
                        $q->whereNull('half_days')
                            ->whereHas('slot', fn ($slot) => $slot->where('starts_at', '<', $startOfToday));
                    });
            })->orderByRaw($firstDay.' desc')->orderByDesc('created_at');
        } else {
            $when = 'upcoming';
            $query->where(function ($q) use ($today, $startOfToday, $firstDay): void {
                $q->whereRaw($firstDay.' >= ?', [$today])
                    ->orWhere(function ($q) use ($startOfToday): void {
                        $q->whereNull('half_days')->where(function ($q) use ($startOfToday): void {
                            $q->whereDoesntHave('slot')
                                ->orWhereHas('slot', fn ($slot) => $slot->where('starts_at', '>=', $startOfToday));
                        });
                    });
            })->orderByRaw($firstDay)->orderBy('created_at');
        }

        return view('admin.appointment-bookings.index', [
            'bookings' => $query->paginate(20)->withQueryString(),
            'currentStatus' => $status,
            'currentWhen' => $when,
            'pendingCount' => AppointmentBooking::query()->where('status', AppointmentBooking::STATUS_PENDING)->count(),
        ]);
    }

    public function update(Request $request, AppointmentBooking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.AppointmentBooking::STATUS_CONFIRMED.','.AppointmentBooking::STATUS_CANCELLED],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($booking->status === $validated['status']) {
            return back()->with('success', 'Aucun changement.');
        }

        // Un créneau libéré par une annulation a pu être repris entre-temps.
        if (
            $booking->status === AppointmentBooking::STATUS_CANCELLED
            && $booking->slot
            && $booking->slot->status !== AppointmentSlot::STATUS_OPEN
        ) {
            return back()->with('error', 'Ce créneau n’est plus libre : impossible de rétablir ce rendez-vous.');
        }

        DB::transaction(function () use ($booking, $validated): void {
            $booking->update(['status' => $validated['status']]);

            if (! $booking->slot) {
                return;
            }

            $booking->slot->update([
                'status' => $validated['status'] === AppointmentBooking::STATUS_CANCELLED
                    ? AppointmentSlot::STATUS_OPEN
                    : AppointmentSlot::STATUS_BOOKED,
            ]);
        });

        $notified = false;
        try {
            Mail::to($booking->email, $booking->fullName())
                ->send(new AppointmentStatusChanged($booking->load('slot'), $validated['note'] ?? null));
            $notified = true;
        } catch (\Throwable $e) {
            Log::warning('appointment.status_mail_failed', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage(),
            ]);
        }

        $label = $validated['status'] === AppointmentBooking::STATUS_CONFIRMED ? 'confirmé' : 'annulé';

        return back()->with(
            $notified ? 'success' : 'error',
            $notified
                ? "Rendez-vous {$label}. {$booking->fullName()} a été prévenu(e) par e-mail."
                : "Rendez-vous {$label}, mais l’e-mail au visiteur n’a pas pu partir. Prévenez-le directement."
        );
    }

    private function firstHalfDaySql(): string
    {
        $path = 'JSON_UNQUOTE(JSON_EXTRACT(half_days, \'$[0].date\'))';

        if (DB::getDriverName() === 'sqlite') {
            $path = 'json_extract(half_days, \'$[0].date\')';
        }

        return $path;
    }
}
