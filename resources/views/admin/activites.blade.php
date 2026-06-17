<x-app-layout>
    <section class="w-full max-w-6xl">
        <h1 class="text-3xl font-bold text-white text-center mb-8 drop-shadow-lg">Suivi des activités des Agents</h1>

        <div class="overflow-x-auto bg-black/55 backdrop-blur-md border border-white/20 rounded-2xl p-4">
            <table class="w-full text-left text-white border-collapse">
                <thead>
                    <tr class="border-b border-white/30 text-lg">
                        <th class="p-3">Agent</th>
                        <th class="p-3">Date connexion</th>
                        <th class="p-3">Heure connexion</th>
                        <th class="p-3">Heure déconnexion</th>
                        <th class="p-3">Total Opérations</th>
                        <th class="p-3">Matricules traités</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activites as $act)
                        <tr class="border-b border-white/10 hover:bg-white/5 transition">
                            <td class="p-3 font-semibold">{{ $act->user->name ?? 'Inconnu' }}</td>
                            <td class="p-3">{{ \Carbon\Carbon::parse($act->session_debut)->format('d/m/Y') }}</td>
                            <td class="p-3">{{ \Carbon\Carbon::parse($act->session_debut)->format('H:i') }}</td>
                            <td class="p-3">{{ $act->session_fin ? \Carbon\Carbon::parse($act->session_fin)->format('H:i') : 'En cours' }}</td>
                            <td class="p-3 text-center font-bold text-blue-300">{{ $act->nb_operations }}</td>
                            <td class="p-3 text-sm text-gray-300">
                                @if($act->matricules_traites && count($act->matricules_traites) > 0)
                                    {{ implode(', ', $act->matricules_traites) }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-400">Aucune activité enregistrée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
