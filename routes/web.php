<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/students', [StudentController::class, 'index'])->name('students.index');

Route::get('/login', [StudentController:: class, 'login'])->name('students.login');
Route::get('/register', [StudentController:: class, 'register'])->name('students.register');
Route::get('/pencegahan', [StudentController:: class, 'pencegahan'])->name('students.pencegahan');
Route::get('/dashboard', [StudentController:: class, 'dashboard'])->name('students.dashboard');

