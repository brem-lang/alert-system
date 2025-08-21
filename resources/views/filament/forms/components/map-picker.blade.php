<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    @assets
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

        <!-- Search control -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
        <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    @endassets

    <div wire:key="leaflet-multi-{{ $getStatePath() }}" x-data="{
        points: @js($getState() ?? []),
        map: null,
        markers: [],
    
        async sync() {
            await $wire.set('{{ $getStatePath() }}', this.points);
        },
    
        addMarker(lat, lng) {
            const marker = L.marker([lat, lng], { draggable: true }).addTo(this.map);
    
            // Store reference to keep in sync
            const markerData = { lat, lng, _id: Date.now() + Math.random() };
            this.points.push(markerData);
            this.sync();
    
            marker._id = markerData._id;
    
            marker.on('dragend', () => {
                const pos = marker.getLatLng();
                const idx = this.points.findIndex(p => p._id === marker._id);
                if (idx !== -1) {
                    this.points[idx].lat = pos.lat;
                    this.points[idx].lng = pos.lng;
                    this.sync();
                }
            });
    
            marker.on('contextmenu', (e) => {
                e.originalEvent?.preventDefault();
    
                // Remove marker from map + arrays
                this.map.removeLayer(marker);
                this.markers = this.markers.filter(m => m._id !== marker._id);
                this.points = this.points.filter(p => p._id !== marker._id);
    
                this.sync();
            });
    
            this.markers.push(marker);
        },
    
        initMap() {
            if (this.map) return;
    
            const defaultLocation = [7.0722, 125.6131];
    
            this.map = L.map(this.$refs.map).setView(
                this.points.length ? [this.points[0].lat, this.points[0].lng] : defaultLocation,
                13
            );
    
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(this.map);
    
            // Load saved markers
            if (Array.isArray(this.points)) {
                this.points.forEach(p => this.addMarker(p.lat, p.lng));
            }
    
            // Add marker on map click
            this.map.on('click', (e) => {
                this.addMarker(e.latlng.lat, e.latlng.lng);
            });
    
            // Search control
            L.Control.geocoder({ defaultMarkGeocode: false })
                .on('markgeocode', (ev) => {
                    const c = ev.geocode.center;
                    this.addMarker(c.lat, c.lng);
                    this.map.setView(c, 15);
                })
                .addTo(this.map);
        },
    }" x-init="initMap()" class="w-full">
        <div x-ref="map" class="h-96 w-full rounded-lg border" style="height: 600px;" wire:ignore></div>
        <p class="text-xs text-gray-400 mt-1">💡 Right-click a marker to remove it.</p>
    </div>
</x-dynamic-component>
