<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use Illuminate\Http\Request;

class AlertesController extends Controller
{
    /**
     * Retourne le nombre d'alertes non lues (pour le badge AJAX).
     */
    public function count()
    {
        $count = Alerte::where('statut', 'non_lue')->count();
        return response()->json(['count' => $count]);
    }

    /**
     * Affiche la liste des alertes.
     */
    public function index()
    {
        $alertes = Alerte::with(['passage.camion'])->orderBy('created_at', 'desc')->get();
        
        $totalAlertes = $alertes->count();
        $sejoursDepasses = $alertes->where('type_alerte', 'sejour_depasse')->count();
        $balisesInactives = $alertes->where('type_alerte', 'balise_inactive')->count();
        $deviations = $alertes->where('type_alerte', 'deviation_trajet')->count();

        return view('admin.alertes', compact(
            'alertes',
            'totalAlertes',
            'sejoursDepasses',
            'balisesInactives',
            'deviations'
        ));
    }

    /**
     * Marque une alerte comme lue.
     */
    public function marquerCommeLue($id)
    {
        $alerte = Alerte::findOrFail($id);
        $alerte->update(['statut' => 'lue']);
        
        return response()->json(['success' => true]);
    }
}
