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




 <div class="row">

  <div class="col-md-6 mb-4">

    <div class="card mb-4 h-100">
    <div class="card-header bg-soft-success">
        <strong>{{__("Apiary Information")}}</strong>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-4">
                <small class="text-muted">{{__("Apiary Name")}}</small>
                <div class="fw-semibold">{{ $farm->name ?? '-' }}</div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">{{__("Apiary Size (Acres)")}}</small>
                <div class="fw-semibold">{{ $farm->size ?? '-' }}</div>
            </div>

             <div class="col-md-4">
                <small class="text-muted">{{__("Province")}}</small>
                <div class="fw-semibold">{{ $farm->province_name ?? '-' }}</div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">{{__("City")}}</small>
                <div class="fw-semibold">{{ $farm->city_name ?? '-' }}</div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">{{__("Address")}}</small>
                <div class="fw-semibold">
                  {{ $farm->address ?? '-' }}
                </div>
            </div>

          

        </div>
    </div>
</div>
    
  </div>



<div class="col-md-6">





<div class="row mb-4">

    <div class="col-md-6 mb-4">
        <div class="card text-center bg-soft-success text-success">
            <div class="card-body">
                <h3 class="mb-0">{{ number_format($farm->hives) ?? 0 }}</h3>
                <small>{{__("Total Hives")}}</small>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card text-center bg-soft-danger text-danger">
            <div class="card-body">
                <h3 class="mb-0">{{ number_format($farm->devices) ?? 0 }}</h3>
                <small>{{__("Devices")}}</small>
            </div>
        </div>
    </div>


    <div class="col-md-6 mb-4">
        <div class="card text-center bg-soft-warning text-warning">
            <div class="card-body">
                <h3 class="mb-0">{{ number_format($collection_count) ?? 0 }}</h3>
                <small>{{__("Honey Collections")}}</small>
            </div>
        </div>
    </div>

      <div class="col-md-6 mb-4">
        <div class="card text-center text-primary bg-soft-primary">
            <div class="card-body">
                <h3 class="mb-0">{{ number_format($total_qty_collected) ?? 0 }}Kgs</h3>
                <small>{{__("Total Quantity Collected")}}</small>
            </div>
        </div>
    </div>


</div>


  
</div>


   
 </div> 




<div class="mb-4">

    <div class="card">
        <div class="card-body">

            <div class="mb-4">
                <h6 class="text-muted">{{__("Hives")}}</h6>
            </div>



               <div class="row">

                 @foreach($hives as $h)
                 <div class="col-md-2 mb-4">

                    <div class="card bg-soft-success text-success" id="{{$h->name}}">
                        <div class="card-body">

                          <div class="row">
                            <div class="col-md-8">
                                <h6>{{$h->name}}</h6>
                            </div>

                            <div class="col-md-4 text-end">
                            @if($h->status=='Active')
                            <label class="badge bg-success"> {{$h->status}} </label>
                            @endif

                            @if($h->status!='Active')
                            <label class="badge bg-danger"> {{$h->status}} </label>
                            @endif

                            </div>
                              
                          </div>  


                          <div>
                              <small class="text-muted">{{$h->category}}</small>
                          </div>


                          <div class="mt-4">
                            <button class="btn btn-1 btn-sm w-100" onclick="get_hive_details({{$h->id}}, '{{$h->name}}')">{{__('Weather Information')}}</button>
                          </div>

                        </div>
                        
                    </div>
                     
                 </div>
                @endforeach
                   
               </div>

               @if(count($hives)==0)
               <div class="text-muted">
                   {{__("No hives found")}}
               </div>
               @endif


            <div>

                <div id="hive_details"></div>


            </div>
            
        </div>
        
    </div>
    
</div>




<div class="card mb-4">
<div class="card-body">

<div class="mb-4">
<h6 class="text-muted">{{__("Temperature & Humidity Trends(This Month)")}} </h6>
</div>

<div class="row">

<div class="col-md-4 mb-4">
  <label>{{__("Start Date")}} </label>
  <input type="date" id="start_date" name="start_date" class="form-control">
</div>

<div class="col-md-4 mb-4">
  <label>{{__("End Date")}} </label>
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






<div class="card mb-4">
<div class="card-body">

<div>
    <h6 class="text-muted">{{__("Map View")}}</h6>
</div>

<h6> <i class="bi bi-geo-alt-fill color-3"></i> {{__("Active")}} <i class="bi bi-geo-alt-fill text-danger"></i> {{__("Inactive")}} </h6>
<div id="hivesMap"></div>

</div>

</div>





