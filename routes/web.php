<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;

// 1. Accueil
Route::get('/', function () {
    return auth()->check() ? redirect()->route('voyages.index') : view('welcome');
});

// 2. Routes protégées
Route::middleware(['auth', 'verified'])->group(function () {

    // --- VOYAGES ---

    // On lui donne les deux noms pour être tranquille : voyages.index ET voyage.index
    Route::get('/voyages', [TripController::class, 'index'])->name('voyages.index');
    Route::get('/voyages-list', [TripController::class, 'index'])->name('voyage.index');
    // Le formulaire de création
    Route::get('/voyage/create', [TripController::class, 'create'])->name('voyage.create');
    // L'enregistrement (Store)
    Route::post('/voyage', [TripController::class, 'store'])->name('voyage.store');
    // Le détail
    Route::get('/voyage/{trip}', [TripController::class, 'show'])->name('voyage.show');

    // --- DÉPENSES ---
    Route::post('/voyage/{trip}/expense', [ExpenseController::class, 'store'])->name('expenses.store');

    // Ajouter une dépense (vol, hôtel, activité) à un voyage
    Route::post('/voyages/{trip}/expenses', [App\Http\Controllers\ExpenseController::class, 'store'])->name('expenses.store');

    // Modifier une dépense existante
    Route::put('/expenses/{expense}', [App\Http\Controllers\ExpenseController::class, 'update'])->name('expenses.update');

    // Supprimer une dépense
    Route::delete('/expenses/{expense}', [App\Http\Controllers\ExpenseController::class, 'destroy'])->name('expenses.destroy');

    Route::post('/voyage/{trip}/generate', [App\Http\Controllers\TripController::class, 'generateItinerary'])->name('voyage.generate');

    // --- INVITATION DES AMIS ---
    Route::post('/voyages/{trip}/invite', [App\Http\Controllers\TripController::class, 'invite'])->name('voyage.invite');

    // --- PROFIL ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Redirection Dashboard vers la liste
Route::get('/dashboard', function () {
    return redirect()->route('voyages.index');
})->middleware(['auth'])->name('dashboard');

require __DIR__ . '/auth.php';