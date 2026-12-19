/** Displays the library location using Leaflet and OpenStreetMap tiles. */
// Initialise the map centred on the library
const lat = 37.914463, lng = 23.751016;
const map = L.map('map').setView([lat, lng], 15);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

L.marker([lat, lng]).addTo(map).bindPopup('Municipal Library').openPopup();