<link
  rel="stylesheet"
  href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<div id="map" style="height: 600px; border-radius: 12px; margin-top: 24px;"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    const map = L.map('map', {scrollWheelZoom: false}).setView([-27.7350, -52.2737], 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    @foreach ($branches as $branch)
        L.marker([{{ $branch->latitude }}, {{ $branch->longitude }}])
            .addTo(map)
            .bindPopup("<strong>{{ $branch->name }}</strong>");
    @endforeach
</script>
