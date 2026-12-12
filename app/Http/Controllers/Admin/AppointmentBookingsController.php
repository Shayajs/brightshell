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

        $query = AppointmentBooking::query()
            ->with('slot')
            ->join('appointment_slots', 'appointment_slots.id', '=', 'appointment_bookings.appointment_slot_id')
            ->select('appointment_bookings.*');

        if (array_key_exists($status, AppointmentBooking::statusChoices())) {
            $query->where('appointment_bookings.status', $status);
        }

        if ($when === 'past') {
            $query->where('appointment_slots.starts_at', '<', now())->orderByDesc('appointment_slots.starts_at');
        } else {
            $when = 'upcoming';
            $query->where('appointment_slots.starts_at', '>=', now()->startOfDay())->orderBy('appointment_slots.starts_at');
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

            if ($validated['status'] === AppointmentBooking::STATUS_CANCELLED) {
                $booking->slot?->update(['status' => AppointmentSlot::STATUS_OPEN]);
            } else {
                $booking->slot?->update(['status' => AppointmentSlot::STATUS_BOOKED]);
            }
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
}
