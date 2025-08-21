<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    @assets
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @endassets

    <div x-data="{
        points: @js($getState() ?? []),
        map: null,
    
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
    
            // Show saved markers
            if (Array.isArray(this.points)) {
                this.points.forEach(p => {
                    L.marker([p.lat, p.lng]).addTo(this.map);
                });
            }
        }
    }" x-init="initMap()" class="w-full">
        <div x-ref="map" class="h-64 w-full rounded-lg border" style="height: 600px;" wire:ignore></div>
    </div>
</x-dynamic-component>
