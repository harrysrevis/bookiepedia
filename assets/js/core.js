if (document.getElementById('library-map') && typeof L !== 'undefined') {
    const libraryLocation = [37.9808, 23.7275];
    const map = L.map('library-map').setView(libraryLocation, 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    L.marker(libraryLocation)
        .addTo(map)
        .bindPopup('Bookiepedia — ενδεικτική τοποθεσία')
        .openPopup();
}
