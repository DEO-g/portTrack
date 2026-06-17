<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        // On récupère tous les utilisateurs sauf les admins (ou tous, à voir, mais la consigne dit "comptes d'agents")
        // On inclut les supprimés (soft deletes) si on veut pouvoir les réactiver ? Non, "supprimé = invisible". 
        // Mais l'admin doit voir les agents pour gérer leur compte. On va lister ceux qui n'ont pas de deleted_at
        $agents = User::where(function ($q) {
            $q->where('role', 'agent')
              ->orWhereJsonContains('roles', 'agent');
        })->get();

        $allRoles = ['enregister entrer', 'enregistrer sortir', 'voir dashbord', 'voir compte', 'voir activictés', 'voir cartographie'];

        return view('admin.comptes', compact('agents', 'allRoles'));
    }

    public function updateStatus(Request $request, $id)
    {
        $user = User::withTrashed()->findOrFail($id);
        
        if ($request->action === 'activer') {
            $user->is_active = true;
            $user->restore(); // S'il était supprimé, on le restaure (invisible -> visible)
        } elseif ($request->action === 'desactiver') {
            $user->is_active = false;
        } elseif ($request->action === 'supprimer') {
            $user->delete();
        }

        $user->save();

        return back()->with('success', 'Statut du compte mis à jour.');
    }

    public function updateRoles(Request $request, User $user)
    {
        $roles = $request->input('roles', []);
        $user->roles = $roles;
        $user->save();

        return back()->with('success', 'Rôles mis à jour avec succès.');
    }
}
