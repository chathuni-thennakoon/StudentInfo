<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/students', [StudentController::class, 'viewStudents']);
Route::post('/student', [StudentController::class, 'createStudent']);
