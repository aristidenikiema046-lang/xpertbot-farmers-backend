<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FarmerController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Groupe de routes pour les Fermiers
Route::prefix('farmers')->group(function () {
    // Créer un nouveau fermier (POST http://127.0.0.1:8000/api/farmers)
    Route::post('/', [FarmerController::class, 'store']);
    
    // Remboursement FIFO (POST http://127.0.0.1:8000/api/farmers/{id}/repay)
    Route::post('/{id}/repay', [FarmerController::class, 'repayDebt']);
});

// Route pour vérifier que l'API fonctionne
Route::get('/status', function () {
    return response()->json(['status' => 'XpertBot API is running', 'version' => '1.0']);
});