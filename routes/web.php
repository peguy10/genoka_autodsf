<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DeclarationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Routes d'authentification
require __DIR__ . '/auth.php';

// Routes protégées
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Déclarations
    Route::resource('declarations', DeclarationController::class);

    // Route personnalisée pour soumettre
    Route::post('declarations/{declaration}/submit', [DeclarationController::class, 'submit'])
        ->name('declarations.submit');

    // Route temporaire pour export
    Route::get('declarations/export', function () {
        return back()->with('info', "L'export sera disponible prochainement.");
    })->name('declarations.export');

    // Stub temporaire pour éviter l'erreur d'audit
    Route::get('/audit', function () {
        return redirect()->route('declarations.index')->with('info', 'Audit désactivé en mode MVP.');
    })->name('audit-ai.index')->middleware('auth');

    // Route pour la page de compte (doit être AJOUTÉE ou DÉCOMMENTÉE)
    Route::get('/account', function () {
        return view('account.show');
    })->middleware('auth')->name('account.show');

    // Route pour sauvegarde auto (à mettre DANS le groupe auth::middleware)
    Route::post('declarations/auto-save', [DeclarationController::class, 'autoSave'])
        ->name('declarations.autoSave');

    Route::get('declarations/{declaration}/generate-dsf', [DeclarationController::class, 'generateDSF'])
    ->name('declarations.generateDSF');
});
