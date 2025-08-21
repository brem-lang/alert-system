<x-filament-panels::page>
    <h2>My Leaflet Map</h2>
    <div id="map"></div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        #map {
            height: 400px;
            /* Set height or the map won't show */
            width: 100%;
        }
    </style>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Initialize the map
        var map = L.map('map').setView([7.1907, 125.4553], 12); // Davao City coords

        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Add a marker
        var marker = L.marker([7.1907, 125.4553]).addTo(map)
            .bindPopup("<b>Hello!</b><br>This is Davao City.")
            .openPopup();
    </script>
</x-filament-panels::page>
