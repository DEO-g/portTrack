<x-app-layout>
<section class="w-full max-w-3xl">
    <h1 class="text-3xl font-bold text-white text-center mb-8 drop-shadow-lg">Enregistrer une entrée</h1>

    @if ($errors->any())
        <ul class="mb-6 bg-red-600/80 border border-red-400 text-white px-4 py-3 rounded-xl list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('entree.store') }}" method="POST" class="bg-black/55 backdrop-blur-md border border-white/20 rounded-2xl p-8 space-y-6">
        @csrf

        <fieldset class="space-y-4">
            <legend class="text-xl font-semibold text-white border-b border-white/30 pb-2 w-full mb-2">Chauffeur & camion</legend>

            <label class="block">
                <span class="text-lg font-medium text-white">Nom du chauffeur</span>
                <input type="text" name="nom" value="{{ old('nom') }}" required
                       class="mt-1 w-full px-4 py-3 text-lg rounded-xl bg-black/40 border border-white/30 text-white focus:ring-2 focus:ring-blue-400">
            </label>

            <label class="block">
                <span class="text-lg font-medium text-white">Numéro de téléphone</span>
                <input type="text" name="telephone" value="{{ old('telephone') }}" required
                       class="mt-1 w-full px-4 py-3 text-lg rounded-xl bg-black/40 border border-white/30 text-white focus:ring-2 focus:ring-blue-400">
            </label>

            <label class="block">
                <span class="text-lg font-medium text-white">Plaque d'immatriculation</span>
                <input type="text" name="immatriculation" value="{{ old('immatriculation') }}" required
                       class="mt-1 w-full px-4 py-3 text-lg rounded-xl bg-black/40 border border-white/30 text-white uppercase focus:ring-2 focus:ring-blue-400">
            </label>

            <label class="block">
                <span class="text-lg font-medium text-white">Motif d'entrée</span>
                <select name="motif" required class="mt-1 w-full px-4 py-3 text-lg rounded-xl bg-black/40 border border-white/30 text-white focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Choisir --</option>
                    <option value="Chargement" {{ old('motif') == 'Chargement' ? 'selected' : '' }}>Chargement</option>
                    <option value="Déchargement" {{ old('motif') == 'Déchargement' ? 'selected' : '' }}>Déchargement</option>
                    <option value="Livraison" {{ old('motif') == 'Livraison' ? 'selected' : '' }}>Livraison</option>
                    <option value="Transit" {{ old('motif') == 'Transit' ? 'selected' : '' }}>Transit</option>
                    <option value="Autre" {{ old('motif') == 'Autre' ? 'selected' : '' }}>Autre</option>
                </select>
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label class="block">
                    <span class="text-lg font-medium text-white">Date</span>
                    <input type="date" name="date_entree" value="{{ old('date_entree', date('Y-m-d')) }}" required
                           class="mt-1 w-full px-4 py-3 text-lg rounded-xl bg-black/40 border border-white/30 text-white focus:ring-2 focus:ring-blue-400" style="color-scheme:dark;">
                </label>
                <label class="block">
                    <span class="text-lg font-medium text-white">Heure</span>
                    <input type="time" name="heure_entree" value="{{ old('heure_entree', date('H:i')) }}" required
                           class="mt-1 w-full px-4 py-3 text-lg rounded-xl bg-black/40 border border-white/30 text-white focus:ring-2 focus:ring-blue-400" style="color-scheme:dark;">
                </label>
            </div>
        </fieldset>

        <input type="hidden" name="prenom" value="">

        <button type="submit" class="w-full py-4 text-xl font-bold text-white rounded-xl bg-blue-600 hover:bg-blue-500 border border-blue-400 shadow-lg transition">
            Enregistrer
        </button>
    </form>
</section>
</x-app-layout>
