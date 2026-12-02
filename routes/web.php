<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorController;

Route::get('/', [DoctorController::class, 'home'])->name('home');

Route::get('/specialties', function () {
    return view('specialties');
})->name('specialties');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');

Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');