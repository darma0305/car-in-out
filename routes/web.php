<?php

use App\Http\Controllers\CarEntryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile Routes (ditambahkan)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Car Entries Routes
    Route::prefix('cars')->name('car-entries.')->group(function () {
        Route::get('/', [CarEntryController::class, 'index'])->name('index');
        Route::get('/create', [CarEntryController::class, 'create'])->name('create');
        Route::post('/', [CarEntryController::class, 'store'])->name('store');
        Route::get('/history', [CarEntryController::class, 'showHistory'])->name('history');
        Route::post('/{id}/out', [CarEntryController::class, 'markAsOut'])->name('mark-out');
        Route::delete('/{id}', [CarEntryController::class, 'destroy'])->name('destroy');
    });

    // Optional: Home page redirect to cars index
    Route::get('/', function () {
        return redirect()->route('car-entries.index');
    });
});

require __DIR__.'/auth.php';