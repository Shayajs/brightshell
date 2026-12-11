<?php

use App\Http\Controllers\Account\HomeController as AccountHomeController;
use App\Http\Controllers\Auth\AcceptProjectInvitationController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SupportTicketFromVerificationController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::get('/', AccountHomeController::class)->name('account.home');

Route::get('/project-invitation/{token}', AcceptProjectInvitationController::class)
    ->name('project-invitation.accept');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1');
    if (config('brightshell.registration_open', false)) {
        Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
        Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1');
    }
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
Route::get('/logout/confirm', static function () {
    return view('auth.logout-confirm');
})->name('logout.confirm');

Route::middleware('auth')->group(function (): void {
    Route::get('/email/verify', [EmailVerificationPromptController::class, 'show'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    Route::post('/email/verify/support-ticket', [SupportTicketFromVerificationController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('verification.support-ticket');
});
