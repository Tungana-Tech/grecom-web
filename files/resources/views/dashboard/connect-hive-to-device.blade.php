<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

<div class="col-md-4">


<div class="card mb-4">
<div class="card-body">

<h5 class="text-muted"> {{__('Connect')}} {{$hive->name}} </h5>

<form id="form1">
@csrf
<div class="row">

<div class="col-md-12 mb-2 mt-2">
<select required class="form-select" name="device_id" id="device_id" onchange="get_device_status()">
<option value="">--Choose Device--</option>
@foreach($devices as $d)
<option value="{{$d->device_id}}">{{$d->device_id}} - {{$d->name}}</option>
@endforeach
</select>
<input type="hidden" name="hive_id" value="{{$hive_id}}">

<div>
  <span id="device_status"></span>   
</div>


</div>




<div class="col-md-12 mt-2">
<button class="btn btn-1">{{__('Connect')}}</button>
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


showLoader()

xhr.open('POST', '/connect-hive-to-device-now', true);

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













