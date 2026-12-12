<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentBookingRequest;
use App\Mail\AppointmentRequested;
use App\Models\AppointmentBooking;
use App\Support\AdminNotifier;
use Illuminate\Http\RedirectResponse;

class AppointmentController extends Controller
{
    public function store(StoreAppointmentBookingRequest $request): RedirectResponse
    {
        if ($request->isHoneypotTriggered()) {
            return redirect()
                ->route('agenda.index')
                ->with('success', 'Demande de rendez-vous envoyée. Je reviens vers vous très vite !');
        }

        $data = $request->validated();

        $booking = AppointmentBooking::create([
            'status' => AppointmentBooking::STATUS_PENDING,
            'half_days' => AppointmentBooking::normalizeHalfDays($data['half_days']),
            'first_name' => trim($data['first_name']),
            'last_name' => trim($data['last_name']),
            'email' => strtolower(trim($data['email'])),
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'],
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
        ]);

        AdminNotifier::send(
            new AppointmentRequested($booking),
            'appointment.mail_failed',
            ['booking_id' => $booking->id],
        );

        return redirect()
            ->route('agenda.index')
            ->with('success', 'Demande envoyée. Je vous propose un horaire très vite.');
    }
}
