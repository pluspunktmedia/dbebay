<?php
require __DIR__.'/auth.php';

use App\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;

// Startseite auf Listings setzen
Route::get('/', [ListingController::class, 'index'])->name('Startseite');


// Geschützte Routen für CRUD-Operationen
Route::middleware(['auth'])->group(function (): void {
    Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');
});

// Detailansicht für Listings ohne Authentifizierung
Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');
