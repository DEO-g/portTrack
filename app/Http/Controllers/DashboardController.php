<?php

namespace App\Http\Controllers;

use App\Models\Passage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        // On récupère uniquement les camions actuellement dans le port (sans heure de sortie)
        $camionsPresents = Passage::with(['camion.chauffeur', 'agent'])
            ->whereNull('heure_sortie')
            ->orderByDesc('heure_entree')
            ->get();

        return view('dashboard', compact('camionsPresents'));
    }
}
