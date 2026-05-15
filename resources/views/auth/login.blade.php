<x-guest-layout>
    <div class="fixed top-0 left-0 z-40 px-6 py-4">
        <div class="flex items-center gap-2">
            <div class="w-9 h-9 rounded-lg flex items-center justify-center" style="background:#1F3864;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M12 2L4 7v10l8 5 8-5V7l-8-5z"/></svg>
            </div>
            <span class="text-xl font-bold" style="color:#1F3864;">Port<span style="color:#2E75B6;">Track</span></span>
        </div>
    </div>

    <div class="min-h-screen flex items-center justify-center px-4 pt-16 pb-8">
        <div class="w-full max-w-[400px] bg-white rounded-lg shadow-lg px-8 py-8 border border-gray-200">
            <h1 class="text-3xl font-semibold text-gray-900">Connexion</h1>
            <p class="mt-1 text-sm text-gray-600">Accédez à votre espace PortTrack</p>

            <x-auth-session-status class="mt-4 text-sm text-green-700" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Adresse e-mail"
                           required autofocus autocomplete="username"
                           class="w-full h-12 px-3 border border-gray-300 rounded text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#0a66c2]">
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm text-red-600" />
                </div>

                <div class="relative">
                    <input type="password" name="password" id="password" placeholder="Mot de passe"
                           required autocomplete="current-password"
                           class="w-full h-12 px-3 pr-16 border border-gray-300 rounded text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#0a66c2]">
                    <button type="button" id="toggle-password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-sm font-semibold text-[#0a66c2] hover:underline">
                        afficher
                    </button>
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm text-red-600" />
                </div>

                <div>
                    <select name="role" required class="w-full h-12 px-3 border border-gray-300 rounded bg-white focus:outline-none focus:ring-2 focus:ring-[#0a66c2]">
                        <option value="" disabled {{ old('role') ? '' : 'selected' }}>Sélectionner votre rôle</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                        <option value="agent" {{ old('role') == 'agent' ? 'selected' : '' }}>Agent de sécurité</option>
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-1 text-sm text-red-600" />
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm font-semibold text-[#0a66c2] hover:underline">
                        Mot de passe oublié ?
                    </a>
                @endif

                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" name="remember" class="rounded">
                    Se souvenir de moi
                </label>

                <button type="submit" class="w-full h-12 rounded-full text-white font-semibold hover:opacity-90" style="background:#0a66c2;">
                    Se connecter
                </button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('toggle-password')?.addEventListener('click', function () {
            const i = document.getElementById('password');
            const h = i.type === 'password';
            i.type = h ? 'text' : 'password';
            this.textContent = h ? 'masquer' : 'afficher';
        });
    </script>
</x-guest-layout>
