<?php

use App\Http\Controllers\Api\V1\Visio\VisioRuntimeApiController;
use App\Http\Controllers\Visio\JoinController as VisioJoinController;
use Illuminate\Support\Facades\Route;

Route::get('/join/{token}', [VisioJoinController::class, 'show'])->name('visio.join.show');
Route::post('/join/{token}', [VisioJoinController::class, 'join'])
    ->middleware('throttle:20,1')
    ->name('visio.join.submit');
Route::get('/r/{room}', [VisioJoinController::class, 'room'])->name('visio.room.show');

Route::get('/r/{room}/runtime/context', [VisioRuntimeApiController::class, 'context'])
    ->middleware('throttle:120,1')
    ->name('visio.runtime.context');
Route::post('/r/{room}/runtime/token', [VisioRuntimeApiController::class, 'token'])
    ->middleware('throttle:120,1')
    ->name('visio.runtime.token');
Route::post('/r/{room}/runtime/heartbeat', [VisioRuntimeApiController::class, 'heartbeat'])
    ->middleware('throttle:240,1')
    ->name('visio.runtime.heartbeat');
Route::put('/r/{room}/runtime/context', [VisioRuntimeApiController::class, 'updateContext'])
    ->middleware(['auth', 'verified'])
    ->name('visio.runtime.context.update');
