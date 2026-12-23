<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Collecte;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CollecteController extends Controller
{
    public function index(Request $request)
    {
        $query = Collecte::with('fournisseur');

        // Filter by date if provided
        if ($request->has('date')) {
            $query->whereDate('date', $request->date);
        }

        return Inertia::render('Collectes', [
            'collectes' => $query->orderBy('date', 'desc')->get(),
            'filters' => $request->only(['date'])
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'quantite' => 'required|numeric|min:0',
            'qualite' => 'required|string|max:255',
            'date' => 'required|date',
        ]);

        $collecte = Collecte::create($validated);
        return redirect()->back()->with('message', 'Collecte enregistrée avec succès');
    }

    public function show(Collecte $collecte)
    {
        return response()->json($collecte->load('fournisseur'));
    }

    public function update(Request $request, Collecte $collecte)
    {
        $validated = $request->validate([
            'fournisseur_id' => 'sometimes|required|exists:fournisseurs,id',
            'quantite' => 'sometimes|required|numeric|min:0',
            'qualite' => 'sometimes|required|string|max:255',
            'date' => 'sometimes|required|date',
        ]);

        $collecte->update($validated);
        return response()->json($collecte->load('fournisseur'));
    }

    public function destroy(Collecte $collecte)
    {
        $collecte->delete();
        return response()->json(null, 204);
    }
}
