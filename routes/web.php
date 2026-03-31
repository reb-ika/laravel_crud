<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
Route::get('/', [App\Http\Controllers\StudentController::class, 'index']);
Route::resource('students', App\Http\Controllers\StudentController::class);
?>