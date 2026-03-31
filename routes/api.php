<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChauffeurAuthController;
use App\Http\Controllers\Api\ChauffeurLivraisonsController;
use App\Http\Controllers\Api\ChauffeurTourneeController;
use App\Http\Controllers\Api\ClientCommandeController;
use App\Http\Controllers\Api\LivraisonStatusController;
use App\Http\Controllers\Api\ProduitApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/chauffeur/login', [ChauffeurAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/chauffeur/tournee', [ChauffeurTourneeController::class, 'index']);
    Route::get('/chauffeur/livraisons', [ChauffeurLivraisonsController::class, 'index']);
    Route::post('/livraison/update-status', [LivraisonStatusController::class, 'updateStatus']);

    Route::get('/produits', [ProduitApiController::class, 'index']);
    Route::post('/commandes', [ClientCommandeController::class, 'store']);
    Route::get('/client/commandes', [ClientCommandeController::class, 'index']);
    Route::get('/client/commandes/{commande}', [ClientCommandeController::class, 'show']);
});
