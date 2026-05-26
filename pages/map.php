<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Festival Kaart</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
</head>
<body>

<header class="topbar">
    <div class="logo">❤️U FESTIVAL</div>
</header>

<main class="container">

    <div id="map" class="map-container"></div>

</main>

<nav class="bottom-nav">
    <a href="../index.php">🏠</a>
    <a href="info.php">ℹ️</a>
    <a href="lineup.php">🎵</a>
    <a href="map.php">📍</a>
</nav>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

const map = L.map('map').setView([52.0907, 5.1214], 14);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

navigator.geolocation.getCurrentPosition(position => {

    const lat = position.coords.latitude;
    const lng = position.coords.longitude;

    L.marker([lat, lng])
        .addTo(map)
        .bindPopup('Jouw locatie')
        .openPopup();

    map.setView([lat, lng], 16);

});

L.marker([52.085, 5.10])
    .addTo(map)
    .bindPopup('Main Stage');

</script>

</body>
</html>