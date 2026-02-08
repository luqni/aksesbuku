<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Models\UserBook;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Redirect /dashboard to / for backward compatibility or just alias it
Route::get('/dashboard', function() {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('bookshelf', \App\Http\Controllers\UserBookController::class);

    Route::get('/swaps', [\App\Http\Controllers\SwapRequestController::class, 'index'])->name('swaps.index');
    Route::get('/swaps/create/{targetBook}', [\App\Http\Controllers\SwapRequestController::class, 'create'])->name('swaps.create');
    Route::post('/swaps', [\App\Http\Controllers\SwapRequestController::class, 'store'])->name('swaps.store');
});

require __DIR__.'/auth.php';
