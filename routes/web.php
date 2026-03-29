<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategorysController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\userController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('/categry' , CategorysController::class);
    route::resource('/meals' , MealController::class);

});

require __DIR__.'/auth.php';

