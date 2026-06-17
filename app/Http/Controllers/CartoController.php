<?php

namespace App\Http\Controllers;

use App\Models\Passage;
use App\Models\GpsPosition;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CartoController extends Controller
{
    public function index()
    {
        return view('admin.cartographie');
    }

    public function getPositions()
    {
        $passages = Passage::with('camion')->whereNull('heure_sortie')->get();
        $positions = [];

        foreach ($passages as $passage) {
            $pos = GpsPosition::where('passage_id', $passage->id)->latest()->first();
            
            if (!$pos || rand(0, 10) > 7) { 
                $lat = 6.3540 + (mt_rand() / mt_getrandmax()) * (6.3570 - 6.3540);
                $lng = 2.4230 + (mt_rand() / mt_getrandmax()) * (2.4270 - 2.4230);
                $vitesse = rand(0, 40);
                
                $zone = 'En transit';
                if ($this->distance($lat, $lng, 6.3558, 2.4251) < 0.0005) $zone = 'Scanner';
                elseif ($this->distance($lat, $lng, 6.3545, 2.4260) < 0.0005) $zone = 'Pesage';
                elseif ($this->distance($lat, $lng, 6.3562, 2.4235) < 0.0005) $zone = 'Terminal';

                $pos = GpsPosition::create([
                    'passage_id' => $passage->id,
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'vitesse' => $vitesse,
                    'current_zone' => $zone
                ]);

                // Vérification Geofencing
                $centreLat = 6.3554;
                $centreLng = 2.4247;
                $rayonMax = 0.003; // env 300 mètres
                
                if ($this->distance($lat, $lng, $centreLat, $centreLng) > $rayonMax) {
                    $recentAlert = \App\Models\Alerte::where('passage_id', $passage->id)
                        ->where('type_alerte', 'Geofencing')
                        ->where('statut', 'Non lue')
                        ->first();
                        
                    if (!$recentAlert) {
                        \App\Models\Alerte::create([
                            'passage_id' => $passage->id,
                            'type_alerte' => 'Geofencing',
                            'message' => 'Le camion ' . ($passage->camion->immatriculation ?? 'Inconnu') . ' est sorti du périmètre autorisé.',
                            'statut' => 'Non lue',
                        ]);
                    }
                }
            }

            $entree = Carbon::parse($passage->heure_entree);
            $sejour_heures = floor($entree->diffInMinutes(Carbon::now()) / 60);

            $color = '#27AE60'; // Vert
            if ($sejour_heures >= 24) {
                $color = '#C0392B'; // Rouge
            } elseif ($pos->vitesse == 0 && Carbon::parse($pos->created_at)->diffInMinutes(Carbon::now()) > 45) {
                $color = '#E67E22'; // Orange
            }

            $positions[] = [
                'immatriculation' => $passage->camion->immatriculation,
                'lat' => $pos->latitude,
                'lng' => $pos->longitude,
                'vitesse' => $pos->vitesse,
                'zone' => $pos->current_zone,
                'color' => $color,
                'sejour_heures' => $sejour_heures
            ];
        }

        return response()->json($positions);
    }

    private function distance($lat1, $lon1, $lat2, $lon2) {
        return sqrt(pow($lat1 - $lat2, 2) + pow($lon1 - $lon2, 2));
    }
}
