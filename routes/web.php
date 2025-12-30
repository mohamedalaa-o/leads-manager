<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;


Route::get('/', [LeadController::class, 'index'])->name('home');

Route::resource('leads', LeadController::class);
