<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FournisseurWebController extends Controller
{
    public function index()
    {
        $fournisseurs = Fournisseur::all();
        return Inertia::render('Fournisseurs', [
            'fournisseurs' => $fournisseurs,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'adresse' => 'required|string',
        ]);

        Fournisseur::create($validated);
        return redirect()->route('fournisseurs.index')->with('success', 'Supplier added successfully.');
    }

    public function update(Request $request, Fournisseur $fournisseur)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'adresse' => 'required|string',
        ]);

        $fournisseur->update($validated);
        return redirect()->route('fournisseurs.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Fournisseur $fournisseur)
    {
        $fournisseur->delete();
        return redirect()->route('fournisseurs.index')->with('success', 'Supplier deleted successfully.');
    }
}
