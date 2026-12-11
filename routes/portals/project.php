<?php

use App\Http\Controllers\Project\AppointmentsController as ProjectAppointmentsController;
use App\Http\Controllers\Project\ContractsController as ProjectContractsController;
use App\Http\Controllers\Project\CreateProjectController as ProjectPortalCreateController;
use App\Http\Controllers\Project\DocumentsController as ProjectDocumentsController;
use App\Http\Controllers\Project\KanbanController as ProjectKanbanController;
use App\Http\Controllers\Project\NotesController as ProjectNotesController;
use App\Http\Controllers\Project\PriceItemsController as ProjectPriceItemsController;
use App\Http\Controllers\Project\RequestsController as ProjectRequestsController;
use App\Http\Controllers\Project\SettingsController as ProjectPortalSettingsController;
use App\Http\Controllers\Project\ShowController as ProjectPortalShowController;
use App\Http\Controllers\Project\SpecSectionsController as ProjectSpecSectionsController;
use App\Http\Controllers\Project\VisioController as ProjectVisioController;
use Illuminate\Support\Facades\Route;

Route::get('/parametres', ProjectPortalSettingsController::class)->name('portals.project.settings');

Route::get('/projets/nouveau', [ProjectPortalCreateController::class, 'create'])
    ->middleware('can:create,App\Models\Project')
    ->name('portals.project.create');
Route::post('/projets', [ProjectPortalCreateController::class, 'store'])
    ->middleware('can:create,App\Models\Project')
    ->name('portals.project.store');

Route::prefix('projets/{project}')
    ->middleware(['can:view,project'])
    ->group(function (): void {
        Route::get('/', ProjectPortalShowController::class)->name('portals.project.show');

        Route::get('/rendez-vous', [ProjectAppointmentsController::class, 'index'])->name('portals.project.appointments.index');
        Route::post('/rendez-vous', [ProjectAppointmentsController::class, 'store'])->middleware('can:update,project')->name('portals.project.appointments.store');
        Route::put('/rendez-vous/{appointment}', [ProjectAppointmentsController::class, 'update'])->middleware('can:update,project')->name('portals.project.appointments.update');
        Route::delete('/rendez-vous/{appointment}', [ProjectAppointmentsController::class, 'destroy'])->middleware('can:update,project')->name('portals.project.appointments.destroy');

        Route::get('/notes', [ProjectNotesController::class, 'index'])->name('portals.project.notes.index');
        Route::post('/notes', [ProjectNotesController::class, 'store'])->name('portals.project.notes.store');
        Route::delete('/notes/{note}', [ProjectNotesController::class, 'destroy'])->name('portals.project.notes.destroy');

        Route::get('/kanban', [ProjectKanbanController::class, 'index'])->name('portals.project.kanban.index');
        Route::post('/kanban/colonnes', [ProjectKanbanController::class, 'storeColumn'])->middleware('can:update,project')->name('portals.project.kanban.columns.store');
        Route::delete('/kanban/colonnes/{column}', [ProjectKanbanController::class, 'destroyColumn'])->middleware('can:update,project')->name('portals.project.kanban.columns.destroy');
        Route::post('/kanban/colonnes/{column}/cartes', [ProjectKanbanController::class, 'storeCard'])->middleware('can:update,project')->name('portals.project.kanban.cards.store');
        Route::post('/kanban/cartes/{card}/deplacer', [ProjectKanbanController::class, 'moveCard'])->middleware('can:update,project')->name('portals.project.kanban.cards.move');
        Route::delete('/kanban/cartes/{card}', [ProjectKanbanController::class, 'destroyCard'])->middleware('can:update,project')->name('portals.project.kanban.cards.destroy');

        Route::get('/documents', [ProjectDocumentsController::class, 'index'])->name('portals.project.documents.index');
        Route::post('/documents', [ProjectDocumentsController::class, 'store'])->middleware('can:update,project')->name('portals.project.documents.store');
        Route::delete('/documents/{document}', [ProjectDocumentsController::class, 'destroy'])->middleware('can:update,project')->name('portals.project.documents.destroy');
        Route::get('/documents/{document}/telecharger', [ProjectDocumentsController::class, 'download'])
            ->middleware(['can:download,project'])
            ->name('portals.project.documents.download');

        Route::get('/cahier-des-charges', [ProjectSpecSectionsController::class, 'index'])->name('portals.project.specs.index');
        Route::post('/cahier-des-charges', [ProjectSpecSectionsController::class, 'store'])->middleware('can:update,project')->name('portals.project.specs.store');
        Route::put('/cahier-des-charges/{section}', [ProjectSpecSectionsController::class, 'update'])->middleware('can:update,project')->name('portals.project.specs.update');
        Route::delete('/cahier-des-charges/{section}', [ProjectSpecSectionsController::class, 'destroy'])->middleware('can:update,project')->name('portals.project.specs.destroy');

        Route::get('/contrats', [ProjectContractsController::class, 'index'])->name('portals.project.contracts.index');
        Route::post('/contrats', [ProjectContractsController::class, 'store'])->middleware('can:update,project')->name('portals.project.contracts.store');
        Route::put('/contrats/{contract}', [ProjectContractsController::class, 'update'])->middleware('can:update,project')->name('portals.project.contracts.update');
        Route::delete('/contrats/{contract}', [ProjectContractsController::class, 'destroy'])->middleware('can:update,project')->name('portals.project.contracts.destroy');

        Route::get('/prix', [ProjectPriceItemsController::class, 'index'])->name('portals.project.prices.index');
        Route::post('/prix', [ProjectPriceItemsController::class, 'store'])->middleware('can:update,project')->name('portals.project.prices.store');
        Route::put('/prix/{item}', [ProjectPriceItemsController::class, 'update'])->middleware('can:update,project')->name('portals.project.prices.update');
        Route::delete('/prix/{item}', [ProjectPriceItemsController::class, 'destroy'])->middleware('can:update,project')->name('portals.project.prices.destroy');

        Route::get('/visio', [ProjectVisioController::class, 'index'])->name('portals.project.visio.index');
        Route::post('/visio', [ProjectVisioController::class, 'store'])->middleware('can:update,project')->name('portals.project.visio.store');
        Route::post('/visio/{room}/inviter', [ProjectVisioController::class, 'invite'])->middleware('can:update,project')->name('portals.project.visio.invite');
        Route::delete('/visio/{room}', [ProjectVisioController::class, 'destroy'])->middleware('can:update,project')->name('portals.project.visio.destroy');

        Route::get('/demandes', [ProjectRequestsController::class, 'index'])->name('portals.project.requests.index');
        Route::post('/demandes', [ProjectRequestsController::class, 'store'])->name('portals.project.requests.store');
        Route::put('/demandes/{project_request}', [ProjectRequestsController::class, 'update'])->middleware('can:update,project')->name('portals.project.requests.update');
        Route::delete('/demandes/{project_request}', [ProjectRequestsController::class, 'destroy'])->middleware('can:update,project')->name('portals.project.requests.destroy');
    });
