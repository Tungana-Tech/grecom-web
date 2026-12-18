<!DOCTYPE html>
<html>
@include('layouts/head')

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

<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">


<div class="mb-4">
<h5 class="text-muted"> {{__('Hives')}} </h5>
</div>

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card mb-4">
<div class="card-body">
<h6> <i class="bi bi-geo-alt-fill color-3"></i> {{__("Active")}} <i class="bi bi-geo-alt-fill text-danger"></i> {{__("Inactive")}} </h6>
<div id="hivesMap"></div>

</div>

</div>



<div class="card">
<div class="card-body">
<div id="hives_list"></div>   
</div>

</div>


</div>



<div class="col-md-6">

<div class="row">

<div class="col-md-6 mb-4">

<div class="card">
<div class="card-body">

<div class="mb-4">
<select class="form-select" id="farm_id" onchange="get_farm_hives()">
<option value="">{{__("All Apiaries")}}</option>
@foreach($farms as $f)
<option value="{{$f->id}}">{{$f->name}}</option>
@endforeach
</select>
</div>



<div>
<div id="hives_counter"></div>
</div>



</div>

</div>

</div>


<div class="col-md-6 mb-4">

<div class="card">
<div class="card-body">

<div id="hives_dropdown"></div>

<div id="hive_details"></div>

</div>

</div>

</div>



</div>



<div class="card">
<div class="card-body">

<div class="mb-4">
<h6 class="text-muted">{{__("Temperature & Humidity Trends(This Month)")}}</h6>
</div>

<div class="row">

<div class="col-md-4 mb-4">
  <label>{{__("Start Date")}}</label>
  <input type="date" id="start_date" name="start_date" class="form-control">
</div>

<div class="col-md-4 mb-4">
  <label> {{__("End Date")}} </label>
  <input type="date" name="end_date" id="end_date" class="form-control">
  <input type="hidden" id="device_id" name="device_id">
</div>

<div class="col-md-4 mb-4 mt-4" >
  <button onclick="get_device_yearly_trends()" class="btn btn-1">{{__("Search")}}</button>
</div>

</div>


<div class="text-center" id="chart_message" style="display: block;"> 
<h3 class="color-3"> <i class="bi bi-info-circle"></i> </h3>
<p class="text-muted">{{__("Choose hive to show chart")}}<p>
</div>


<!-- chart -->
<canvas id="dailyTrendChart" width="100%" height="50"></canvas>


</div>

</div>


</div>


</div>




</div>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@include('layouts/foot')
</html>

<script>
function format_time(time){

// Example timestamp from your device
const rawTimestamp = time; 

// Convert to Date object
const date = new Date(rawTimestamp);

// Options for formatting
const options = { 
year: 'numeric', month: 'short', day: 'numeric',
hour: 'numeric', minute: 'numeric', second: 'numeric',
hour12: true
};

// Format timestamp
const formatted = date.toLocaleString('en-US', options);

return formatted;

}
</script>


<script>
function showLoader(message = 'Please wait...') {
Swal.fire({
title: 'Processing',
text: message,
allowOutsideClick: false,
allowEscapeKey: false,
didOpen: () => {
Swal.showLoading();
}
});
}

function hideLoader() {
Swal.close();
}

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


</script>






