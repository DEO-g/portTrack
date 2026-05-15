<?php

namespace App\Http\Controllers;

use App\Models\Passage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ActivitiesController extends Controller
{
    public function __invoke(): View
    {
        $today = Carbon::today();

        $camionsPresents = Passage::whereNull('heure_sortie')->count();
        $entreesAujourdhui = Passage::whereDate('heure_entree', $today)->count();
        $sortiesAujourdhui = Passage::whereNotNull('heure_sortie')->whereDate('heure_sortie', $today)->count();

        // Agents ayant enregistré au moins une entrée aujourd'hui + leurs immatriculations
        $agentsActivites = User::where('role', 'agent')
            ->with(['passages' => fn ($q) => $q->with('camion')->whereDate('heure_entree', $today)->orderByDesc('heure_entree')])
            ->whereHas('passages', fn ($q) => $q->whereDate('heure_entree', $today))
            ->get()
            ->map(function (User $agent) {
                return [
                    'agent' => $agent,
                    'immatriculations' => $agent->passages->pluck('camion.immatriculation')->filter()->unique()->values(),
                    'derniere_activite' => $agent->passages->first()?->heure_entree,
                ];
            });

        // Sessions actives (connectés récemment — dernières 2 heures)
        $sessionsActives = DB::table('sessions')
            ->where('last_activity', '>=', now()->subHours(2)->timestamp)
            ->whereNotNull('user_id')
            ->get()
            ->map(function ($session) {
                $user = User::find($session->user_id);
                return $user ? [
                    'user' => $user,
                    'connecte_depuis' => Carbon::createFromTimestamp($session->last_activity),
                ] : null;
            })
            ->filter()
            ->values();

        $dernierPassages = Passage::query()
            ->with(['camion.chauffeur', 'agent'])
            ->orderByDesc('heure_entree')
            ->limit(20)
            ->get();

        return view('admin.activities', compact(
            'camionsPresents',
            'entreesAujourdhui',
            'sortiesAujourdhui',
            'agentsActivites',
            'sessionsActives',
            'dernierPassages'
        ));
    }
}
