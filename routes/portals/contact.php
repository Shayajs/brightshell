<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ContactController::class, 'create'])->name('contact');
Route::post('/', [ContactController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('contact.store');
Route::post('/markdown-preview', [ContactController::class, 'markdownPreview'])
    ->middleware('throttle:60,1')
    ->name('contact.markdown.preview');
