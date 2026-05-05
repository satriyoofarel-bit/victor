<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VictorController;

Route::resource('/victor', VictorController::class);

Route::get('/', function () {
    return view('welcome');
});