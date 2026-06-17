<?php

namespace App\Http\Controllers;

use App\Models\Passage;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CamionsPresentController extends Controller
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

        return view('passages.camions-presents', compact('passages'));
    }

    public function apiIndex()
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

        return response()->json($passages);
    }
}
