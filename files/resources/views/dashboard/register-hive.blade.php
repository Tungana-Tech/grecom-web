<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

<div class="col-md-6">


<div class="card mb-4">
<div class="card-body">

<h5 class="text-muted"> {{__('Register Hive')}} </h5>

<form id="form1">
@csrf
<div class="row">

<div class="col-md-6 mb-2">
<label> {{__('Name')}} </label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-6 mb-2">
<label>{{__("Category")}}</label>
<select class="form-select" name="category" required>
<option>Traditional</option>
<option>Modern</option>
</select>
</div>



<div class="col-md-12 mb-2">
<label>{{__("Apiary")}}</label>
<select class="form-select" required name="farm_id" id="farm_id" onchange="get_farm_details()" required>
<option value="">--Choose Apiary--</option>
@foreach($farms as $f)
<option value="{{$f->id}}">{{$f->name}}</option>
@endforeach
</select>
<div id="farm_details"></div>
</div>

<div class="col-md-6 mb-2">
<label>{{__("Date Installed")}}</label>
<input type="date" name="date_installed" class="form-control">
</div>



<div class="col-md-6 mb-2">
<label>{{__("Status")}}</label>
<select class="form-select" name="status">
<option>Active</option>
<option>Inactive</option>
</select>
</div>


<div class="col-md-6 mb-2">
<label>{{__('Latitude')}}</label>
<input type="text" name="latitude" class="form-control" id="latitude">
</div>

<div class="col-md-6 mb-2">
<label>{{__('Longitude')}}</label>
<input type="text" name="longitude" class="form-control" id="longitude">
</div>


<div class="col-md-12 mb-2 mt-2">
<label>{{__("Connect Device")}} </label>
<select class="form-select" name="device_id" id="device_id" onchange="get_device_status()">
<option value="">--Choose Device--</option>
@foreach($devices as $d)
<option value="{{$d->device_id}}">{{$d->device_id}} - {{$d->name}}</option>
@endforeach
</select>

<div>
  <span id="device_status"></span>   
</div>


</div>




<div class="col-md-12 mt-2">
<button class="btn btn-1">{{__('Submit')}}</button>
</div>

</div>
</form>

</div>

</div>



</div>

</div>


</div>
</div>
</body>
@include('layouts/foot')
</html>



<script>
document.getElementById('form1').addEventListener('submit', function (e) {

e.preventDefault(); // prevent default form submission
var xhr = new XMLHttpRequest();
var formData = new FormData(this);
// Convert FormData to object for easy access
const data = Object.fromEntries(formData.entries());


if(!data.farm_id){
    Swal.fire({
title: "Error",
text: 'Choose Apiary',
icon: "error",
confirmButtonText : 'Try again'
});
    return
}

showLoader()

xhr.open('POST', '/save-hive', true);

xhr.onload = function () {
if (xhr.status >= 200 && xhr.status < 300) {

let response = JSON.parse(xhr.responseText)
//console.log(xhr.responseText)
if(response.status=='success'){


Swal.fire({
position: "center",
icon: "success",
title: "Success",
text: response.message,
showConfirmButton: false,
timer: 2000,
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
function get_farm_details() {
let farm_id = document.getElementById('farm_id').value;

if(!farm_id) {
//alert('Please select a farm');
    document.getElementById('farm_details').innerHTML = ''
return;
}

const xhr = new XMLHttpRequest();
const url = `/get-farm-details/${farm_id}`;

xhr.open("GET", url, true);

xhr.onreadystatechange = function () {
if (xhr.readyState === 4) {
if (xhr.status === 200) {

const response = JSON.parse(xhr.responseText);

if(response.status=='success'){
let details = response.details
if(details.latitude && details.longitude){
document.getElementById('latitude').value = details.latitude;
document.getElementById('longitude').value = details.longitude;
}else{
get_browser_location();
}

document.getElementById('farm_details').innerHTML = `<div class="table-responsive mb-3 mt-3 alert bg-light">
    
    <table class="table table-borderless table-sm">
        <tr>
        <th> Name </th> <td> ${details.name} </td>
        </tr>

        <tr>
        <th> Size </th> <td>  ${details.size}  hectares </td>
        </tr>

        <tr>
        <th> Location </th> <td>  ${details.city}, ${details.address}  </td>
        </tr>

    </table>

</div>`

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
</script>





<script>
function get_device_status() {
let device_id = document.getElementById('device_id').value;

if(!device_id) {
//alert('Please select a farm');
return;
}

const xhr = new XMLHttpRequest();
const url = `/get-device-status/${device_id}`;

xhr.open("GET", url, true);

xhr.onreadystatechange = function () {
if (xhr.readyState === 4) {
if (xhr.status === 200) {

const response = JSON.parse(xhr.responseText);

if(response.status=='success'){
document.getElementById('device_status').innerHTML = `
<div class="table-responsive mb-3 mt-3 alert bg-light border-success">
    
    <table class="table table-borderless table-sm">
        <tr>
        <th> Device# </th> <td> ${response.details.device_id} </td>
        </tr>

        <tr>
        <th> Name </th> <td>  ${response.details.name}  hectares </td>
        </tr>

        <tr>
        <th> Status </th> <td>  <span class="badge bg-success"> ${response.message} </span> </td>
        </tr>

    </table>

</div>
`
document.getElementById('device_id').value = device_id
}else{

    document.getElementById('device_status').innerHTML = `
    <div class="table-responsive mb-3 mt-3 alert bg-light border-danger">
    
    <table class="table table-borderless table-sm">
        <tr>
        <th> Device# </th> <td> ${response.details.device_id} </td>
        </tr>

        <tr>
        <th> Name </th> <td>  ${response.details.name}  hectares </td>
        </tr>

        <tr>
        <th> Status </th> <td> <span class="badge bg-danger"> ${response.message} </span> </td>
        </tr>

    </table>

</div>
`
document.getElementById('device_id').value = ''
   
}


} else {
document.getElementById('device_status').innerHTML = `
    <label class="badge bg-danger"><i class="bi bi-x"></i> ${response.message}</label>
`
document.getElementById('device_id').value = ''
}
}
};

xhr.send();
}
</script>


<script>
function get_browser_location() {
if (!navigator.geolocation) return;
navigator.geolocation.getCurrentPosition(function(pos) {
    var lat = document.getElementById('latitude');
    var lng = document.getElementById('longitude');
    if (!lat.value) lat.value = pos.coords.latitude.toFixed(6);
    if (!lng.value) lng.value = pos.coords.longitude.toFixed(6);
});
}
document.addEventListener('DOMContentLoaded', get_browser_location);
</script>













