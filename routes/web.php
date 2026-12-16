<?php

declare(strict_types=1);

use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', static fn () => to_route('students.index'));

Route::resource('users', UserController::class);
Route::resource('students', StudentController::class);
