<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChirpController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini kamu mendefinisikan semua route untuk aplikasi.
|
*/

Route::get('/', [ChirpController::class, 'index']);