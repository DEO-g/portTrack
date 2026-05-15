<x-app-layout>
<section class="w-full max-w-6xl" x-data="sortieCamion()">
    <h1 class="text-3xl font-bold text-white text-center mb-6 drop-shadow-lg">Sortie de camions</h1>
    <p class="text-center text-gray-300 mb-6">Cliquez sur une ligne pour enregistrer la sortie.</p>

    @if ($errors->any())
        <ul class="mb-6 bg-red-600/80 text-white px-4 py-3 rounded-xl list-disc list-inside">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif

    <div class="mb-6">
        <input x-model="searchQuery" type="search" placeholder="Rechercher par nom, téléphone ou matricule..."
               class="w-full px-4 py-3 text-lg rounded-xl bg-black/50 border border-white/30 text-white placeholder-gray-400 focus:ring-2 focus:ring-red-400">
    </div>

    <table class="w-full bg-black/50 backdrop-blur-md rounded-xl border border-white/20 text-white overflow-hidden">
        <thead class="bg-black/70 text-sm uppercase text-gray-300">
            <tr>
                <th class="px-4 py-3 text-left">Nom</th>
                <th class="px-4 py-3 text-left">Téléphone</th>
                <th class="px-4 py-3 text-left">Matricule</th>
                <th class="px-4 py-3 text-left">Date & heure entrée</th>
                <th class="px-4 py-3 text-left">Motif</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/10">
            @forelse($passagesEnCours as $passage)
                @php $s = strtolower($passage->camion->immatriculation.' '.$passage->camion->chauffeur->nom.' '.$passage->camion->chauffeur->prenom.' '.$passage->camion->chauffeur->telephone); @endphp
                <tr class="cursor-pointer hover:bg-red-900/40 transition"
                    x-show="searchQuery.trim()==='' || '{{ $s }}'.includes(searchQuery.toLowerCase().trim())"
                    @click="openModal({{ $passage->id }}, '{{ $passage->camion->immatriculation }}', '{{ addslashes($passage->camion->chauffeur->nom.' '.$passage->camion->chauffeur->prenom) }}')">
                    <td class="px-4 py-3 font-medium">{{ $passage->camion->chauffeur->nom }} {{ $passage->camion->chauffeur->prenom }}</td>
                    <td class="px-4 py-3">{{ $passage->camion->chauffeur->telephone }}</td>
                    <td class="px-4 py-3 text-blue-300 font-semibold">{{ $passage->camion->immatriculation }}</td>
                    <td class="px-4 py-3">{{ $passage->heure_entree }}</td>
                    <td class="px-4 py-3">{{ $passage->motif }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400">Aucun camion à sortir.</td></tr>
            @endforelse
        </tbody>
    </table>

    <template x-teleport="body">
        <div x-show="isModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-black/70" @click="closeModal()"></div>
            <div class="relative bg-slate-900 border border-white/20 rounded-2xl shadow-2xl w-full max-w-md p-6 text-white">
                <h2 class="text-xl font-bold mb-2">Sortie du camion</h2>
                <p class="text-blue-300 font-semibold" x-text="selectedImmatriculation"></p>
                <p class="text-gray-300 mb-6" x-text="selectedChauffeur"></p>
                <form :action="`/sortie/${selectedPassageId}`" method="POST" class="space-y-4">
                    @csrf
                    <label class="block">
                        <span class="text-white font-medium">Date de sortie</span>
                        <input type="date" name="date_sortie" value="{{ date('Y-m-d') }}" required
                               class="mt-1 w-full px-4 py-3 rounded-xl bg-black/40 border border-white/30 text-white" style="color-scheme:dark;">
                    </label>
                    <label class="block">
                        <span class="text-white font-medium">Heure de sortie</span>
                        <input type="time" name="heure_sortie" value="{{ date('H:i') }}" required
                               class="mt-1 w-full px-4 py-3 rounded-xl bg-black/40 border border-white/30 text-white" style="color-scheme:dark;">
                    </label>
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="closeModal()" class="flex-1 py-3 rounded-xl bg-gray-700 hover:bg-gray-600">Annuler</button>
                        <button type="submit" class="flex-1 py-3 rounded-xl bg-red-600 hover:bg-red-500 font-bold">Valider sortie</button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</section>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('sortieCamion', () => ({
        searchQuery: '',
        isModalOpen: false,
        selectedPassageId: null,
        selectedImmatriculation: '',
        selectedChauffeur: '',
        openModal(id, immat, chauffeur) {
            this.selectedPassageId = id;
            this.selectedImmatriculation = immat;
            this.selectedChauffeur = chauffeur;
            this.isModalOpen = true;
            document.body.classList.add('overflow-hidden');
        },
        closeModal() {
            this.isModalOpen = false;
            document.body.classList.remove('overflow-hidden');
        }
    }));
});
</script>
</x-app-layout>

