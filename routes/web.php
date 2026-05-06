<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;


Route::get('/', [FrontendController::class, 'home']);
Route::get('/about', [FrontendController::class, 'about']);
Route::get('/packages', [FrontendController::class, 'packages']);
Route::get('/packages/{slug}', [FrontendController::class, 'detail']);
Route::get('/gallery', [FrontendController::class, 'gallery']);
Route::get('/contact', [FrontendController::class, 'contact']);

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::resource('packages', PackageController::class);
});
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
