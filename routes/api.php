<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
| All these routes are prefixed with /api automatically.
|
*/

// Auth Route
Route::post('/login', [AdminController::class, 'Login']);

// --- Voiture (Cars) Routes ---
Route::prefix('cars')->group(function () {
    Route::get('/', [AdminController::class, 'GetCars']);
    Route::post('/', [AdminController::class, 'AddCar']);
    Route::put('/', [AdminController::class, 'UpdateCar']);
    Route::delete('/', [AdminController::class, 'DeleteCar']);
});

// --- Document Routes ---
Route::prefix('documents')->group(function () {
    Route::get('/', [AdminController::class, 'GetDocumment']);
    Route::post('/', [AdminController::class, 'AddDocument']);
    Route::put('/', [AdminController::class, 'UpdateDocument']);
    Route::delete('/', [AdminController::class, 'DeleteDocument']);
});

// --- Reservation Routes ---
Route::prefix('reservations')->group(function () {
    Route::get('/', [AdminController::class, 'GetReservation']);
    Route::post('/', [AdminController::class, 'AddReservation']);
    Route::put('/', [AdminController::class, 'UpdateReservation']);
    Route::delete('/', [AdminController::class, 'DeleteReservation']);
});

// --- Sous-Location Routes ---
Route::prefix('sous-locations')->group(function () {
    Route::get('/', [AdminController::class, 'GetSousLocations']);
    Route::post('/', [AdminController::class, 'AddSousLocation']);
    Route::put('/', [AdminController::class, 'UpdateSousLocation']);
    Route::delete('/', [AdminController::class, 'DeleteSousLocation']);
});

// --- Utilisateurs Routes ---
Route::prefix('utilisateurs')->group(function () {
    Route::get('/', [AdminController::class, 'GetUtilisateurs']);
    Route::post('/', [AdminController::class, 'AddUtilisateur']);
    Route::put('/', [AdminController::class, 'UpdateUtilisateur']);
    Route::delete('/', [AdminController::class, 'DeleteUtilisateur']);
});

// --- Sub-Agencies Routes ---
Route::prefix('sub-agencies')->group(function () {
    Route::get('/', [AdminController::class, 'GetSubAgencies']);
    Route::post('/', [AdminController::class, 'AddSubAgency']);
    Route::put('/', [AdminController::class, 'UpdateSubAgency']);
    Route::delete('/', [AdminController::class, 'DeleteSubAgency']);
});
