<?php

use App\Http\Controllers\Docs\PageController as DocsPageController;
use Illuminate\Support\Facades\Route;

Route::get('/{path}', [DocsPageController::class, 'show'])
    ->where('path', '.+')
    ->name('portals.docs.show');
