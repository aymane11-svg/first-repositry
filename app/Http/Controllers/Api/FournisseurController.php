<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function index()
    {
        return response()->json(Fournisseur::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'adresse' => 'required|string',
        ]);

        $fournisseur = Fournisseur::create($validated);
        return response()->json($fournisseur, 201);
    }

    public function show(Fournisseur $fournisseur)
    {
        return response()->json($fournisseur);
    }

    public function update(Request $request, Fournisseur $fournisseur)
    {
        $validated = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'telephone' => 'sometimes|required|string|max:20',
            'adresse' => 'sometimes|required|string',
        ]);

        $fournisseur->update($validated);
        return response()->json($fournisseur);
    }

    public function destroy(Request $request, Fournisseur $fournisseur)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $fournisseur->delete();
        return response()->json(null, 204);
    }
}
