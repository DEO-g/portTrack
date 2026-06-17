<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BalisesGpsSeeder extends Seeder
{
    public function run()
    {
        for ($i = 6; $i <= 30; $i++) {
            $imei = 'GPS-10' . str_pad($i, 2, '0', STR_PAD_LEFT);
            // On utilise insertOrIgnore au cas où
            DB::table('balises_gps')->insertOrIgnore([
                'imei' => $imei,
                'statut' => 'disponible',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
