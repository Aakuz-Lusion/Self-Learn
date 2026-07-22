<?php

use App\Http\Controllers\NameController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::get('/', [NameController::class, 'index'])->name('welcome');
Route::post('/store', [NameController::class, 'store'])->name('store');
Route::get('/edit/{id}', [NameController::class, 'edit'])->name('edit');
Route::put('/update/{id}', [NameController::class, 'update'])->name('update');
Route::delete('/delete/{id}', [NameController::class, 'destroy'])->name('delete'); // 👈 named 'delete'

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');