<?php

namespace App\Http\Controllers;

use App\Models\Passage;
use App\Models\Camion;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StatsDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard_stats');
    }

    public function getStats()
    {
        $today = Carbon::today();
        
        $entreesAujourdhui = Passage::whereDate('heure_entree', $today)->count();
        $sortiesAujourdhui = Passage::whereDate('heure_sortie', $today)->count();
        $presentsActuellement = Passage::whereNull('heure_sortie')->count();
        
        // Simuler des statistiques pour espace autorisé / non autorisé / dépassement
        // Dans un cas réel, ces données viendraient d'une analyse des positions GPS (GpsPosition)
        $enEspaceAutorise = round($presentsActuellement * 0.8);
        $enEspaceNonAutorise = $presentsActuellement - $enEspaceAutorise;
        $enDepassement = Passage::whereNull('heure_sortie')
                            ->where('heure_entree', '<', Carbon::now()->subHours(24))
                            ->count();

        return response()->json([
            'entrees' => $entreesAujourdhui,
            'sorties' => $sortiesAujourdhui,
            'presents' => $presentsActuellement,
            'espace_autorise' => $enEspaceAutorise,
            'espace_non_autorise' => $enEspaceNonAutorise,
            'depassement' => $enDepassement,
        ]);
    }
}
