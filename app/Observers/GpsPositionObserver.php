<?php

namespace App\Observers;

use App\Models\Alerte;
use App\Models\GpsPosition;
use Illuminate\Support\Facades\Log;

class GpsPositionObserver
{
    /**
     * Handle the GpsPosition "created" event.
     */
    public function created(GpsPosition $gpsPosition): void
    {
        // Simulation de 3 polygones simplifiés (boundingBoxes)
        // Format: [minLat, maxLat, minLng, maxLng]
        $zones = [
            'Zone Scanner' => [6.3400, 6.3500, 2.4200, 2.4300],
            'Zone Pesage'  => [6.3501, 6.3600, 2.4200, 2.4300],
            'Terminal'     => [6.3400, 6.3600, 2.4301, 2.4500],
        ];

        $lat = $gpsPosition->latitude;
        $lng = $gpsPosition->longitude;
        $inZone = false;

        foreach ($zones as $nom => $bbox) {
            if ($lat >= $bbox[0] && $lat <= $bbox[1] && $lng >= $bbox[2] && $lng <= $bbox[3]) {
                $inZone = true;
                break;
            }
        }

        if (!$inZone) {
            $passage = $gpsPosition->passage;
            $camionImmat = $passage->camion->immatriculation ?? 'Inconnu';
            $chauffeur = $passage->camion->chauffeur;

            // Enregistrer l'alerte
            Alerte::create([
                'passage_id' => $passage->id,
                'type_alerte' => 'deviation_trajet',
                'message' => "Le camion $camionImmat est hors des zones autorisées.",
                'statut' => 'non_lue'
            ]);

            // Simuler l'envoi du SMS
            if ($chauffeur) {
                $now = now()->format('Y-m-d H:i:s');
                $nom = $chauffeur->nom . ' ' . $chauffeur->prenom;
                $tel = $chauffeur->telephone;
                $messageSms = "[$now] SMS → chauffeur $nom (tel: $tel) : \"Votre camion $camionImmat a quitté la zone autorisée du Port de Cotonou.\"\n";
                
                // Ecrire dans storage/logs/sms_simules.log
                file_put_contents(storage_path('logs/sms_simules.log'), $messageSms, FILE_APPEND);
            }
        }
    }
}
