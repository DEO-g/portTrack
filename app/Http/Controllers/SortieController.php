<?php

namespace App\Http\Controllers;

use App\Models\Passage;
use App\Models\BaliseGps;
use App\Models\AgentActivity;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SortieController extends Controller
{
    public function index()
    {
        $passages = Passage::with('camion.chauffeur')
            ->whereNull('heure_sortie')
            ->orderBy('heure_entree', 'desc')
            ->get();

        $passages->transform(function ($passage) {
            $entree = Carbon::parse($passage->heure_entree);
            $passage->sejour_minutes = $entree->diffInMinutes(Carbon::now());
            $passage->sejour_heures = floor($passage->sejour_minutes / 60);
            $passage->sejour_restant_min = $passage->sejour_minutes % 60;
            $passage->depasse_24h = $passage->sejour_heures >= 24;
            return $passage;
        });

        return view('passages.sortie', compact('passages'));
    }

    public function store(Request $request, Passage $passage)
    {
        $datetimeSortie = Carbon::now();
        $datetimeEntree = Carbon::parse($passage->heure_entree);

        $dureeMinutes = $datetimeEntree->diffInMinutes($datetimeSortie);

        $passage->update([
            'heure_sortie' => $datetimeSortie,
            'duree_minutes' => $dureeMinutes,
        ]);

        if ($passage->imei_balise) {
            BaliseGps::where('imei', $passage->imei_balise)->update(['statut' => 'disponible']);
        }

        if (auth()->user() && auth()->user()->isAgent()) {
            $activity = AgentActivity::where('user_id', auth()->id())
                                     ->whereNull('session_fin')
                                     ->orderBy('session_debut', 'desc')
                                     ->first();
            if ($activity) {
                $matricules = $activity->matricules_traites ?? [];
                $matricules[] = $passage->camion->immatriculation . ' (Sortie)';
                $activity->update([
                    'nb_operations' => $activity->nb_operations + 1,
                    'matricules_traites' => $matricules
                ]);
            }
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Sortie du camion enregistrée avec succès.',
                'passage' => $passage
            ]);
        }

        return redirect()->route('sortie.index')->with('success', 'Sortie du camion enregistrée avec succès.');
    }
}
