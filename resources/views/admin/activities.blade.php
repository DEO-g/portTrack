<x-app-layout>
<section class="w-full max-w-6xl text-white space-y-8">
    <h1 class="text-3xl font-bold text-center drop-shadow-lg">Voir les activités</h1>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <article class="bg-blue-600/80 rounded-xl p-5 border border-blue-400">
            <p class="text-blue-100 text-sm">Camions dans le port</p>
            <p class="text-4xl font-bold mt-1">{{ $camionsPresents }}</p>
        </article>
        <article class="bg-green-600/80 rounded-xl p-5 border border-green-400">
            <p class="text-green-100 text-sm">Entrées aujourd'hui</p>
            <p class="text-4xl font-bold mt-1">{{ $entreesAujourdhui }}</p>
        </article>
        <article class="bg-red-600/80 rounded-xl p-5 border border-red-400">
            <p class="text-red-100 text-sm">Sorties aujourd'hui</p>
            <p class="text-4xl font-bold mt-1">{{ $sortiesAujourdhui }}</p>
        </article>
    </div>

    <section class="bg-black/50 backdrop-blur-md rounded-xl border border-white/20 p-6">
        <h2 class="text-xl font-semibold mb-4">Agents connectés (sessions actives)</h2>
        @forelse($sessionsActives as $session)
            <article class="border-b border-white/10 py-3 last:border-0">
                <p class="font-semibold">{{ $session['user']->name }}</p>
                <p class="text-sm text-gray-300">Dernière activité : {{ $session['connecte_depuis']->format('d/m/Y H:i') }}</p>
            </article>
        @empty
            <p class="text-gray-400">Aucun agent connecté récemment.</p>
        @endforelse
    </section>

    <section class="bg-black/50 backdrop-blur-md rounded-xl border border-white/20 p-6">
        <h2 class="text-xl font-semibold mb-4">Enregistrements par agent (aujourd'hui)</h2>
        @forelse($agentsActivites as $item)
            <article class="border-b border-white/10 py-4 last:border-0">
                <p class="font-semibold text-lg">{{ $item['agent']->name }}</p>
                <p class="text-sm text-gray-300">
                    Dernier enregistrement :
                    {{ $item['derniere_activite'] ? $item['derniere_activite']->format('d/m/Y H:i') : '—' }}
                </p>
                <p class="text-sm mt-2 text-blue-200">
                    Matricules enregistrés :
                    @if($item['immatriculations']->isNotEmpty())
                        {{ $item['immatriculations']->join(', ') }}
                    @else
                        Aucun
                    @endif
                </p>
            </article>
        @empty
            <p class="text-gray-400">Aucune activité agent aujourd'hui.</p>
        @endforelse
    </section>

    <section class="bg-black/50 backdrop-blur-md rounded-xl border border-white/20 overflow-hidden">
        <h2 class="text-xl font-semibold p-4 border-b border-white/10">Historique récent</h2>
        <table class="w-full text-left">
            <thead class="bg-black/60 text-sm text-gray-300">
                <tr>
                    <th class="p-3">Matricule</th>
                    <th class="p-3">Chauffeur</th>
                    <th class="p-3">Agent</th>
                    <th class="p-3">Entrée</th>
                    <th class="p-3">Sortie</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse($dernierPassages as $p)
                    <tr>
                        <td class="p-3">{{ $p->camion?->immatriculation }}</td>
                        <td class="p-3">{{ $p->camion?->chauffeur?->nom }} {{ $p->camion?->chauffeur?->prenom }}</td>
                        <td class="p-3">{{ $p->agent?->name }}</td>
                        <td class="p-3">{{ $p->heure_entree }}</td>
                        <td class="p-3">{{ $p->heure_sortie ?? 'En cours' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-gray-400">Aucun passage.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</section>
</x-app-layout>
