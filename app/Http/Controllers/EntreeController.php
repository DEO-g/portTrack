<?php

namespace App\Http\Controllers;

use App\Models\Camion;
use App\Models\Chauffeur;
use App\Models\Passage;
use App\Models\Creneau;
use App\Models\BaliseGps;
use App\Models\AgentActivity;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntreeController extends Controller
{
    public function create()
    {
        return view('passages.entree');
    }

    public function getCreneau($matricule)
    {
        $creneau = Creneau::where('matricule', $matricule)->first();
        if ($creneau) {
            return response()->json($creneau);
        }
        return response()->json(['message' => 'Créneau introuvable'], 404);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'telephone' => 'required|string|max:20',
            'immatriculation' => 'required|string|max:50',
            'motif' => 'required|string',
            'imei_balise' => 'required|string',
        ]);

        // Validation de la balise
        $balise = BaliseGps::where('imei', $request->imei_balise)->first();
        if (!$balise || $balise->statut !== 'disponible') {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['errors' => ['imei_balise' => ['Cette balise n\'existe pas ou est déjà occupée.']]], 422);
            }
            return back()->withInput()->withErrors([
                'imei_balise' => 'Cette balise n\'existe pas ou est déjà occupée.',
            ]);
        }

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
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['errors' => ['immatriculation' => ['Ce camion est déjà enregistré dans le port. Enregistrez d\'abord sa sortie.']]], 422);
            }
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

        $datetimeEntree = Carbon::now();

        // Créer le passage (lié à l'agent connecté)
        $passage = Passage::create([
            'camion_id' => $camion->id,
            'agent_id' => auth()->id(),
            'motif' => $request->motif,
            'heure_entree' => $datetimeEntree,
            'date_passage' => $datetimeEntree->toDateString(),
            'imei_balise' => $request->imei_balise,
        ]);

        $balise->update(['statut' => 'occupee']);

        // Algorithme de décalage dynamique (SEUIL_ENGORGEMENT)
        $seuil = env('SEUIL_ENGORGEMENT', 5);
        $enAttenteCount = Creneau::where('statut', 'en_attente')->count();
        
        if ($enAttenteCount > $seuil) {
            Creneau::where('statut', 'en_attente')
                   ->where('heure_prevue', '>', Carbon::now())
                   ->update(['heure_prevue' => DB::raw('DATE_ADD(heure_prevue, INTERVAL 15 MINUTE)')]);
        }

        // Enregistrer l'activité de l'agent
        if (auth()->user()->isAgent()) {
            $activity = AgentActivity::where('user_id', auth()->id())
                                     ->whereNull('session_fin')
                                     ->orderBy('session_debut', 'desc')
                                     ->first();
            if ($activity) {
                $matricules = $activity->matricules_traites ?? [];
                $matricules[] = $request->immatriculation;
                $activity->update([
                    'nb_operations' => $activity->nb_operations + 1,
                    'matricules_traites' => $matricules
                ]);
            }
        }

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
