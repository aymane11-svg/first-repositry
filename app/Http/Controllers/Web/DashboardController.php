<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Collecte;
use App\Models\Fournisseur;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMilk = Collecte::sum('quantite');
        $totalCollections = Collecte::count();
        $totalFournisseurs = Fournisseur::count();

        $quantityPerProvider = Collecte::select('fournisseurs.nom', DB::raw('SUM(quantite) as total_quantite'))
            ->join('fournisseurs', 'collectes.fournisseur_id', '=', 'fournisseurs.id')
            ->groupBy('fournisseurs.nom')
            ->get();

        return Inertia::render('Dashboard', [
            'totalMilk' => $totalMilk,
            'totalCollections' => $totalCollections,
            'totalFournisseurs' => $totalFournisseurs,
            'quantityPerProvider' => $quantityPerProvider,
        ]);
    }
}
