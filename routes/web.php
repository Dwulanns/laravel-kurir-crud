<?php

use App\Http\Controllers\Web\CourierController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CourierController::class, 'index']);
Route::resource('couriers', CourierController::class);
