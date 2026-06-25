<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

<div class="col-md-12">


<div class="card mb-4">
<div class="card-body">

<div class="row align-items-center mb-4">

<!-- Left: Title -->
<div class="col-md-6 mb-2 mb-md-0">
<h5 class="text-muted mb-0">
{{ __('Devices') }}
</h5>
</div>

<!-- Right: Actions -->
<div class="col-md-6">
<div class="d-flex flex-wrap justify-content-md-end gap-2">

<!-- Search -->
<form method="GET" class="input-group input-group-sm" style="max-width: 240px;">
<span class="input-group-text">
<i class="bi bi-search"></i>
</span>
<input
type="search"
name="searchq"
class="form-control"
placeholder="Search by Device #"
value="{{ request('searchq') }}"
>
<a href="/view-devices" class="btn btn-sm btn-danger">x</a>
</form>

<!-- Export -->
<a href="{{ route('export-farmers', ['searchq' => request('searchq')]) }}"
class="btn btn-sm btn-outline-secondary">
<i class="bi bi-file-earmark-excel"></i>
{{__("Export")}}
</a>

<!-- Actions Dropdown -->
<div class="dropdown">
<button
class="btn btn-sm btn-light dropdown-toggle"
data-bs-toggle="dropdown"
aria-expanded="false">
<i class="bi bi-three-dots-vertical"></i>
</button>

<ul class="dropdown-menu dropdown-menu-end">
<li>
<a class="dropdown-item" href="/register-device">
<i class="bi bi-person-plus me-2"></i>
{{__("Register Device")}}
</a>
</li>
</ul>
</div>

</div>
</div>

</div>

<div class="table-responsive">

<table class="table table-borderless table-striped">

<thead>
<tr>
<th> {{__("Device#")}}</th> <th> {{__("Name")}}</th> <th> {{__("Status")}}</th> <th> {{__("Connection")}}</th> <th> {{__('Created On')}} </th> <th class="text-end"> {{__('Action')}}  </th>
</tr>
</thead>

<body>
@foreach($devices as $d)
<tr>
<td> <a  href="/edit-device/{{$d->id}}" class="color-3 fw-bold">{{$d->device_id}}</a> </td>
<td> <strong> {{$d->name}}  </strong>  </td>


<td> 
<span @if ($d->status=='Active') class="badge bg-success w-100" @endif @if ($d->status=='Inactive') class="badge bg-danger w-100" @endif >
{{__($d->status)}} 
</span>
</td>


<td> 
@if($d->assignment_id)
<span class="badge bg-success w-100"> <i class="bi bi-check"></i>  {{__("Connected to")}} {{$d->hive_name}}</span>
@endif
@if(!$d->assignment_id)
<span class="badge bg-danger w-100"> <i class="bi bi-x"></i> {{__("Not connected")}} </span>
@endif
</td>

<td>
	{{ \Carbon\Carbon::parse($d->created)->format('d M Y') }}

</td>

<td class="text-end">
	@if(!$d->assignment_id)
	<a href="/connect-device-to-hive/{{$d->device_id}}" @if($d->status=='Inactive') disabled @endif class="btn btn-sm btn-1">{{__("Connect")}}</a>
	@endif
	@if($d->assignment_id)
	<button class="btn btn-sm btn-2" onclick="disconnect_device('{{$d->hive_id}}', '{{$d->device_id}}' )">{{__("Disconnect")}}</button>
	@endif


	<label class="dropdown">
<button
class="btn btn-sm btn-light dropdown-toggl"
data-bs-toggle="dropdown"
aria-expanded="false">
<i class="bi bi-three-dots-vertical"></i>
</button>

<ul class="dropdown-menu dropdown-menu-end">

<li>
<a class="dropdown-item" href="/edit-device/{{$d->id}}">
{{__("Edit")}}
</a>
</li>

<li>
<button onclick="delete_device({{$d->id}})" class="dropdown-item text-danger">
{{__("Delete")}}
</button>
</li>

</ul>
</label>

</td>

</tr>
@endforeach
</body>

</table>

</div>

<!-- Pagination Links -->
<div class="d-flex justify-content-center">
{{ $devices->links('pagination::bootstrap-5') }}
</div>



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
function delete_device(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete device.This action cannot be undone',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_device_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>




<script>
function delete_device_now(id){
const url = '/delete-device-now';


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
window.location.href = "/view-devices";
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
window.location.href = "/view-devices";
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







