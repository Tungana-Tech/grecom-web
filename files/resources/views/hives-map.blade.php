@include('./layouts/head')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

<!-- Leaflet MarkerCluster CSS & JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.Default.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/leaflet.markercluster.js"></script>

<style>
#hivesMap {
width: 100%;
height: 500px; /* adjust as needed */
border-radius: 5px;
}
</style>

@include('./layouts/header')



<section class="pt-5 hero-div">
  <div>

    <!-- Section Header -->
    <div class="row mb-4 text-center">
      <div class="col-md-8 mx-auto">
        <span class="badge text-dark mb-2" style="background-color:#ffff34;">

          {{__("Operational Coverage")}}

        </span>
        <h2 class="fw-bold"> {{ __("Hives Map in DRC") }}</h2>
        <p class="text-muted">
          {{ __("Interactive map showing our operational footprint across the Democratic Republic of Congo.") }}
          
        </p>
      </div>
    </div>

    <!-- Map Card -->
    <div class="row justify-content-center">
      <div class="col-md-12">

      <div id="hivesMap"></div>


      </div>
    </div>

  </div>
</section>



@include('./layouts/footer')
@include('./layouts/foot')


<script>
  let hives  = @json($hives)
</script>


<script>
let hivesMap = null;
let hivesMarkers = null;

function hiveIcon(status) {
let color = status === 'Active' ? 'color-3' : 'text-danger';

return L.divIcon({
html: `<i class="bi bi-geo-alt-fill ${color}" style="font-size: 24px;"></i>`,
className: 'hive-marker',
iconSize: [24, 24],
iconAnchor: [12, 24],
popupAnchor: [0, -24]
});
}


function show_map(hives) {

// Initialize map ONCE
if (!hivesMap) {
hivesMap = L.map('hivesMap');

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
maxZoom: 9
}).addTo(hivesMap);

hivesMarkers = L.markerClusterGroup();
hivesMap.addLayer(hivesMarkers);
}

// Clear existing markers SAFELY
if (hivesMarkers) {
hivesMarkers.clearLayers();
}

let bounds = [];

function isValidLatLng(lat, lng) {
return (
!isNaN(lat) &&
!isNaN(lng) &&
lat >= -90 && lat <= 90 &&
lng >= -180 && lng <= 180
);
}

// Add new markers
hives.forEach(f => {

let lat = parseFloat(f.latitude);
let lng = parseFloat(f.longitude);

if (isValidLatLng(lat, lng)) {

let marker = L.marker([lat, lng], {
icon: hiveIcon(f.status)
}).bindPopup(`
<strong>Hive name:</strong> ${f.name}<br>
Apiary: ${f.farm_name}<br>
Category: ${f.category}<br>
City: ${f.city}<br>
Address: ${f.address}<br>
Status: ${f.status}
`);


hivesMarkers.addLayer(marker);
bounds.push([lat, lng]);
}
});

// Fit bounds
if (bounds.length > 0) {
hivesMap.fitBounds(bounds, { padding: [50, 50] });
} else {
hivesMap.setView([5, 20], 3); // Africa fallback
}
}


function show_map_1(hives){


var map = L.map('hivesMap');


L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
maxZoom: 18
}).addTo(map);

var markers = L.markerClusterGroup();


var bounds = [];

function isValidLatLng(lat, lng) {
return (
!isNaN(lat) &&
!isNaN(lng) &&
lat >= -90 && lat <= 90 &&
lng >= -180 && lng <= 180
);
}

//////
//let hives = @json($hives ?? []);

hives.forEach((f)=>{

var lat = parseFloat(f.latitude);
var lng = parseFloat(f.longitude);

if (isValidLatLng(lat, lng)) {

var marker = L.marker([lat, lng]).bindPopup(`
<strong>${f.name}</strong><br>
Category: ${f.category} ha<br>
City: ${f.city}<br>
Address: ${f.address}
`);

markers.addLayer(marker);
bounds.push([lat, lng]);

} else {
console.warn('Invalid coordinates skipped:', {
farm: f.name,
lat: lat,
lng: lng
});
}

})

//////

map.addLayer(markers);

if (bounds.length > 0) {
map.fitBounds(bounds, { padding: [50, 50] });
} else {
// Africa-wide fallback view
map.setView([5, 20], 3);
}

}


show_map(hives)


</script>


