<?php

use App\Http\Controllers\Courses\StudentCourseQuizController;
use App\Http\Controllers\Courses\StudentMaterialsController;
use Illuminate\Support\Facades\Route;

Route::get('/matieres/fichiers/{file}/lire', [StudentMaterialsController::class, 'readMarkdown'])
    ->name('portals.courses.matieres.read');
Route::get('/matieres/fichiers/{file}/telecharger', [StudentMaterialsController::class, 'download'])
    ->name('portals.courses.matieres.download');
Route::get('/matieres', [StudentMaterialsController::class, 'index'])->name('portals.courses.matieres.index');
Route::get('/matieres/{student_subject}', [StudentMaterialsController::class, 'show'])->name('portals.courses.matieres.show');
Route::get('/cours/{student_course}/quiz/{quiz}', [StudentCourseQuizController::class, 'show'])->name('portals.courses.quiz.show');
Route::post('/cours/{student_course}/quiz/{quiz}', [StudentCourseQuizController::class, 'submit'])->name('portals.courses.quiz.submit');
