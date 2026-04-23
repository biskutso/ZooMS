<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\animalController as ac;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [ac::class, 'index'])->name('home');
Route::post('/animals', [ac::class, 'store'])->name('animals.store');
Route::get('/animals/{id}', [ac::class, 'show'])->name('animals.show');
Route::get('/animals/edit/{id}', [ac::class, 'edit'])->name('animals.edit');
Route::post('/animals/update/{id}', [ac::class, 'update'])->name('animals.update');
Route::delete('/animals/{id}', [ac::class,'destroy'])->name('animals.destroy');