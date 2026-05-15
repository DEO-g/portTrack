<?php

namespace App\Http\Controllers;

use App\Models\Camion;
use App\Models\Chauffeur;
use App\Models\Passage;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EntreeController extends Controller
{
    public function create()
    {
        return view('passages.entree');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'telephone' => 'required|string|max:20',
            'immatriculation' => 'required|string|max:50',
            'motif' => 'required|string',
            'date_entree' => 'required|date',
            'heure_entree' => 'required',
        ]);

        // Créer ou récupérer le chauffeur
        $prenom = $request->filled('prenom') ? $request->prenom : '-';

        $chauffeur = Chauffeur::firstOrCreate(
            ['telephone' => $request->telephone],
            ['nom' => $request->nom, 'prenom' => $prenom]
        );

        if ($chauffeur->nom !== $request->nom || $chauffeur->prenom !== $prenom) {
            $chauffeur->update(['nom' => $request->nom, 'prenom' => $prenom]);
        }

        // Empêcher une double entrée si le camion est déjà dans le port
        $camionExistant = Camion::where('immatriculation', $request->immatriculation)->first();
        if ($camionExistant && Passage::where('camion_id', $camionExistant->id)->whereNull('heure_sortie')->exists()) {
            return back()->withInput()->withErrors([
                'immatriculation' => 'Ce camion est déjà enregistré dans le port. Enregistrez d\'abord sa sortie.',
            ]);
        }

        // Créer ou récupérer le camion
        $camion = Camion::firstOrCreate(
            ['immatriculation' => $request->immatriculation],
            ['chauffeur_id' => $chauffeur->id]
        );

        // Mettre à jour le chauffeur du camion si différent
        if ($camion->chauffeur_id !== $chauffeur->id) {
            $camion->update(['chauffeur_id' => $chauffeur->id]);
        }

        $datetimeEntree = Carbon::parse($request->date_entree . ' ' . $request->heure_entree);

        // Créer le passage (lié à l'agent connecté)
        $passage = Passage::create([
            'camion_id' => $camion->id,
            'agent_id' => auth()->id(),
            'motif' => $request->motif,
            'heure_entree' => $datetimeEntree,
            'date_passage' => $request->date_entree,
        ]);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Entrée du camion enregistrée avec succès.',
                'passage' => $passage
            ], 201);
        }

        return redirect()->route('dashboard')->with('success', 'Entrée du camion enregistrée avec succès.');
    }
}
