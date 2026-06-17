<div class="overflow-x-auto bg-black/55 backdrop-blur-md border border-white/20 rounded-2xl p-4">
    <table class="w-full text-left text-white border-collapse">
        <thead>
            <tr class="border-b border-white/30 text-lg">
                <th class="p-3">Chauffeur</th>
                <th class="p-3">Téléphone</th>
                <th class="p-3">Matricule</th>
                <th class="p-3">Motif</th>
                <th class="p-3">Date d'entrée</th>
                <th class="p-3">Heure d'entrée</th>
                <th class="p-3">Séjour</th>
                @if(isset($isSortie) && $isSortie)
                <th class="p-3">Action</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($passages as $p)
                <tr id="passage-row-{{ $p->id }}" class="border-b border-white/10 hover:bg-white/5 transition {{ $p->depasse_24h ? 'bg-red-900/60' : '' }}">
                    <td class="p-3">{{ $p->camion->chauffeur->nom ?? '-' }}</td>
                    <td class="p-3">{{ $p->camion->chauffeur->telephone ?? '-' }}</td>
                    <td class="p-3 font-mono font-bold uppercase">{{ $p->camion->immatriculation }}</td>
                    <td class="p-3">{{ $p->motif }}</td>
                    <td class="p-3">{{ \Carbon\Carbon::parse($p->heure_entree)->format('d/m/Y') }}</td>
                    <td class="p-3">{{ \Carbon\Carbon::parse($p->heure_entree)->format('H:i') }}</td>
                    <td class="p-3 font-semibold {{ $p->depasse_24h ? 'text-red-300' : 'text-blue-300' }}">
                        {{ $p->sejour_heures }}h {{ $p->sejour_restant_min }}m
                    </td>
                    @if(isset($isSortie) && $isSortie)
                    <td class="p-3">
                        <button type="button" @click="$dispatch('open-sortie-modal', { id: {{ $p->id }}, matricule: '{{ $p->camion->immatriculation }}', motif: '{{ $p->motif }}', nom: '{{ addslashes($p->camion->chauffeur->nom ?? '') }}' })"
                                class="bg-red-600 hover:bg-red-500 text-white px-4 py-2 rounded shadow transition">
                            Valider Sortie
                        </button>
                    </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="p-6 text-center text-gray-400">Aucun camion présent actuellement.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
