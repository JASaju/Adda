const mapElement = document.querySelector('#login-map');

if (mapElement && window.L) {
    const points = JSON.parse(mapElement.dataset.events || '[]')
        .filter((point) => Number.isFinite(point.lat) && Number.isFinite(point.lng)
            && point.lat >= -90 && point.lat <= 90
            && point.lng >= -180 && point.lng <= 180);

    if (points.length) {
        const map = L.map(mapElement, { scrollWheelZoom: false }).setView([points[0].lat, points[0].lng], 6);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        }).addTo(map);

        const markers = points.map((point) => {
            const marker = L.marker([point.lat, point.lng]).addTo(map);
            const popup = document.createElement('div');
            const place = document.createElement('strong');
            place.textContent = point.label || 'আনুমানিক অবস্থান';
            const ip = document.createElement('div');
            ip.textContent = point.ip || '';
            const time = document.createElement('small');
            time.textContent = point.time || '';
            popup.append(place, ip, time);
            marker.bindPopup(popup);
            return marker;
        });

        if (markers.length > 1) {
            map.fitBounds(L.featureGroup(markers).getBounds().pad(0.2), { maxZoom: 8 });
        }
    }
}
