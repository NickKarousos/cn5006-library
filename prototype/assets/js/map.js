/**
 * Αρχικοποιεί τον διαδραστικό χάρτη Leaflet.js για τη θέση της Δημοτικής Βιβλιοθήκης.
 */
document.addEventListener('DOMContentLoaded', function () {
    const mapElement = document.getElementById('library-map');
    if (!mapElement || typeof L === 'undefined') {
        return;
    }

    // Συντεταγμένες βιβλιοθήκης
    const libraryCoords = [37.9838, 23.7275];

    // Δημιουργία χάρτη μέσα στο <div id="library-map">
    const map = L.map('library-map').setView(libraryCoords, 15);

    // Φόρτωση tiles από OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Τοποθέτηση marker και popup με το όνομα της βιβλιοθήκης
    L.marker(libraryCoords)
        .addTo(map)
        .bindPopup('<strong>Δημοτική Βιβλιοθήκη</strong><br>Κεντρικό Αναγνωστήριο &amp; Δανεισμός')
        .openPopup();
});