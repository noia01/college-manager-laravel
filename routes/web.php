<?php

use App\Http\Controllers\GroupController;
use App\Http\Controllers\student\StudentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/students');
Route::resource('students', StudentController::class)->except('show');
Route::resource('groups', GroupController::class)->except('show');
