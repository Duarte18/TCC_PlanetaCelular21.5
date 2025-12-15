// === VARIÁVEIS GLOBAIS ===
let map, userMarker, storeMarker, route, googleMapsButton;

function initMap() {
  // Inicializa o mapa centralizado na loja
  map = L.map("map").setView([-22.13922406896273, -48.519393182009445], 14);

  // Camada base
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "&copy; OpenStreetMap contributors",
  }).addTo(map);

  // Adiciona o marcador fixo da loja principal
  const storeLocation = [-22.13922406896273, -48.519393182009445];
  storeMarker = L.marker(storeLocation, {
    icon: L.icon({
      iconUrl: "https://maps.google.com/mapfiles/ms/icons/red-dot.png",
      iconSize: [32, 32],
    }),
  })
    .addTo(map)
    .bindPopup("🏪 Planeta Celular<br>R. Quinze de Novembro, 550")
    .openPopup();

  // Cria o botão do Google Maps
  googleMapsButton = L.control({ position: "bottomright" });
  googleMapsButton.onAdd = function () {
    const div = L.DomUtil.create("div", "google-maps-button");
    div.innerHTML =
      '<button onclick="openGoogleMapsRoute()" class="btn-maps">Ir para Google Maps</button>';
    return div;
  };
  googleMapsButton.addTo(map);
}

function searchLocation() {
  const address = document.getElementById("pesquisa-mapa").value.trim();
  if (!address) {
    alert("Digite uma cidade para buscar!");
    return;
  }

  fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${address}`)
    .then((response) => response.json())
    .then((data) => {
      if (data.length === 0) {
        alert("Local não encontrado!");
        return;
      }

      const userLocation = [data[0].lat, data[0].lon];

      if (userMarker) map.removeLayer(userMarker);

      // Cria marcador azul do usuário
      userMarker = L.marker(userLocation, {
        icon: L.icon({
          iconUrl: "https://maps.google.com/mapfiles/ms/icons/blue-dot.png",
          iconSize: [32, 32],
        }),
      })
        .addTo(map)
        .bindPopup("📍 Sua localização")
        .openPopup();

      // Centraliza entre o usuário e a loja
      const storeLatLng = storeMarker.getLatLng();
      const bounds = L.latLngBounds(userLocation, storeLatLng);
      map.fitBounds(bounds);

      drawRoute(userLocation, [storeLatLng.lat, storeLatLng.lng]);
    })
    .catch((error) => console.error("Erro ao buscar local: ", error));
}

function drawRoute(start, end) {
  if (route) map.removeLayer(route);

  const routeUrl = `https://router.project-osrm.org/route/v1/driving/${start[1]},${start[0]};${end[1]},${end[0]}?overview=full&geometries=geojson`;

  fetch(routeUrl)
    .then((response) => response.json())
    .then((data) => {
      if (!data.routes || !data.routes[0]) return;

      const coords = data.routes[0].geometry.coordinates.map((c) => [c[1], c[0]]);
      route = L.polyline(coords, { color: "blue", weight: 5 }).addTo(map);

      const distanceKm = (data.routes[0].distance / 1000).toFixed(2);
      const timeHours = (distanceKm / 80) * 1.2;
      const timeFormatted = `${Math.floor(timeHours)}h ${Math.round(
        (timeHours % 1) * 60
      )}min`;

      storeMarker
        .bindPopup(
          `🏪 Planeta Celular<br>Distância: ${distanceKm} km<br>Tempo estimado: ${timeFormatted}`
        )
        .openPopup();
    })
    .catch((error) => console.error("Erro ao traçar rota: ", error));
}

function openGoogleMapsRoute() {
  if (!userMarker) {
    alert("Busque uma localização primeiro!");
    return;
  }

  const userLatLng = userMarker.getLatLng();
  const storeLatLng = storeMarker.getLatLng();
  const googleMapsUrl = `https://www.google.com/maps/dir/?api=1&origin=${userLatLng.lat},${userLatLng.lng}&destination=${storeLatLng.lat},${storeLatLng.lng}&travelmode=driving`;
  window.open(googleMapsUrl, "_blank");
}

document.addEventListener("DOMContentLoaded", initMap);
