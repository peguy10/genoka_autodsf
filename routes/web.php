<?php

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
});

//route declaration
Route::resource('declarations', App\Http\Controllers\DeclarationController::class)->middleware('auth');

//route audit ai
Route::resource('audit-ai', App\Http\Controllers\AuditAIController::class)->middleware('auth');
// Route::post('/audit-ai/run', [App\Http\Controllers\AuditAIController::class, 'runAndStore'])
//     ->middleware('auth')
//     ->name('audit-ai.run');


//show profile account no controller needed
Route::get('/account', function () {
    return view('account.show');
})->middleware('auth')->name('account.show');
require __DIR__.'/auth.php';

