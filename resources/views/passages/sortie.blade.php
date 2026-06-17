<x-app-layout>
<section class="w-full max-w-6xl" x-data="sortieCamion()">
    <h1 class="text-3xl font-bold text-white text-center mb-6 drop-shadow-lg">Sortie de camions</h1>
    <p class="text-center text-gray-300 mb-6">Cliquez sur le bouton "Valider Sortie" pour enregistrer la sortie.</p>

    @if (session('success'))
        <div class="mb-6 bg-green-600/80 text-white px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <ul class="mb-6 bg-red-600/80 text-white px-4 py-3 rounded-xl list-disc list-inside">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif

    @include('components.liste-camions', ['isSortie' => true])

    <template x-teleport="body">
        <div x-show="isModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-black/70" @click="closeModal()"></div>
            <div class="relative bg-slate-900 border border-white/20 rounded-2xl shadow-2xl w-full max-w-md p-6 text-white" @open-sortie-modal.window="openModal($event.detail)">
                <h2 class="text-xl font-bold mb-2">Sortie du camion</h2>
                <p class="text-blue-300 font-semibold" x-text="selectedImmatriculation"></p>
                <p class="text-gray-300 mb-2" x-text="selectedChauffeur"></p>
                <p class="text-gray-400 mb-6 italic" x-text="selectedMotif"></p>
                <form :action="`/sortie/${selectedPassageId}`" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-4 opacity-75">
                        <label class="block">
                            <span class="text-white font-medium">Date (Auto)</span>
                            <input type="date" value="{{ date('Y-m-d') }}" disabled
                                   class="mt-1 w-full px-4 py-3 rounded-xl bg-black/40 border border-white/30 text-white cursor-not-allowed">
                        </label>
                        <label class="block">
                            <span class="text-white font-medium">Heure (Auto)</span>
                            <input type="time" value="{{ date('H:i') }}" disabled
                                   class="mt-1 w-full px-4 py-3 rounded-xl bg-black/40 border border-white/30 text-white cursor-not-allowed">
                        </label>
                    </div>
                    <div class="flex gap-3 pt-4">
                        <button type="button" @click="closeModal()" class="flex-1 py-3 rounded-xl bg-gray-700 hover:bg-gray-600 transition">Annuler</button>
                        <button type="submit" class="flex-1 py-3 rounded-xl bg-red-600 hover:bg-red-500 font-bold transition">Confirmer la sortie</button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</section>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('sortieCamion', () => ({
        isModalOpen: false,
        selectedPassageId: null,
        selectedImmatriculation: '',
        selectedChauffeur: '',
        selectedMotif: '',
        openModal(detail) {
            this.selectedPassageId = detail.id;
            this.selectedImmatriculation = detail.matricule;
            this.selectedChauffeur = detail.nom;
            this.selectedMotif = detail.motif;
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
