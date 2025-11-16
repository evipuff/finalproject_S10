<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Show the welcome page at the root
Route::get('/', function () {
    return view('welcome');
});

// Resource route for students
Route::resource('students', StudentController::class);
