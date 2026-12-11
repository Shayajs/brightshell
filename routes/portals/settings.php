<?php

use App\Http\Controllers\Settings\AccountClosureController;
use App\Http\Controllers\Settings\ApiTokensController;
use App\Http\Controllers\Settings\ConnectedAppsController;
use App\Http\Controllers\Settings\NotificationPreferencesController;
use App\Http\Controllers\Settings\ProfileController as SettingsProfileController;
use App\Http\Controllers\Settings\SecurityController as SettingsSecurityController;
use App\Http\Controllers\Settings\SupportTicketController as SettingsSupportTicketController;
use App\Http\Controllers\Settings\VisioInvitationsController;
use Illuminate\Support\Facades\Route;

Route::get('/profil', [SettingsProfileController::class, 'edit'])->name('portals.settings.profile.edit');
Route::put('/profil', [SettingsProfileController::class, 'update'])->name('portals.settings.profile.update');

Route::get('/notifications', [NotificationPreferencesController::class, 'edit'])->name('portals.settings.notifications.edit');
Route::put('/notifications', [NotificationPreferencesController::class, 'update'])->name('portals.settings.notifications.update');
Route::post('/notifications/lues', [NotificationPreferencesController::class, 'markAllRead'])->name('portals.settings.notifications.read-all');
Route::get('/visio-invitations', [VisioInvitationsController::class, 'index'])->name('portals.settings.visio-invitations.index');
Route::get('/notifications/bridge', [NotificationPreferencesController::class, 'bridge'])
    ->middleware(\App\Http\Middleware\AllowBrightshellPortalFraming::class)
    ->name('portals.settings.notifications.bridge');

Route::get('/securite', [SettingsSecurityController::class, 'edit'])->name('portals.settings.security.edit');
Route::put('/securite/mot-de-passe', [SettingsSecurityController::class, 'updatePassword'])->name('portals.settings.security.password');
Route::delete('/securite/autres-sessions', [SettingsSecurityController::class, 'destroyOtherSessions'])->name('portals.settings.security.sessions.destroy-others');

Route::get('/applications-connectees', [ConnectedAppsController::class, 'index'])->name('portals.settings.connected-apps.index');
Route::delete('/applications-connectees/{clientId}', [ConnectedAppsController::class, 'destroy'])->name('portals.settings.connected-apps.destroy');

Route::get('/demande', [SettingsSupportTicketController::class, 'create'])->name('portals.settings.support-ticket.create');
Route::post('/demande', [SettingsSupportTicketController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('portals.settings.support-ticket.store');

Route::get('/compte/archiver', [AccountClosureController::class, 'edit'])->name('portals.settings.account.archive');
Route::delete('/compte', [AccountClosureController::class, 'destroy'])->name('portals.settings.account.destroy');

Route::middleware('role.developer')->group(function (): void {
    Route::get('/api', [ApiTokensController::class, 'index'])->name('portals.settings.api.index');
    Route::post('/api/jetons', [ApiTokensController::class, 'store'])->name('portals.settings.api.tokens.store');
    Route::delete('/api/jetons/{token}', [ApiTokensController::class, 'destroy'])->name('portals.settings.api.tokens.destroy');
});
