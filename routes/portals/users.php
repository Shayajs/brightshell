<?php

use App\Http\Controllers\Users\CompaniesController as UsersCompaniesController;
use Illuminate\Support\Facades\Route;

Route::get('/societes', [UsersCompaniesController::class, 'index'])->name('portals.users.companies.index');
Route::get('/societes/{company}', [UsersCompaniesController::class, 'show'])->name('portals.users.companies.show');
Route::put('/societes/{company}', [UsersCompaniesController::class, 'update'])->name('portals.users.companies.update');
