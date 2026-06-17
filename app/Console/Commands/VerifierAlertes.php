<?php

namespace App\Console\Commands;

use App\Models\Alerte;
use App\Models\GpsPosition;
use App\Models\Passage;
use Carbon\Carbon;
use Illuminate\Console\Command;

class VerifierAlertes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'alertes:verifier';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vérifie les alertes de sécurité pour les camions dans le port';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Démarrage de la vérification des alertes...');
        
        $passagesActifs = Passage::with('camion')->whereNull('heure_sortie')->get();
        $maintenant = Carbon::now();

        foreach ($passagesActifs as $passage) {
            $camionImmat = $passage->camion->immatriculation ?? 'Inconnu';
            $heureEntree = Carbon::parse($passage->heure_entree);

            // 1. Séjour dépassé (> 24h)
            if ($maintenant->diffInHours($heureEntree) >= 24) {
                $this->creerAlerteSiInexistante(
                    $passage->id,
                    'sejour_depasse',
                    "Le camion $camionImmat a dépassé les 24h autorisées dans l'enceinte du port."
                );
            }

            // Récupération des dernières positions GPS
            $dernieresPositions = GpsPosition::where('passage_id', $passage->id)
                ->orderBy('created_at', 'desc')
                ->take(3)
                ->get();

            // 2. Balise inactive (> 30 min sans nouvelle position)
            $dernierePosition = $dernieresPositions->first();
            $tempsDepuisDerniereAction = $dernierePosition 
                ? $maintenant->diffInMinutes($dernierePosition->created_at) 
                : $maintenant->diffInMinutes($heureEntree);

            if ($tempsDepuisDerniereAction >= 30) {
                $this->creerAlerteSiInexistante(
                    $passage->id,
                    'balise_inactive',
                    "La balise GPS du camion $camionImmat est inactive depuis plus de 30 minutes."
                );
            }

            // 3. Immobilité prolongée (3 dernières positions à vitesse 0, la première > 45 min)
            if ($dernieresPositions->count() === 3) {
                $toutesA0 = $dernieresPositions->every(function ($pos) {
                    return $pos->vitesse == 0;
                });

                if ($toutesA0) {
                    $plusAncienneDes3 = $dernieresPositions->last(); // Car on a commandé par desc
                    if ($maintenant->diffInMinutes($plusAncienneDes3->created_at) >= 45) {
                        $this->creerAlerteSiInexistante(
                            $passage->id,
                            'immobilite_prolongee',
                            "Le camion $camionImmat est immobile depuis plus de 45 minutes."
                        );
                    }
                }
            }
        }

        $this->info('Vérification des alertes terminée.');
    }

    private function creerAlerteSiInexistante($passageId, $typeAlerte, $message)
    {
        $existe = Alerte::where('passage_id', $passageId)
            ->where('type_alerte', $typeAlerte)
            ->where('statut', 'non_lue') // On ne recrée pas si une alerte non lue existe déjà
            ->exists();

        if (!$existe) {
            Alerte::create([
                'passage_id' => $passageId,
                'type_alerte' => $typeAlerte,
                'message' => $message,
                'statut' => 'non_lue'
            ]);
            $this->info("Alerte créée: $typeAlerte pour le passage $passageId");
        }
    }
}
