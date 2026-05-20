<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IncomingLetterController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('surat-masuk', IncomingLetterController::class);