<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chauffeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ChauffeurAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $chauffeur = Chauffeur::where('email', $request->email)->first();

        if (
            !$chauffeur ||
            !$chauffeur->password ||
            !Hash::check($request->password, $chauffeur->password)
        ) {
            return response()->json([
                'message' => 'Identifiants invalides',
            ], 401);
        }

        $chauffeur->tokens()->delete();
        $token = $chauffeur->createToken('mobile')->plainTextToken;

        return response()->json([
            'message' => 'Connexion chauffeur réussie',
            'chauffeur' => $chauffeur,
            'token' => $token,
        ], 200);
    }
}