<script>
function get_farm_hives(){
let farm_id = document.getElementById('farm_id').value;

if(!farm_id) {
farm_id = 'all'
}else{
farm_id = farm_id
}


const xhr = new XMLHttpRequest();
const url = `/get-farm-hives/${farm_id}`;

xhr.open("GET", url, true);

xhr.onreadystatechange = function () {
if (xhr.readyState === 4) {
if (xhr.status === 200) {

const response = JSON.parse(xhr.responseText);

if(response.status=='success'){
let farm_hives  = response.farm_hives
show_map(farm_hives)
let number_of_hives = response.farm_hives.length

document.getElementById('hive_details').innerHTML = `<div class="text-center"> 
<h3 class="color-3"> <i class="bi bi-info-circle"></i> </h3>
<p class="text-muted">Choose hive to show paramers<p>
</div>`



document.getElementById('hives_counter').innerHTML = `

<div class="text-center">
<h4 class="color-3"> <i class="bi bi-layers"></i> </h4>
<h6 class="text-muted">No. of Hives</h6>
<h3 class="text-muted">${number_of_hives}</h3>
</div>

`

let hives_list = `

<div> <h6 class="text-muted">Hives List</h6> </div>
<div class="table-responsive" style="max-height:400px; overflow-y:scroll;">
<table class="table table-borderless table-striped table-sm">
<thead>
<tr> <th>Name</th> <th>Category</th>  <th>Status</th> <th>Apiary</th>  <th>Device</th> <th class="text-end"></th>  </tr>
</thead>
<tbody>
`;

farm_hives.forEach((data)=>{

let device_name = data.device_name
let hide_me = ''
let hide_me_2 = ''
if(device_name==null){
device_name = `<label class="badge bg-secondary"> <i class="bi bi-x"></i> Device not connected</label>` 
hide_me = `d-block`
hide_me_2 = `d-none`
}else{
device_name = `<label class="badge bg-success"><i class="bi bi-check"></i>  Connected to ${device_name} </label>` 
hide_me = `d-none`
hide_me_2 = `d-block`
}

hives_list += `<tr> <td>${data.name}</td> <td>${data.category}</td> <td>${data.status}</td> <td>${data.farm_name} <br /> <small class="text-muted">${data.city}</small> </td> <td>${device_name}</td> <td class="text-end">

<div class="dropdown">
  <button class="btn dropdown-toggl" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="bi bi-three-dots-vertical"></i>
  </button>
  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">

    <li class="${hide_me}"><a class="dropdown-item" href="/connect-hive-to-device/${data.id}">Connect</a></li>

 <li class="${hide_me_2}"><button onclick="disconnect_device('${data.id}','${data.device_id}')" class="dropdown-item text-warning">Disconnect</button></li>

    <li><a class="dropdown-item" href="/edit-hive/${data.id}">Edit</a></li>
    <li><button class="dropdown-item text-danger" onclick="delete_hive(${data.id})">Delete</button></li>
  </ul>
</div> 

</td> </tr>`
})


hives_list += `
</tbody>
</table>
</div>
`;

let list_to_show  = ''

if(farm_hives.length==0){
list_to_show = `<div class="text-center text-danger">No hives found</div>`
}else{
list_to_show = hives_list
}

document.getElementById('hives_list').innerHTML = list_to_show

//hives dropdown 

let hives_dropdown = `

<div class="mb-4">
<select class="form-select" id="hive_id" onchange="get_hive_details()">
<option value="">--Choose Hive--</option>

`;

farm_hives.forEach((data)=>{
hives_dropdown += `<option value="${data.id}">${data.name}</option>`
})

hives_dropdown += `
</select>
</div>
`;

document.getElementById('hives_dropdown').innerHTML = hives_dropdown


}else{
//console.error(response.message);   
}


} else {
//console.error('Failed to fetch farm details');
}
}
};

xhr.send();
}

get_farm_hives()

</script>






