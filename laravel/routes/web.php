<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramWebController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('programs', ProgramWebController::class);
