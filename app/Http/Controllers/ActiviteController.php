<?php

namespace App\Http\Controllers;

use App\Models\AgentActivity;
use Illuminate\Http\Request;

class ActiviteController extends Controller
{
    public function index()
    {
        $activites = AgentActivity::with('user')
            ->orderBy('session_debut', 'desc')
            ->get();

        return view('admin.activites', compact('activites'));
    }
}
