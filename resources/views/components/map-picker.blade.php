@props([
    'label' => 'Pin Location on Map',
    'lat' => -7.2575,
    'lng' => 112.7521,
])

@php
    $initLat = old('latitude', $lat ?? -7.2575);
    $initLng = old('longitude', $lng ?? 112.7521);
@endphp

<div class="auth-field-group">
    <div class="d-flex justify-content-between align-items-center mb-1">
        <label class="auth-field-label mb-0">{{ $label }}</label>
        <button type="button" id="btnLocateMe" class="btn btn-sm btn-outline-success rounded-pill px-2 py-0" style="font-size: 11px;">
            📍 Lokasi Saya
        </button>
    </div>

    <div id="luwehMapPicker" style="height: 190px; border-radius: 12px; border: 1.5px solid #e7ebdf; overflow: hidden; z-index: 1;"></div>
    <small id="mapCoordsText" class="text-muted d-block mt-1" style="font-size: 11.5px;">
        Koordinat: {{ number_format((float)$initLat, 5) }}, {{ number_format((float)$initLng, 5) }} (Klik / geser pin di peta)
    </small>

    <input type="hidden" name="latitude" id="inputLatitude" value="{{ $initLat }}">
    <input type="hidden" name="longitude" id="inputLongitude" value="{{ $initLng }}">
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const latInput = document.getElementById('inputLatitude');
        const lngInput = document.getElementById('inputLongitude');
        const coordsText = document.getElementById('mapCoordsText');
        const btnLocate = document.getElementById('btnLocateMe');

        let curLat = parseFloat(latInput.value) || -7.2575;
        let curLng = parseFloat(lngInput.value) || 112.7521;

        const map = L.map('luwehMapPicker').setView([curLat, curLng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const marker = L.marker([curLat, curLng], { draggable: true }).addTo(map);

        function updateCoords(lat, lng) {
            latInput.value = lat.toFixed(7);
            lngInput.value = lng.toFixed(7);
            coordsText.textContent = `Koordinat: ${lat.toFixed(5)}, ${lng.toFixed(5)} (Klik / geser pin di peta)`;
        }

        marker.on('dragend', function () {
            const pos = marker.getLatLng();
            updateCoords(pos.lat, pos.lng);
        });

        map.on('click', function (e) {
            marker.setLatLng(e.latlng);
            updateCoords(e.latlng.lat, e.latlng.lng);
        });

        // Pastikan map me-render ulang jika berada di dalam container yang awalnya d-none
        const mapEl = document.getElementById('luwehMapPicker');
        if (window.ResizeObserver && mapEl) {
            new ResizeObserver(() => {
                if (mapEl.offsetWidth > 0 && mapEl.offsetHeight > 0) {
                    map.invalidateSize();
                }
            }).observe(mapEl);
        }

        if (btnLocate && navigator.geolocation) {
            btnLocate.addEventListener('click', function () {
                btnLocate.disabled = true;
                navigator.geolocation.getCurrentPosition(function (pos) {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;
                    map.setView([lat, lng], 15);
                    marker.setLatLng([lat, lng]);
                    updateCoords(lat, lng);
                    btnLocate.disabled = false;
                }, function () {
                    btnLocate.disabled = false;
                    alert('Tidak dapat mengakses lokasi browser. Silakan klik langsung di peta.');
                });
            });
        }
    });
</script>
