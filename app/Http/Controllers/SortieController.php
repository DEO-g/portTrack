<?php

namespace App\Http\Controllers;

use App\Models\Passage;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SortieController extends Controller
{
    public function index()
    {
        // On récupère les camions actuellement dans le port
        $passagesEnCours = Passage::with(['camion.chauffeur'])
            ->whereNull('heure_sortie')
            ->get();

        return view('passages.sortie', compact('passagesEnCours'));
    }

    public function store(Request $request, Passage $passage)
    {
        $request->validate([
            'date_sortie' => 'required|date',
            'heure_sortie' => 'required',
        ]);

        $datetimeSortie = Carbon::parse($request->date_sortie . ' ' . $request->heure_sortie);
        $datetimeEntree = Carbon::parse($passage->heure_entree);

        if ($datetimeSortie->lessThan($datetimeEntree)) {
            return back()->withErrors(['heure_sortie' => 'L\'heure de sortie ne peut pas être antérieure à l\'heure d\'entrée.']);
        }

        $dureeMinutes = $datetimeEntree->diffInMinutes($datetimeSortie);

        $passage->update([
            'heure_sortie' => $datetimeSortie,
            'duree_minutes' => $dureeMinutes,
        ]);

        return redirect()->route('dashboard')->with('success', 'Sortie du camion enregistrée avec succès.');
    }
}
