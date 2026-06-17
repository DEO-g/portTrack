<x-app-layout>
<section class="w-full max-w-6xl flex flex-col items-center gap-8" x-data="{ q: '' }">

    @if (session('success'))
        <p class="w-full max-w-3xl text-center bg-green-600/90 border border-green-400 text-white px-6 py-3 rounded-xl">
            {{ session('success') }}
        </p>
    @endif

    {{-- Barre de recherche centrée en haut --}}
    <section class="w-full max-w-3xl">
        <label class="sr-only">Rechercher un camion</label>
        <div class="relative">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </span>
            <input x-model="q" type="search" placeholder="Rechercher un camion dans le port..."
                   class="w-full pl-14 pr-4 py-4 text-lg rounded-xl bg-black/50 border border-white/30 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>
        <p class="text-sm text-gray-300 mt-2 text-center">Liste en lecture seule — utilisez « Sortie de camions » pour enregistrer une sortie.</p>
    </section>

    {{-- Liste des camions (non cliquable) --}}
    <section class="w-full max-w-5xl bg-black/50 backdrop-blur-md rounded-xl border border-white/20 overflow-hidden" x-show="q.trim() !== ''" x-cloak>
        <table class="w-full text-left text-white">
            <thead class="bg-black/60 text-sm uppercase tracking-wide text-gray-300">
                <tr>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Téléphone</th>
                    <th class="px-4 py-3">Matricule</th>
                    <th class="px-4 py-3">Date & heure</th>
                    <th class="px-4 py-3">Motif</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse($camionsPresents as $passage)
                    @php
                        $haystack = strtolower(
                            ($passage->camion->chauffeur->nom ?? '') . ' ' .
                            ($passage->camion->chauffeur->prenom ?? '') . ' ' .
                            ($passage->camion->chauffeur->telephone ?? '') . ' ' .
                            ($passage->camion->immatriculation ?? '') . ' ' .
                            ($passage->motif ?? '')
                        );
                    @endphp
                    <tr class="select-none cursor-default" x-show="q.trim() !== '' && '{{ $haystack }}'.includes(q.toLowerCase().trim())" x-cloak>
                        <td class="px-4 py-3 font-medium">{{ $passage->camion->chauffeur->nom }} {{ $passage->camion->chauffeur->prenom }}</td>
                        <td class="px-4 py-3">{{ $passage->camion->chauffeur->telephone }}</td>
                        <td class="px-4 py-3 text-blue-300 font-semibold">{{ $passage->camion->immatriculation }}</td>
                        <td class="px-4 py-3">{{ $passage->heure_entree?->format('d/m/Y H:i') ?? $passage->heure_entree }}</td>
                        <td class="px-4 py-3">{{ $passage->motif }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-gray-400 text-lg">Aucun camion présent dans le port.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    {{-- Deux boutons au centre --}}
    <section class="flex flex-col sm:flex-row gap-6 w-full max-w-2xl justify-center mt-4">
        <a href="{{ route('entree.create') }}"
           class="flex-1 text-center py-6 px-8 rounded-2xl text-xl font-bold text-white shadow-xl border-2 border-blue-400 bg-blue-600 hover:bg-blue-500 transition transform hover:-translate-y-0.5">
            Entrée de camions
        </a>
        <a href="{{ route('sortie.index') }}"
           class="flex-1 text-center py-6 px-8 rounded-2xl text-xl font-bold text-white shadow-xl border-2 border-red-400 bg-red-600 hover:bg-red-500 transition transform hover:-translate-y-0.5">
            Sortie de camions
        </a>
    </section>

</section>
</x-app-layout>
