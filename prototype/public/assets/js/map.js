document.addEventListener("DOMContentLoaded", function () {
    var mapElement = document.getElementById("map");
    if (!mapElement) return;

    var map = L.map("map").setView([38.041437, 23.816616], 15);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker([38.041437, 23.816616])
        .addTo(map)
        .bindPopup("University – Σόρου 74 - Μαρούσι")
        .openPopup();
});
