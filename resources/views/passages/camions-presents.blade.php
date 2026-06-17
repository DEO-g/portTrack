<x-app-layout>
    <section class="w-full max-w-6xl">
        <h1 class="text-3xl font-bold text-white text-center mb-8 drop-shadow-lg">Camions Présents au Port</h1>
        
        @include('components.liste-camions', ['isSortie' => false])
        
    </section>
</x-app-layout>
