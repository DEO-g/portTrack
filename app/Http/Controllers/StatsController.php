<?php

namespace App\Http\Controllers;

use App\Models\Passage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function flux()
    {
        $data = Passage::select(DB::raw('DATE(heure_entree) as date'), DB::raw('count(*) as total'))
            ->where('heure_entree', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();
        return response()->json($data);
    }

    public function motifs()
    {
        $data = Passage::select('motif', DB::raw('count(*) as total'))
            ->groupBy('motif')
            ->get();
        return response()->json($data);
    }

    public function sejour()
    {
        $data = Passage::select(DB::raw('DATE(heure_entree) as date'), DB::raw('AVG(duree_minutes) as moy'))
            ->whereNotNull('duree_minutes')
            ->where('heure_entree', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();
        return response()->json($data);
    }
}