<div class="card mb-4">
    <div class="card-header bg-soft-success d-flex justify-content-between align-items-center">
        <h6 class="text-muted">Apiary Images</h6>

        <!-- Trigger upload -->
        <!-- all can upload apart from partner --> 
        @if(session('role')!=7)
        <button class="btn btn-sm btn-1" data-bs-toggle="modal" data-bs-target="#exampleModal">
          Add Images
        </button>
        @endif
    </div>

    <div class="card-body">
        <div class="row g-3">

            @forelse($images as $img)
                <div class="col-md-3 col-sm-6">
                    <div class="border rounded overflow-hidden position-relative">

                        <img 
                            src="{{ asset('assets/farm-images/'.$img->image) }}" 
                            class="img-fluid"
                            style="height:180px; width:100%; object-fit:cover;"
                        >

                        <div class="p-2">
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($img->created)->format('d M Y') }}
                            </small> <br />
                            <small class="text-muted">
                              {{$img->description}}
                            </small>
                              
                        </div>

                        <!-- Optional delete -->
                        <div class="position-absolute top-0 end-0 m-1">
                          
                            <button onclick="delete_image({{$img->id}})" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>

                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">
                    No images uploaded yet
                </div>
            @endforelse

        </div>
    </div>
</div>








</div>
</div>


</body>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


@include('layouts/foot')
</html>



<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"> {{__('Upload Images')}} </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
         <form method="POST" id="form1" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="farm_id" value="{{ $farm->id }}">

            <div class="mb-3">
                <label class="form-label">Select Images</label>
                <input type="file" name="images[]" class="form-control" multiple accept="image/*" required>
                <small class="text-muted">
                    You can upload multiple images (JPG, PNG)
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Image Description (Optional)</label>
                <textarea class="form-control" name="description" rows="2"
                    placeholder="e.g. Apiary view, hive inspection, farm entrance"></textarea>
            </div>

            <button class="btn btn-1">
                Upload Images
            </button>
        </form>

      </div>



    </div>
  </div>
</div>





<script>

const farm_id = @json($farm->id)

document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/upload-farm-images', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)
      if(response.status=='success'){
        hideLoader()

       
       Swal.fire({
    position: "center",
    icon: "success",
    title: "Success",
    text: response.message,
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
    didClose: () => {
        window.location.href = "/view-farm/"+farm_id;
    }
});    

      }else{
        hideLoader()

        Swal.fire({
  title: "Error",
  text: response.message,
  icon: "error",
  confirmButtonText : 'Try again'
});
        
      }

    } else {
      hideLoader()
      //console.log(xhr.status)
    }
  };

  xhr.onerror = function () {

  };

  xhr.send(formData);
});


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
function delete_image(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete this image?',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_image_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_image_now(id){
const url = '/delete-farm-image';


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
timer: 1000,
timerProgressBar: true,
didClose: () => {
window.location.href = "/view-farm/"+farm_id;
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
let hives = @json($hives);

console.log('here', hives); // Better logging

function show_first_hive(hive){
    get_hive_details(hive.id, hive.name);  
}

if (hives.length > 0) {
    let firstHive = hives[0];
    show_first_hive(firstHive);
}






function get_hive_details(hive_id, name) {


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

<h6 class="text-muted">Current Weather Conditions - <b class="badge bg-success">${name}</b> </h5>

<div class="row text-center">

<!-- Temperature -->
<div class="col-md-2 mb-2">
<div class="p-3 border-1 rounded">
<i class="bi bi-thermometer-half fs-3 text-danger"></i>
<h6 class="mt-2 mb-1">Temp</h6>
<p class="mb-0 fw-bold">${device.temperature} °C</p>
</div>
</div>

<!-- Humidity -->
<div class="col-md-2 mb-2">
<div class="p-3 border-1 rounded">
<i class="bi bi-droplet-half fs-3 text-info"></i>
<h6 class="mt-2 mb-1">Humidity</h6>
<p class="mb-0 fw-bold">${device.humidity} %</p>
</div>
</div>

<!-- Network Status -->
<div class="col-md-2 mb-2">
<div class="p-3 border-1 rounded">
<i class="bi bi-wifi fs-3 ${device.network_status === 'active' ? 'text-success' : 'text-danger'}"></i>
<h6 class="mt-2 mb-1">Network</h6>
<p class="mb-0 fw-bold">${device.network_status}</p>
</div>
</div>

<!-- Signal Strength -->
<div class="col-md-2 mb-2">
<div class="p-3 border-1 rounded">
<i class="bi bi-signal fs-3 text-warning"></i>
<h6 class="mt-2 mb-1">Signal</h6>
<p class="mb-0 fw-bold">${device.signal_strength} dBm</p>
</div>
</div>

<!-- Battery Status -->
<div class="col-md-2 mb-2">
<div class="p-3 border-1 rounded">
<i class="bi bi-battery-half fs-3 text-secondary"></i>
<h6 class="mt-2 mb-1">Battery</h6>
<p class="mb-0 fw-bold">${device.battery_status}</p>
</div>
</div>

<!-- Battery Percentage -->
<div class="col-md-2 mb-2">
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
console.error(response.message);   
}


} else {
console.error(xhr.status);
}
}
};

xhr.send();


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
hivesMap.fitBounds(bounds, { padding: [50, 50], maxZoom: 13 });
} else {
hivesMap.setView([5, 20], 3); // Africa fallback
}
}

show_map(hives)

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















