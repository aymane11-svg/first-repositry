<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Collecte;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CollecteWebController extends Controller
{
    public function index(Request $request)
    {
        $query = Collecte::with('fournisseur');

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        $collectes = $query->orderBy('date', 'desc')->get();
        $fournisseurs = Fournisseur::all();

        return Inertia::render('Collectes', [
            'collectes' => $collectes,
            'fournisseurs' => $fournisseurs,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'quantite' => 'required|numeric|min:0.1',
            'qualite' => 'required|string|max:255',
            'date' => 'required|date',
        ]);

        Collecte::create($validated);
        return redirect()->route('collectes.index')->with('success', 'Collection added successfully.');
    }

    public function update(Request $request, Collecte $collecte)
    {
        $validated = $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'quantite' => 'required|numeric|min:0.1',
            'qualite' => 'required|string|max:255',
            'date' => 'required|date',
        ]);

        $collecte->update($validated);
        return redirect()->route('collectes.index')->with('success', 'Collection updated successfully.');
    }

    public function destroy(Collecte $collecte)
    {
        $collecte->delete();
        return redirect()->route('collectes.index')->with('success', 'Collection deleted successfully.');
    }
}
