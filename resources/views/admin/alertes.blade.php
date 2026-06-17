<x-app-layout>
<div class="w-full max-w-7xl px-4 relative z-10 text-white flex flex-col items-center pb-24">

    <h2 class="text-4xl font-bold mb-12 text-center drop-shadow-xl text-white w-full">🚨 Gestion des Alertes</h2>

    {{-- ================= COMPTEURS (Style Cards) ================= --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 w-full mb-12">
        <div class="bg-gray-800/80 backdrop-blur-md border border-gray-600 rounded-xl p-6 shadow-xl text-center">
            <h3 class="text-xl font-semibold text-gray-300">Total Alertes</h3>
            <p class="text-4xl font-bold text-blue-400 mt-2">{{ $totalAlertes }}</p>
        </div>
        <div class="bg-gray-800/80 backdrop-blur-md border border-gray-600 rounded-xl p-6 shadow-xl text-center">
            <h3 class="text-xl font-semibold text-gray-300">Séjours Dépassés</h3>
            <p class="text-4xl font-bold text-red-500 mt-2">{{ $sejoursDepasses }}</p>
        </div>
        <div class="bg-gray-800/80 backdrop-blur-md border border-gray-600 rounded-xl p-6 shadow-xl text-center">
            <h3 class="text-xl font-semibold text-gray-300">Balises Inactives</h3>
            <p class="text-4xl font-bold text-orange-400 mt-2">{{ $balisesInactives }}</p>
        </div>
        <div class="bg-gray-800/80 backdrop-blur-md border border-gray-600 rounded-xl p-6 shadow-xl text-center">
            <h3 class="text-xl font-semibold text-gray-300">Déviations Trajet</h3>
            <p class="text-4xl font-bold text-yellow-400 mt-2">{{ $deviations }}</p>
        </div>
    </div>

    {{-- ================= TABLEAU DES ALERTES ================= --}}
    <div class="w-full bg-gray-900/80 backdrop-blur-md border border-gray-600 rounded-2xl shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-gray-700 bg-gray-800/50">
            <h3 class="text-2xl font-semibold text-white">Liste des Alertes</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-800/90 text-gray-300 border-b border-gray-700">
                        <th class="px-6 py-4 font-semibold">Date/Heure</th>
                        <th class="px-6 py-4 font-semibold">Type</th>
                        <th class="px-6 py-4 font-semibold">Camion</th>
                        <th class="px-6 py-4 font-semibold">Message</th>
                        <th class="px-6 py-4 font-semibold text-center">Statut</th>
                        <th class="px-6 py-4 font-semibold text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alertes as $alerte)
                        {{-- Equivaut au "table-warning" de Bootstrap --}}
                        <tr id="alerte-row-{{ $alerte->id }}" class="border-b border-gray-700 hover:bg-gray-700/50 transition {{ $alerte->statut === 'non_lue' ? 'bg-yellow-900/40' : 'bg-transparent' }}">
                            <td class="px-6 py-4 whitespace-nowrap text-gray-300">
                                {{ \Carbon\Carbon::parse($alerte->created_at)->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                @switch($alerte->type_alerte)
                                    @case('sejour_depasse')
                                        <span class="px-3 py-1 bg-red-600 text-white rounded-full text-xs font-bold uppercase">Séjour Dépassé</span>
                                        @break
                                    @case('balise_inactive')
                                        <span class="px-3 py-1 bg-orange-600 text-white rounded-full text-xs font-bold uppercase">Balise Inactive</span>
                                        @break
                                    @case('immobilite_prolongee')
                                        <span class="px-3 py-1 bg-orange-400 text-white rounded-full text-xs font-bold uppercase">Immobilité</span>
                                        @break
                                    @case('deviation_trajet')
                                        <span class="px-3 py-1 bg-yellow-600 text-white rounded-full text-xs font-bold uppercase">Déviation</span>
                                        @break
                                @endswitch
                            </td>
                            <td class="px-6 py-4 font-semibold text-white">
                                {{ $alerte->passage->camion->immatriculation ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 text-gray-300">
                                {{ $alerte->message }}
                            </td>
                            <td class="px-6 py-4 text-center" id="alerte-status-{{ $alerte->id }}">
                                @if($alerte->statut === 'non_lue')
                                    <span class="text-red-400 font-bold">Non lue</span>
                                @else
                                    <span class="text-green-400">Lue</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($alerte->statut === 'non_lue')
                                    <button onclick="marquerLue({{ $alerte->id }})" id="btn-lire-{{ $alerte->id }}" class="bg-blue-600 hover:bg-blue-500 text-white text-sm px-4 py-2 rounded-lg transition font-medium shadow">
                                        Marquer comme lue
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                Aucune alerte enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function marquerLue(alerteId) {
    if (!confirm('Voulez-vous vraiment marquer cette alerte comme lue ?')) return;

    fetch(`/alertes/${alerteId}/lire`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mettre à jour la ligne
            const row = document.getElementById(`alerte-row-${alerteId}`);
            row.classList.remove('bg-yellow-900/40');
            row.classList.add('bg-transparent');

            // Mettre à jour le texte de statut
            const statusCell = document.getElementById(`alerte-status-${alerteId}`);
            statusCell.innerHTML = '<span class="text-green-400">Lue</span>';

            // Cacher le bouton
            const btn = document.getElementById(`btn-lire-${alerteId}`);
            if (btn) btn.style.display = 'none';

            // Forcer le rafraîchissement du badge
            if (typeof fetchAlertesCount === 'function') {
                fetchAlertesCount();
            }
        }
    })
    .catch(err => {
        console.error('Erreur:', err);
        alert('Une erreur est survenue.');
    });
}
</script>
</x-app-layout>
