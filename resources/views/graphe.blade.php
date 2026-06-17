<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <section class="w-full max-w-6xl mx-auto py-8">
        <h1 class="text-3xl font-bold text-white text-center mb-8 drop-shadow-lg">Statistiques Globales</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div class="bg-black/55 backdrop-blur-md border border-white/20 rounded-2xl p-6 shadow-xl">
                <h2 class="text-xl font-semibold text-white mb-4 text-center">Répartition par Motif</h2>
                <div class="relative h-[300px]">
                    <canvas id="motifsChart"></canvas>
                </div>
            </div>
            
            <div class="bg-black/55 backdrop-blur-md border border-white/20 rounded-2xl p-6 shadow-xl">
                <h2 class="text-xl font-semibold text-white mb-4 text-center">Flux des 7 derniers jours</h2>
                <div class="relative h-[300px]">
                    <canvas id="fluxChart"></canvas>
                </div>
            </div>
        </div>

        <div class="bg-black/55 backdrop-blur-md border border-white/20 rounded-2xl p-6 shadow-xl">
            <h2 class="text-xl font-semibold text-white mb-4 text-center">Temps de Séjour Moyen (Minutes)</h2>
            <div class="relative h-[350px] w-full">
                <canvas id="sejourChart"></canvas>
            </div>
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('dashboard') }}" class="inline-block px-8 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 font-semibold text-white shadow-lg transition transform hover:-translate-y-0.5">
                Retour au tableau de bord
            </a>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        Chart.defaults.color = '#e2e8f0';
        Chart.defaults.font.family = "'Inter', 'sans-serif'";

        // 1. Répartition par motif
        fetch('/api/stats/motifs').then(r => r.json()).then(data => {
            new Chart(document.getElementById('motifsChart'), {
                type: 'doughnut',
                data: {
                    labels: data.map(d => d.motif),
                    datasets: [{
                        data: data.map(d => d.total),
                        backgroundColor: ['#3b82f6', '#ef4444', '#f59e0b', '#10b981', '#8b5cf6', '#64748b'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 20, font: { size: 14 } } }
                    }
                }
            });
        });

        // 2. Flux des entrées
        fetch('/api/stats/flux').then(r => r.json()).then(data => {
            new Chart(document.getElementById('fluxChart'), {
                type: 'bar',
                data: {
                    labels: data.map(d => {
                        const date = new Date(d.date);
                        return date.toLocaleDateString('fr-FR', { weekday: 'short', day: 'numeric', month: 'short' });
                    }),
                    datasets: [{
                        label: 'Nombre d\'entrées',
                        data: data.map(d => d.total),
                        backgroundColor: 'rgba(59, 130, 246, 0.8)',
                        borderColor: '#3b82f6',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.1)' }, ticks: { stepSize: 1 } },
                        x: { grid: { display: false } }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        });

        // 3. Temps de séjour moyen
        fetch('/api/stats/sejour').then(r => r.json()).then(data => {
            new Chart(document.getElementById('sejourChart'), {
                type: 'line',
                data: {
                    labels: data.map(d => {
                        const date = new Date(d.date);
                        return date.toLocaleDateString('fr-FR', { weekday: 'short', day: 'numeric', month: 'short' });
                    }),
                    datasets: [{
                        label: 'Durée moyenne (minutes)',
                        data: data.map(d => parseFloat(d.moy).toFixed(1)),
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.2)',
                        borderWidth: 3,
                        pointBackgroundColor: '#ef4444',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: '#ef4444',
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.1)' } },
                        x: { grid: { color: 'rgba(255, 255, 255, 0.05)' } }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y + ' min';
                                }
                            }
                        }
                    }
                }
            });
        });
    });
    </script>
</x-app-layout>
