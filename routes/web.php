<?php

use Illuminate\Support\Facades\Route;

// Route::get('/',[NameController::class, 'index'])->name('welcome'); // to display the data from the database
// Route::post('/store',[NameController::class, 'store'])->name('store'); // to store the data in the database

Route::get('/', [NameController::class, 'index'])->name('welcome');
Route::post('/store', [NameController::class, 'store'])->name('store');