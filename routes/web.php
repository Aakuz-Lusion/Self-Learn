<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\NameController;

Route::get('/', [NameController::class, 'index'])->name('welcome');
Route::post('/store', [NameController::class, 'store'])->name('store');
Route::delete('/delete/{id}', [NameController::class, 'destroy'])->name('delete');
Route::get('/edit/{id}', [NameController::class, 'edit'])->name('edit');
Route::put('/update/{id}', [NameController::class, 'update'])->name('update');