<script>
function get_hive_details() {
let hive_id = document.getElementById('hive_id').value;

if(!hive_id) {
return
}

showLoader()

const xhr = new XMLHttpRequest();
const url = `/get-hive-details/${hive_id}`;

xhr.open("GET", url, true);

xhr.onreadystatechange = function () {
if (xhr.readyState === 4) {
if (xhr.status === 200) {

const response = JSON.parse(xhr.responseText);

if(response.status=='success'){
let hive_details = response.hive_details

//sensor data
let devices =  response.devices
let device_yearly_trends = response.device_yearly_trends

let device_id = response.device_id
document.getElementById('device_id').value = device_id


console.log(device_yearly_trends)



console.log('here : ' + devices)


if (typeof devices === 'string') {
    devices = JSON.parse(devices);
}



if(devices.length>0){
devices =  JSON.parse(response.devices)
device = devices[0]


document.getElementById('hive_details').innerHTML = `

<h6 class="text-muted">Current Weather Conditions</h5>

<div class="row text-center">

<!-- Temperature -->
<div class="col-md-6 mb-2">
<div class="p-3 border-1 rounded">
<i class="bi bi-thermometer-half fs-3 text-danger"></i>
<h6 class="mt-2 mb-1">Temp</h6>
<p class="mb-0 fw-bold">${device.temperature} °C</p>
</div>
</div>

<!-- Humidity -->
<div class="col-md-6 mb-2">
<div class="p-3 border-1 rounded">
<i class="bi bi-droplet-half fs-3 text-info"></i>
<h6 class="mt-2 mb-1">Humidity</h6>
<p class="mb-0 fw-bold">${device.humidity} %</p>
</div>
</div>

<!-- Network Status -->
<div class="col-md-6 mb-2">
<div class="p-3 border-1 rounded">
<i class="bi bi-wifi fs-3 ${device.network_status === 'active' ? 'text-success' : 'text-danger'}"></i>
<h6 class="mt-2 mb-1">Network</h6>
<p class="mb-0 fw-bold">${device.network_status}</p>
</div>
</div>

<!-- Signal Strength -->
<div class="col-md-6 mb-2">
<div class="p-3 border-1 rounded">
<i class="bi bi-signal fs-3 text-warning"></i>
<h6 class="mt-2 mb-1">Signal</h6>
<p class="mb-0 fw-bold">${device.signal_strength} dBm</p>
</div>
</div>

<!-- Battery Status -->
<div class="col-md-6 mb-2">
<div class="p-3 border-1 rounded">
<i class="bi bi-battery-half fs-3 text-secondary"></i>
<h6 class="mt-2 mb-1">Battery</h6>
<p class="mb-0 fw-bold">${device.battery_status}</p>
</div>
</div>

<!-- Battery Percentage -->
<div class="col-md-6 mb-2">
<div class="p-3 border-1 rounded">
<i class="bi bi-battery-charging fs-3 text-success"></i>
<h6 class="mt-2 mb-1">Charge</h6>
<div class="progress" style="height: 18px;">
<div class="progress-bar ${device.battery_percentage < 20 ? 'bg-danger' : device.battery_percentage < 50 ? 'bg-warning' : 'bg-success'}" 
role="progressbar" 
style="width: ${device.battery_percentage}%;" 
aria-valuenow="${device.battery_percentage}" aria-valuemin="0" aria-valuemax="100">
${device.battery_percentage}%
</div>
</div>
</div>
</div>

</div>

<div class="text-end mt-3">
<small class="text-muted">Last updated: ${format_time(device.timestamp)}</small>
</div>

`

}else{
document.getElementById('hive_details').innerHTML = `

<div class="text-center">
<h2 class="color-2"> <i class="bi bi-info-circle"></i> </h2>
<p class="text-muted">No data available</p>
</div>

`
}

if(device_yearly_trends.length>0){
device_yearly_trends = JSON.parse(device_yearly_trends)
plotDailyTrends(device_yearly_trends)

}else{
plotDailyTrends([])
}



hideLoader()


}else{
hideLoader();
console.error(response.message);
}


} else {
hideLoader();
console.error(xhr.status);
}
}
};

xhr.onerror = function () {
hideLoader();
};

xhr.send();


}

</script>



<script>
function showLoader(message = 'Please wait...') {
Swal.fire({
title: 'Processing',
text: message,
allowOutsideClick: false,
allowEscapeKey: false,
didOpen: () => {
Swal.showLoading();
}
});
}

function hideLoader() {
Swal.close();
}

</script>




<script>

let dailyTrendChartInstance = null; // global variable to hold chart instance

function plotDailyTrends(data) {
const ctx = document.getElementById('dailyTrendChart').getContext('2d');
const messageDiv = document.getElementById('chart_message');

// Destroy existing chart if it exists
if (dailyTrendChartInstance) {
dailyTrendChartInstance.destroy();
}

if (!data || !data.length) {
messageDiv.style.display = 'block';
console.warn('No data provided for plotting.');
return;
}

messageDiv.style.display = 'none';

const labels = data.map(d => d.date);
const temperature = data.map(d => d.temperature);
const humidity = data.map(d => d.humidity);

// Create new chart and save instance
dailyTrendChartInstance = new Chart(ctx, {
type: 'line',
data: {
labels: labels,
datasets: [
{
label: 'Temperature (°C)',
data: temperature,
borderColor: 'red',
backgroundColor: 'rgba(255,0,0,0.1)',
fill: false,
yAxisID: 'y1',
tension: 0.3
},
{
label: 'Humidity (%)',
data: humidity,
borderColor: 'blue',
backgroundColor: 'rgba(0,0,255,0.1)',
fill: false,
yAxisID: 'y2',
tension: 0.3
}
]
},
options: {
responsive: true,
plugins: {
legend: { display: true },
tooltip: { mode: 'index', intersect: false }
},
interaction: { mode: 'index', intersect: false },
scales: {
y1: { type: 'linear', position: 'left', title: { display: true, text: 'Temperature (°C)' }, beginAtZero: false },
y2: { type: 'linear', position: 'right', title: { display: true, text: 'Humidity (%)' }, beginAtZero: true, grid: { drawOnChartArea: false } },
x: { title: { display: true, text: 'Date' }, ticks: { maxRotation: 90, minRotation: 45 } }
}
}
});
}


</script>









