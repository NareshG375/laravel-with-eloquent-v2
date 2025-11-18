<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/','students',301);
Route::resource("students",StudentController::class);