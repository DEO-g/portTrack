@php
    $portBg = asset('images/port-autonome-cotonou.jpg.jpg');
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PortTrack</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        .port-bg {
            background-image: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('{{ $portBg }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
    </style>
</head>
<body class="port-bg min-h-screen font-sans antialiased text-white flex flex-col"
      x-data="{ menuOpen: false }"
      :class="{ 'overflow-hidden': menuOpen }">

    {{-- En-tête : hamburger à gauche --}}
    <header class="fixed top-0 left-0 right-0 z-50 h-16 flex items-center px-4 bg-black/50 backdrop-blur-md border-b border-white/10">
        <button type="button" @click="menuOpen = !menuOpen"
                class="w-11 h-11 flex items-center justify-center rounded-lg hover:bg-white/10 transition"
                aria-label="Menu">
            <svg x-show="!menuOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg x-show="menuOpen" x-cloak class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <span class="ml-3 text-xl font-bold tracking-wide">PortTrack</span>
    </header>

    {{-- Overlay --}}
    <div x-show="menuOpen" x-cloak @click="menuOpen = false"
         class="fixed inset-0 bg-black/60 z-40" x-transition.opacity></div>

    {{-- Menu hamburger : Accueil, Voir activités (admin), Graphe --}}
    <aside x-show="menuOpen" x-cloak
           x-transition:enter="transition ease-out duration-300 transform"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200 transform"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full"
           class="fixed inset-y-0 left-0 w-72 bg-slate-900/95 backdrop-blur-xl z-50 shadow-2xl border-r border-white/10 flex flex-col"
           @keydown.escape.window="menuOpen = false">
        <div class="pt-20 px-6 pb-6 flex flex-col gap-2 flex-1">
            <a href="{{ route('dashboard') }}" @click="menuOpen = false"
               class="text-lg font-semibold py-3 px-4 rounded-lg hover:bg-white/10 {{ request()->routeIs('dashboard') ? 'bg-blue-600/40' : '' }}">
                Accueil
            </a>
            @if(auth()->user()->hasPermission('voir dashbord'))
            <a href="{{ route('admin.dashboard') }}" @click="menuOpen = false"
               class="text-lg font-semibold py-3 px-4 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600/40' : '' }}">
                Dashboard
            </a>
            @endif
            @if(auth()->user()->hasPermission('voir activictés'))
            <a href="{{ route('admin.activities') }}" @click="menuOpen = false"
               class="text-lg font-semibold py-3 px-4 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.activities') ? 'bg-blue-600/40' : '' }}">
                Voir activités
            </a>
            @endif
            @if(auth()->user()->hasPermission('voir cartographie'))
            <a href="{{ route('admin.cartographie') }}" @click="menuOpen = false"
               class="text-lg font-semibold py-3 px-4 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.cartographie') ? 'bg-blue-600/40' : '' }}">
                Cartographie & Stats
            </a>
            @endif
            @if(auth()->user()->hasPermission('voir compte'))
            <a href="{{ route('admin.comptes') }}" @click="menuOpen = false"
               class="text-lg font-semibold py-3 px-4 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.comptes') ? 'bg-blue-600/40' : '' }}">
                Compte
            </a>
            @endif
        </div>
        <div class="px-6 py-4 border-t border-white/10">
            <p class="text-sm text-gray-400">{{ auth()->user()->name }}</p>
            <p class="text-xs text-gray-500 mb-3">{{ auth()->user()->isAdmin() ? 'Administrateur' : 'Agent de sécurité' }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-2 text-sm text-red-300 hover:text-red-100 border border-red-500/40 rounded-lg hover:bg-red-900/30 transition">
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 w-full pt-20 pb-16 px-4 flex flex-col items-center">
        {{ $slot }}
    </main>

    <footer class="fixed bottom-0 left-0 right-0 py-3 text-center text-sm text-white/80 bg-black/50 backdrop-blur-sm border-t border-white/10 z-30">
        © {{ date('Y') }} PortTrack — Port Autonome de Cotonou. Tous droits réservés.
    </footer>

    @if(auth()->check() && auth()->user()->isAdmin())
    <script>
        function fetchAlertesCount() {
            fetch('/api/alertes/count', {
                headers: { 'Accept': 'application/json' }
            })
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('badge-alertes');
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            })
            .catch(err => console.error("Erreur alertes:", err));
        }
        
        // Appel initial puis toutes les 30 secondes
        fetchAlertesCount();
        setInterval(fetchAlertesCount, 30000);
    </script>
    @endif
</body>
</html>
