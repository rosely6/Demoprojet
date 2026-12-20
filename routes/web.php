<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimetableController;

Route::get('/', [TimetableController::class, 'index'])
    ->name('timetable.index');

Route::post('/cours', [TimetableController::class, 'store'])
    ->name('timetable.store');

Route::delete('/cours/{id}', [TimetableController::class, 'destroy'])
    ->name('timetable.destroy');
