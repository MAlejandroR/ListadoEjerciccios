<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TourController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\UnitsController;
use App\Http\Controllers\ExercicesController;
use App\Http\Controllers\UserController;

use App\Models\Exercise;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;




Route::get('/', \App\Http\Controllers\MainController::class)->name('main');
Route::post('/email', \App\Http\Controllers\SendEmailController::class)
    ->middleware('throttle:6,1')
    ->name('email.send');
Route::get('/main1',fn()=>Inertia::render('Main1'));

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::put('/units/{unit}/hide_show',[UnitsController::class, 'hide_show'])
    ->middleware(['auth'])->name('units.hide_show');

Route::put('/exercices/{exercice}/hide_show',[ExercicesController::class, 'hide_show'])
    ->middleware(['auth'])->name('exercices.hide_show');

Route::post("/exercises/{exercise}/practice",\App\Http\Controllers\ExercisePracticeController::class )->name("exercises.practice");
Route::put('/exercises/{exercise}/source', [ExercicesController::class, 'toggleSource'])
    ->middleware('auth')
    ->name('exercises.source');
Route::post('/config-course', \App\Http\Controllers\AdminConfigCourseController::class)
    ->middleware('auth')
    ->name('admin.config-course');
Route::put('/config-course/units', [\App\Http\Controllers\AdminConfigCourseController::class, 'updateUnit'])
    ->middleware('auth')
    ->name('admin.config-course.units');
Route::post("/tour/reset",[\App\Http\Controllers\TourController::class,'reset'])->name("tour-reset");

Route::get("startTour",[TourController::class, "startTour"])->name('tour.start');
Route::delete("deleteUserTour",[TourController::class, "del_user_tour"])->name('tour.deleteUser');
Route::get("closeTour",[TourController::class, "closeTour"])->name('tour.close');

Route::get('/exercises/{exercise}/enunciado', [ExercicesController::class,"show"])->name('exercises.statement');
Route::get('/exercises/{exercise}/codigo', [ExercicesController::class, 'code'])->name('exercises.code');



require __DIR__.'/auth.php';
