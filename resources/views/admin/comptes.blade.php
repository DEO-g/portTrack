<x-app-layout>
    <section class="w-full max-w-6xl flex flex-col gap-8" x-data="{ openRoleModal: null }">
        <h1 class="text-3xl font-bold text-white text-center drop-shadow-lg">Gestion des Comptes Agents</h1>

        @if (session('success'))
            <p class="w-full text-center bg-green-600/90 border border-green-400 text-white px-6 py-3 rounded-xl">
                {{ session('success') }}
            </p>
        @endif

        <div class="bg-black/50 backdrop-blur-md rounded-xl border border-white/20 overflow-visible p-6">
            <table class="w-full text-left text-white">
                <thead class="bg-black/60 text-sm uppercase tracking-wide text-gray-300">
                    <tr>
                        <th class="px-4 py-3">Nom de l'Agent</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($agents as $agent)
                        <tr class="hover:bg-white/5 transition" x-data="{ showStatusMenu: false }">
                            <td class="px-4 py-3 font-medium text-lg">
                                {{ $agent->name }}
                                @if(!$agent->is_active)
                                    <span class="ml-2 text-xs bg-red-500/80 px-2 py-1 rounded text-white">Désactivé</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 flex justify-end gap-4 relative">
                                
                                {{-- Bouton Compte avec Dropdown --}}
                                <div class="relative">
                                    <button @click="showStatusMenu = !showStatusMenu" @click.outside="showStatusMenu = false"
                                            class="bg-green-600 hover:bg-green-500 text-white font-semibold py-2 px-6 rounded-lg transition shadow-lg">
                                        Compte
                                    </button>
                                    
                                    <div x-show="showStatusMenu" x-cloak
                                         class="absolute right-0 mt-2 w-40 bg-slate-800 rounded-lg shadow-xl border border-gray-600 z-50 overflow-hidden">
                                        <form method="POST" action="{{ route('admin.comptes.status', $agent->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            
                                            @if(!$agent->is_active)
                                                <button type="submit" name="action" value="activer" class="w-full text-left px-4 py-3 hover:bg-slate-700 text-green-400">Activer</button>
                                            @else
                                                <button type="submit" name="action" value="desactiver" class="w-full text-left px-4 py-3 hover:bg-slate-700 text-orange-400">Désactiver</button>
                                            @endif
                                            <button type="submit" name="action" value="supprimer" class="w-full text-left px-4 py-3 hover:bg-slate-700 text-red-400 border-t border-gray-700" onclick="return confirm('Supprimer ce compte (invisible) ?')">Supprimer</button>
                                        </form>
                                    </div>
                                </div>

                                {{-- Bouton Rôle --}}
                                <button @click="openRoleModal = {{ $agent->id }}"
                                        class="bg-green-600 hover:bg-green-500 text-white font-semibold py-2 px-6 rounded-lg transition shadow-lg">
                                    Rôle
                                </button>

                                {{-- Modal Rôles --}}
                                <div x-show="openRoleModal === {{ $agent->id }}" x-cloak
                                     class="fixed inset-0 flex items-center justify-center bg-black/60 z-50">
                                    <div class="bg-slate-900 border border-white/20 p-6 rounded-xl w-full max-w-sm shadow-2xl relative" @click.outside="openRoleModal = null">
                                        <h3 class="text-xl font-bold mb-4">Rôles de {{ $agent->name }}</h3>
                                        
                                        <form method="POST" action="{{ route('admin.comptes.roles', $agent->id) }}" x-data="{ changed: false }">
                                            @csrf
                                            @method('PATCH')
                                            
                                            <div class="flex flex-col gap-3 mb-6 max-h-60 overflow-y-auto">
                                                @foreach($allRoles as $role)
                                                    <label class="flex items-center gap-3 cursor-pointer p-2 hover:bg-white/5 rounded">
                                                        <input type="checkbox" name="roles[]" value="{{ $role }}" 
                                                               @change="changed = true"
                                                               class="w-5 h-5 rounded bg-gray-800 border-gray-600 text-blue-500 focus:ring-blue-500"
                                                               {{ in_array($role, $agent->roles ?? [$agent->role]) ? 'checked' : '' }}>
                                                        <span class="text-lg capitalize">{{ $role }}</span>
                                                    </label>
                                                @endforeach
                                            </div>

                                            <div class="flex gap-4">
                                                <button type="button" @click="openRoleModal = null" class="flex-1 py-2 bg-gray-600 hover:bg-gray-500 rounded-lg text-white transition">Annuler</button>
                                                <button type="submit" :disabled="!changed" 
                                                        class="flex-1 py-2 rounded-lg text-white font-bold transition disabled:opacity-50 disabled:cursor-not-allowed bg-blue-600 hover:bg-blue-500">
                                                    Modifier
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-4 py-6 text-center text-gray-400">Aucun agent trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
