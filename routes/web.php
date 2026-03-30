<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DepartmentController;

Route::get('/', function () {
    return redirect()->route('students.index');
});

Route::resource('departments', DepartmentController::class);
Route::resource('students', StudentController::class);

