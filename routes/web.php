<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Commercial\ClientController as CommercialClientController;
use App\Http\Controllers\Commercial\CommandeController as CommercialCommandeController;
use App\Http\Controllers\Commercial\DashboardController as CommercialDashboardController;
use App\Http\Controllers\Commercial\ProduitController as CommercialProduitController;
use App\Http\Controllers\Logistique\CamionController as LogistiqueCamionController;
use App\Http\Controllers\Logistique\ChauffeurController as LogistiqueChauffeurController;
use App\Http\Controllers\Logistique\DashboardController as LogistiqueDashboardController;
use App\Http\Controllers\Logistique\LivraisonController as LogistiqueLivraisonController;
use App\Http\Controllers\Logistique\TourneeController as LogistiqueTourneeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isCommercial()
            ? redirect()->route('commercial.dashboard')
            : redirect()->route('logistique.dashboard');
    }
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'role.commercial'])->prefix('commercial')->name('commercial.')->group(function () {
    Route::get('/dashboard', CommercialDashboardController::class)->name('dashboard');
    Route::resource('clients', CommercialClientController::class);
    Route::post('clients/{client}/approve', [CommercialClientController::class, 'approve'])->name('clients.approve');
    Route::resource('commandes', CommercialCommandeController::class);
    Route::patch('commandes/{commande}/statut', [CommercialCommandeController::class, 'updateStatut'])->name('commandes.statut');
    Route::post('commandes/{commande}/validate', [CommercialCommandeController::class, 'validateCommande'])->name('commandes.validate');
    Route::post('commandes/{commande}/refuse', [CommercialCommandeController::class, 'refuse'])->name('commandes.refuse');
    Route::post('commandes/{commande}/cancel', [CommercialCommandeController::class, 'cancel'])->name('commandes.cancel');
    Route::get('commandes/{commande}/bon', [CommercialCommandeController::class, 'bonCommande'])->name('commandes.bon');
    Route::get('commandes/{commande}/bon/pdf', [CommercialCommandeController::class, 'generateBonPdf'])->name('commandes.bon.pdf');
    Route::get('commandes/{commande}/facture', [CommercialCommandeController::class, 'facture'])->name('commandes.facture');
    Route::get('commandes/{commande}/facture/pdf', [CommercialCommandeController::class, 'generateFacturePdf'])->name('commandes.facture.pdf');
    Route::resource('produits', CommercialProduitController::class)->only(['index', 'create', 'store', 'edit', 'update']);
});

Route::middleware(['auth', 'role.logistique'])->prefix('logistique')->name('logistique.')->group(function () {
    Route::get('/dashboard', LogistiqueDashboardController::class)->name('dashboard');
    Route::resource('livraisons', LogistiqueLivraisonController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update']);
    Route::get('livraisons/{livraison}/bon', [LogistiqueLivraisonController::class, 'bonLivraison'])->name('livraisons.bon');
    Route::resource('tournees', LogistiqueTourneeController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::post('tournees/{tournee}/assign-livraisons', [LogistiqueTourneeController::class, 'assignLivraisons'])->name('tournees.assign-livraisons');
    Route::post('tournees/{tournee}/assign-camion', [LogistiqueTourneeController::class, 'assignCamion'])->name('tournees.assign-camion');
    Route::get('tournees/{tournee}/fiche', [LogistiqueTourneeController::class, 'ficheTournee'])->name('tournees.fiche');
    Route::resource('camions', LogistiqueCamionController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::resource('chauffeurs', LogistiqueChauffeurController::class)->except(['show']);
});
