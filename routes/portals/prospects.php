<?php

use App\Http\Controllers\Prospects\DashboardController as ProspectsDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/liste', [ProspectsDashboardController::class, 'list'])->name('prospects.index');
Route::get('/import', [ProspectsDashboardController::class, 'import'])->name('prospects.import');
Route::get('/configuration', [ProspectsDashboardController::class, 'config'])->name('prospects.config');
