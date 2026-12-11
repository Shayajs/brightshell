<?php

use App\Http\Controllers\Collabs\TeamMembersController as CollabsTeamMembersController;
use App\Http\Controllers\Collabs\TeamMessagesController as CollabsTeamMessagesController;
use App\Http\Controllers\Collabs\TeamPermissionsController as CollabsTeamPermissionsController;
use App\Http\Controllers\Collabs\TeamsController as CollabsTeamsController;
use Illuminate\Support\Facades\Route;

Route::get('/equipes', [CollabsTeamsController::class, 'index'])->name('portals.collabs.teams.index');
Route::get('/equipes/{collab_team}', [CollabsTeamsController::class, 'show'])->name('portals.collabs.teams.show');
Route::post('/equipes/{collab_team}/membres', [CollabsTeamMembersController::class, 'store'])->name('portals.collabs.teams.members.store');
Route::delete('/equipes/{collab_team}/membres/{user}', [CollabsTeamMembersController::class, 'destroy'])
    ->name('portals.collabs.teams.members.destroy');
Route::patch('/equipes/{collab_team}/membres/{user}/gerant', [CollabsTeamMembersController::class, 'updateManager'])
    ->name('portals.collabs.teams.members.manager');
Route::get('/equipes/{collab_team}/permissions', [CollabsTeamPermissionsController::class, 'edit'])->name('portals.collabs.teams.permissions.edit');
Route::put('/equipes/{collab_team}/permissions', [CollabsTeamPermissionsController::class, 'update'])->name('portals.collabs.teams.permissions.update');
Route::get('/equipes/{collab_team}/messages', [CollabsTeamMessagesController::class, 'index'])->name('portals.collabs.teams.messages');
Route::get('/equipes/{collab_team}/messages/api', [CollabsTeamMessagesController::class, 'poll'])->name('portals.collabs.teams.messages.poll');
Route::post('/equipes/{collab_team}/messages/api', [CollabsTeamMessagesController::class, 'store'])->name('portals.collabs.teams.messages.store');
