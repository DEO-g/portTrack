<x-app-layout>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <section class="w-full max-w-7xl flex flex-col gap-6 items-center">
        <h1 class="text-3xl font-bold text-white text-center drop-shadow-lg">Cartographie (Temps Réel)</h1>

        <div class="w-full bg-black/55 backdrop-blur-md border border-white/20 rounded-2xl p-4 h-[700px] flex flex-col">
            <h2 class="text-xl font-semibold text-white mb-4">Vue Géolocalisée Globale</h2>
            <div id="map" class="w-full flex-1 rounded-xl shadow-inner z-0"></div>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var map = L.map('map').setView([6.3554, 2.4247], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var zoneScanner = L.circle([6.3558, 2.4251], {color: 'blue', fillColor: '#30f', fillOpacity: 0.2, radius: 50}).addTo(map).bindPopup('Zone Scanner');
        var zonePesage = L.circle([6.3545, 2.4260], {color: 'orange', fillColor: '#f80', fillOpacity: 0.2, radius: 50}).addTo(map).bindPopup('Zone Pesage');
        var zoneTerminal = L.circle([6.3562, 2.4235], {color: 'purple', fillColor: '#80f', fillOpacity: 0.2, radius: 50}).addTo(map).bindPopup('Terminal');

        var markers = {};

        function fetchPositions() {
            fetch('/api/gps/positions')
            .then(res => res.json())
            .then(data => {
                let currentIds = data.map(p => p.immatriculation);
                for(let id in markers) {
                    if(!currentIds.includes(id)) {
                        map.removeLayer(markers[id]);
                        delete markers[id];
                    }
                }

                data.forEach(p => {
                    let iconHtml = `<div style="background-color: ${p.color}; width: 14px; height: 14px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 4px rgba(0,0,0,0.5);"></div>`;
                    let icon = L.divIcon({html: iconHtml, className: '', iconSize: [14, 14], iconAnchor: [7, 7]});
                    
                    if(markers[p.immatriculation]) {
                        markers[p.immatriculation].setLatLng([p.lat, p.lng]);
                        markers[p.immatriculation].setIcon(icon);
                    } else {
                        let m = L.marker([p.lat, p.lng], {icon: icon}).addTo(map);
                        m.bindPopup(`<b>${p.immatriculation}</b><br>Vitesse: ${p.vitesse} km/h<br>Zone: ${p.zone}`);
                        markers[p.immatriculation] = m;
                    }
                });
            });
        }

        fetchPositions();
        setInterval(fetchPositions, 10000);
    });
    </script>
</x-app-layout>
