<?php
// Peta rute. Butuh $route berisi origin, destination, origin_lat/lng, destination_lat/lng.
if (isset($route['origin_lat'], $route['origin_lng'], $route['destination_lat'], $route['destination_lng'])):
    $points = [
        ['name' => 'Asal: ' . $route['origin'], 'pos' => [(float) $route['origin_lat'], (float) $route['origin_lng']]],
        ['name' => 'Tujuan: ' . $route['destination'], 'pos' => [(float) $route['destination_lat'], (float) $route['destination_lng']]],
    ];
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">

<div class="route-content-card mb-4">
    <h2 class="fw-bold mb-3">Peta Rute</h2>
    <div id="route-map" style="height: 380px; border-radius: 12px; z-index: 0;"></div>
    <p class="small text-muted mt-2 mb-0" id="route-map-info">Memuat rute...</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    var info = document.getElementById('route-map-info');
    if (!window.L) { info.textContent = 'Peta tidak dapat dimuat.'; return; }

    var points = <?= json_encode($points, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    var map = L.map('route-map', { scrollWheelZoom: false });

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    points.forEach(function (p) {
        var label = document.createElement('span');
        label.textContent = p.name;
        L.marker(p.pos).addTo(map).bindPopup(label);
    });
    map.fitBounds(points.map(function (p) { return p.pos; }), { padding: [40, 40] });

    // OSRM memakai urutan longitude,latitude
    var coords = points.map(function (p) { return p.pos[1] + ',' + p.pos[0]; }).join(';');

    fetch('https://router.project-osrm.org/route/v1/driving/' + coords + '?overview=full&geometries=geojson')
        .then(function (res) {
            if (!res.ok) { throw new Error(res.status); }
            return res.json();
        })
        .then(function (data) {
            var route = data.routes[0];
            var line = L.geoJSON(route.geometry, { style: { color: '#0d6efd', weight: 5 } }).addTo(map);
            map.fitBounds(line.getBounds(), { padding: [30, 30] });
            info.textContent = 'Perkiraan jalur mobil: ' + Math.round(route.distance / 1000) +
                ' km. Jalur bus sebenarnya dapat berbeda.';
        })
        .catch(function () {
            L.polyline(points.map(function (p) { return p.pos; }), { dashArray: '8 8' }).addTo(map);
            info.textContent = 'Rute jalan tidak tersedia. Garis putus-putus hanya menghubungkan kedua kota.';
        });
})();
</script>
<?php endif; ?>
