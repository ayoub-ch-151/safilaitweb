<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\JsonResponse;

class ProduitApiController extends Controller
{
    public function index(): JsonResponse
    {
        $produits = Produit::query()->orderBy('nom')->get();

        return response()->json($produits);
    }
}
