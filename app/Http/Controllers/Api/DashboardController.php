<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Collecte;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function statistics()
    {
        $totalMilk = Collecte::sum('quantite');
        $totalCollections = Collecte::count();
        $totalFournisseurs = Fournisseur::count();
        
        $quantityPerProvider = Collecte::select('fournisseur_id', DB::raw('SUM(quantite) as total_quantite'))
            ->groupBy('fournisseur_id')
            ->with('fournisseur')
            ->get();
            
        $recentCollections = Collecte::with('fournisseur')
            ->orderBy('date', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'total_milk' => $totalMilk,
            'total_collections' => $totalCollections,
            'total_fournisseurs' => $totalFournisseurs,
            'quantity_per_provider' => $quantityPerProvider,
            'recent_collections' => $recentCollections,
        ]);
    }
}
