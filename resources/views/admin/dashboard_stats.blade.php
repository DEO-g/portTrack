<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <section class="w-full max-w-7xl flex flex-col gap-6" x-data="dashboardData()">
        <h1 class="text-3xl font-bold text-white text-center drop-shadow-lg mb-4">Dashboard & Statistiques</h1>

        {{-- Cartes de statistiques --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-black/40 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl flex flex-col items-center justify-center transform hover:scale-105 transition duration-300">
                <span class="text-gray-400 text-sm font-semibold uppercase tracking-wider">Total Entrées (Auj.)</span>
                <span class="text-4xl font-black text-blue-400 mt-2" x-text="stats.entrees">...</span>
            </div>
            <div class="bg-black/40 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl flex flex-col items-center justify-center transform hover:scale-105 transition duration-300">
                <span class="text-gray-400 text-sm font-semibold uppercase tracking-wider">Total Sorties (Auj.)</span>
                <span class="text-4xl font-black text-green-400 mt-2" x-text="stats.sorties">...</span>
            </div>
            <div class="bg-black/40 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl flex flex-col items-center justify-center transform hover:scale-105 transition duration-300">
                <span class="text-gray-400 text-sm font-semibold uppercase tracking-wider">Actuellement au Port</span>
                <span class="text-4xl font-black text-yellow-400 mt-2" x-text="stats.presents">...</span>
            </div>
            <div class="bg-black/40 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl flex flex-col items-center justify-center transform hover:scale-105 transition duration-300">
                <span class="text-gray-400 text-sm font-semibold uppercase tracking-wider">En Espace Autorisé</span>
                <span class="text-4xl font-black text-emerald-400 mt-2" x-text="stats.espace_autorise">...</span>
            </div>
            <div class="bg-black/40 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl flex flex-col items-center justify-center transform hover:scale-105 transition duration-300">
                <span class="text-gray-400 text-sm font-semibold uppercase tracking-wider">En Espace Non Autorisé</span>
                <span class="text-4xl font-black text-red-400 mt-2" x-text="stats.espace_non_autorise">...</span>
            </div>
            <div class="bg-black/40 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl flex flex-col items-center justify-center transform hover:scale-105 transition duration-300">
                <span class="text-gray-400 text-sm font-semibold uppercase tracking-wider">En Dépassement de Séjour</span>
                <span class="text-4xl font-black text-orange-400 mt-2" x-text="stats.depassement">...</span>
            </div>
        </div>

        {{-- Graphiques --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
            <div class="bg-black/40 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl">
                <h2 class="text-xl font-semibold text-white mb-4 text-center">Répartition des Espaces</h2>
                <div class="relative h-[300px]">
                    <canvas id="espaceChart"></canvas>
                </div>
            </div>
            <div class="bg-black/40 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl">
                <h2 class="text-xl font-semibold text-white mb-4 text-center">Flux Journalier (Entrées / Sorties)</h2>
                <div class="relative h-[300px]">
                    <canvas id="fluxStatsChart"></canvas>
                </div>
            </div>
        </div>
        
        <div class="bg-black/40 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl mt-2 w-full">
            <h2 class="text-xl font-semibold text-white mb-4 text-center">Tendance de Présence (Simulation)</h2>
            <div class="relative h-[300px]">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </section>

    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dashboardData', () => ({
            stats: {
                entrees: 0,
                sorties: 0,
                presents: 0,
                espace_autorise: 0,
                espace_non_autorise: 0,
                depassement: 0
            },
            espaceChart: null,
            fluxChart: null,
            trendChart: null,
            init() {
                Chart.defaults.color = '#e2e8f0';
                Chart.defaults.font.family = "'Inter', sans-serif";

                this.initCharts();
                this.fetchData();
                setInterval(() => this.fetchData(), 10000); // Actualisation toutes les 10s
            },
            initCharts() {
                const ctxEspace = document.getElementById('espaceChart').getContext('2d');
                this.espaceChart = new Chart(ctxEspace, {
                    type: 'doughnut',
                    data: {
                        labels: ['Aucun camion'],
                        datasets: [{
                            data: [1],
                            backgroundColor: ['#475569'],
                            borderWidth: 0,
                            hoverOffset: 10
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, cutout: '70%' }
                });

                const ctxFlux = document.getElementById('fluxStatsChart').getContext('2d');
                this.fluxChart = new Chart(ctxFlux, {
                    type: 'bar',
                    data: {
                        labels: ['Aujourd\'hui'],
                        datasets: [
                            { label: 'Entrées', data: [0], backgroundColor: '#3b82f6', borderRadius: 6 },
                            { label: 'Sorties', data: [0], backgroundColor: '#10b981', borderRadius: 6 }
                        ]
                    },
                    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.1)' } }, x: { grid: { display: false } } } }
                });

                const ctxTrend = document.getElementById('trendChart').getContext('2d');
                let gradient = ctxTrend.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, 'rgba(139, 92, 246, 0.5)'); // violet
                gradient.addColorStop(1, 'rgba(139, 92, 246, 0)');

                this.trendChart = new Chart(ctxTrend, {
                    type: 'line',
                    data: {
                        labels: ['08:00', '10:00', '12:00', '14:00', '16:00', 'Maintenant'],
                        datasets: [{
                            label: 'Camions Présents',
                            data: [12, 19, 15, 25, 22, 0],
                            borderColor: '#8b5cf6',
                            backgroundColor: gradient,
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.1)' } }, x: { grid: { display: false } } } }
                });
            },
            fetchData() {
                fetch('{{ url("/admin/api/dashboard-stats") }}')
                    .then(res => res.json())
                    .then(data => {
                        this.stats = data;
                        
                        // Update Espace Chart
                        let sumEspace = data.espace_autorise + data.espace_non_autorise + data.depassement;
                        if (sumEspace === 0) {
                            this.espaceChart.data.labels = ['Aucun camion'];
                            this.espaceChart.data.datasets[0].data = [1];
                            this.espaceChart.data.datasets[0].backgroundColor = ['#475569'];
                        } else {
                            this.espaceChart.data.labels = ['Autorisé', 'Non Autorisé', 'Dépassement'];
                            this.espaceChart.data.datasets[0].data = [data.espace_autorise, data.espace_non_autorise, data.depassement];
                            this.espaceChart.data.datasets[0].backgroundColor = ['#10b981', '#ef4444', '#f97316'];
                        }
                        this.espaceChart.update();

                        // Update Flux Chart
                        this.fluxChart.data.datasets[0].data = [data.entrees];
                        this.fluxChart.data.datasets[1].data = [data.sorties];
                        this.fluxChart.update();

                        // Simulate history based on current presents (just for visual effect)
                        let current = data.presents;
                        this.trendChart.data.datasets[0].data[5] = current;
                        this.trendChart.update();
                    })
                    .catch(err => console.error("Erreur Dashboard:", err));
            }
        }));
    });
    </script>
</x-app-layout>
