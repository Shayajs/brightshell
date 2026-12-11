<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuesakoController;
use App\Http\Controllers\RealisationsController;
use App\Http\Controllers\ServicesController;
use Illuminate\Support\Facades\Route;

return function (string $nameSuffix = ''): void {
    $name = static function (string $base) use ($nameSuffix): string {
        return $nameSuffix === '' ? $base : $base.$nameSuffix;
    };

    Route::get('/', [HomeController::class, 'index'])->name($name('home'));
    Route::get('/quesako', [QuesakoController::class, 'index'])->name($name('quesako.index'));
    Route::get('/quesako/{tabSlug}', [QuesakoController::class, 'show'])->name($name('quesako.tab'));
    Route::get('/services', [ServicesController::class, 'index'])->name($name('services'));
    Route::get('/realisations', [RealisationsController::class, 'index'])->name($name('realisations'));

    Route::get('/cv', fn () => redirect()->route('cv', request()->query(), 301))->name($name('cv.legacy'));
    Route::get('/contact', fn () => redirect()->route('contact', request()->query(), 301))->name($name('contact.legacy'));

    Route::get('/rendez-vous', fn () => redirect()->route('agenda.index'))->name($name('appointments'));

    if ($nameSuffix === '') {
        Route::permanentRedirect('/index.html', '/');
        Route::permanentRedirect('/services.html', '/services');
        Route::permanentRedirect('/realisations.html', '/realisations');
        Route::get('/cv.html', fn () => redirect()->route('cv', [], 301));
    }
};
