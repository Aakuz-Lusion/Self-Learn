<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\NameController;

Route::get('/', [NameController::class, 'index'])->name('welcome');
Route::post('/store', [NameController::class, 'store'])->name('store');