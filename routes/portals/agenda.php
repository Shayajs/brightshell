<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AppointmentController;
use App\Http\Middleware\EnsureUserCanAccessAdminPortal;
use Illuminate\Support\Facades\Route;

// Réservation publique. La gestion des créneaux est sur le portail admin, préfixe /agenda.
Route::get('/', [AgendaController::class, 'index'])->name('agenda.index');

Route::post('/reserver', [AppointmentController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('agenda.book');

Route::middleware(['auth', 'verified', EnsureUserCanAccessAdminPortal::class])->group(function (): void {
    Route::get('/visite', [AgendaController::class, 'preview'])->name('agenda.preview');
});
