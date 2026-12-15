<?php

use App\Http\Controllers\student\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::resource('users', UserController::class);
Route::resource('students', StudentController::class);
