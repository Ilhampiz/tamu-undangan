<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\Admin\TamuController as AdminTamuController;

// TAMU PUBLIK
Route::get('/', [TamuController::class, 'create'])->name('tamu.create');
Route::post('/kirim', [TamuController::class, 'store'])->name('tamu.store');

// ADMIN (CRUD TAMU + Export)
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // CRUD TAMU
        Route::get('/tamu', [AdminTamuController::class, 'index'])->name('tamu.index');
        Route::get('/tamu/{id}/edit', [AdminTamuController::class, 'edit'])->name('tamu.edit');
        Route::put('/tamu/{id}', [AdminTamuController::class, 'update'])->name('tamu.update');
        Route::delete('/tamu/{id}', [AdminTamuController::class, 'destroy'])->name('tamu.destroy');
});

// PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// AUTH
require __DIR__.'/auth.php';