<script>
function delete_hive(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete hive.This action cannot be undone',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_hive_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_hive_now(id){
const url = '/delete-hive-now';


const data = {
id: id
};

return new Promise((resolve, reject) => {
const xhr = new XMLHttpRequest();
xhr.open('POST', url, true);
xhr.setRequestHeader('Content-Type', 'application/json');
xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

// CSRF token (Laravel)
const token = document.querySelector('meta[name="csrf-token"]')?.content;
if (token) {
xhr.setRequestHeader('X-CSRF-TOKEN', token);
}

xhr.onload = function () {
if (xhr.status >= 200 && xhr.status < 300) {
try {
let response  = JSON.parse(xhr.responseText)

if(response.status=='success'){

Swal.fire({
position: "center",
icon: "success",
title: "Success",
text: response.message,
showConfirmButton: false,
timer: 3000,
timerProgressBar: true,
didClose: () => {
window.location.href = "/view-hives";
}
});


}else{
Swal.fire({
title: "Error",
text: response.message,
icon: "error",
confirmButtonText : 'Try again'
});


}

} catch {
reject('Invalid JSON response');
}
} else {
reject(xhr.responseText || xhr.statusText);
}
};

xhr.onerror = function () {
reject('Network error');
};

xhr.send(JSON.stringify(data));
});
}
</script>









<script>
function disconnect_device(hive_id, device_id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to disconnect device?',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Disconnect",
  denyButtonText: `Don't disconnect`
}).then((result) => {
  if (result.isConfirmed) {

    disconnect_device_now(hive_id, device_id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function disconnect_device_now(hive_id, device_id){
const url = '/disconnect-device-now';


const data = {
hive_id : hive_id,
device_id : device_id
};

return new Promise((resolve, reject) => {
const xhr = new XMLHttpRequest();
xhr.open('POST', url, true);
xhr.setRequestHeader('Content-Type', 'application/json');
xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

// CSRF token (Laravel)
const token = document.querySelector('meta[name="csrf-token"]')?.content;
if (token) {
xhr.setRequestHeader('X-CSRF-TOKEN', token);
}

xhr.onload = function () {
if (xhr.status >= 200 && xhr.status < 300) {
try {
let response  = JSON.parse(xhr.responseText)

if(response.status=='success'){

Swal.fire({
position: "center",
icon: "success",
title: "Success",
text: response.message,
showConfirmButton: false,
timer: 3000,
timerProgressBar: true,
didClose: () => {
window.location.href = "/view-hives";
}
});


}else{
Swal.fire({
title: "Error",
text: response.message,
icon: "error",
confirmButtonText : 'Try again'
});


}

} catch {
reject('Invalid JSON response');
}
} else {
reject(xhr.responseText || xhr.statusText);
}
};

xhr.onerror = function () {
reject('Network error');
};

xhr.send(JSON.stringify(data));
});
}
</script>







<script>
function get_device_yearly_trends(){
const url = '/get-device-yearly-trends';

let device_id = document.getElementById('device_id').value

let start_date = document.getElementById('start_date').value

let end_date = document.getElementById('end_date').value

if(!device_id){
  Swal.fire({
title: "Error",
text: 'Device or hive  not found/selected',
icon: "error",
confirmButtonText : 'Try again'
})
  return
}



if(!start_date){
  Swal.fire({
title: "Error",
text: 'Choose start date',
icon: "error",
confirmButtonText : 'Try again'
})
  return
}


if(!end_date){
  Swal.fire({
title: "Error",
text: 'End start date',
icon: "error",
confirmButtonText : 'Try again'
})
  return
}


showLoader()


const data = {
device_id : device_id,
start_date : start_date,
end_date : end_date
};

return new Promise((resolve, reject) => {
const xhr = new XMLHttpRequest();
xhr.open('POST', url, true);
xhr.setRequestHeader('Content-Type', 'application/json');
xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

// CSRF token (Laravel)
const token = document.querySelector('meta[name="csrf-token"]')?.content;
if (token) {
xhr.setRequestHeader('X-CSRF-TOKEN', token);
}

xhr.onload = function () {
if (xhr.status >= 200 && xhr.status < 300) {
try {

let response  = JSON.parse(xhr.responseText)

console.log('new : ', response.data)

plotDailyTrends(response.data)

hideLoader()

} catch {
reject('Invalid JSON response');
}
} else {
reject(xhr.responseText || xhr.statusText);
}
};

xhr.onerror = function () {
reject('Network error');
};

xhr.send(JSON.stringify(data));
});
}
</script>




















