<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. Redirection de la racine
Route::get('/', function () {
    return redirect()->route('books.index');
});

// 2. Routes protégées (Auth & Verified)
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard (Breeze)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profil Utilisateur (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- SYSTÈME DE BIBLIOTHÈQUE ---

    // Livres (CRUD)
    Route::resource('books', BookController::class);

    // Gestion des Prêts
    Route::prefix('loans')->name('loans.')->group(function () {
        Route::get('/', [LoanController::class, 'index'])->name('index'); // Mes emprunts
        Route::get('/history', [LoanController::class, 'history'])->name('history');
        Route::patch('/{loan}/return', [LoanController::class, 'return'])->name('return');
    });

    // Action spécifique pour emprunter un livre
    Route::post('books/{book}/loan', [LoanController::class, 'store'])->name('loans.store')
        ->middleware('check.loan.limit');
});

// 3. Authentification (Breeze)
require __DIR__.'/auth.php';
