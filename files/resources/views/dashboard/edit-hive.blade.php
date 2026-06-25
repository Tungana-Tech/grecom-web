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

<h5 class="text-muted"> {{__('Details')}} </h5>

<form id="form1">
@csrf
<div class="row">

<div class="col-md-6 mb-2">
<label> {{__('Name')}} </label>
<input type="text" name="name" class="form-control" required value="{{$hive->name}}">
<input type="hidden" name="id" value="{{$hive->id}}">
</div>

<div class="col-md-6 mb-2">
<label>{{__("Category")}}</label>
<select class="form-select" name="category" required>
<option @if($hive->category=='Traditional') selected @endif >Traditional</option>
<option @if($hive->category=='Modern') selected @endif >Modern</option>
</select>
</div>


<div class="col-md-6 mb-2">
<label>{{__("Date Installed")}}</label>
<input type="date" name="date_installed" class="form-control" value="{{$hive->date_installed}}">
</div>



<div class="col-md-6 mb-2">
<label>{{__("Status")}}</label>
<select class="form-select" name="status">
<option @if($hive->status=='Active') selected @endif >Active</option>
<option @if($hive->status=='Inactive') selected @endif >Inactive</option>
</select>
</div>


<div class="col-md-6 mb-2">
<label>{{__('Latitude')}}</label>
<input type="text" name="latitude" class="form-control" id="latitude" value="{{$hive->latitude}}">
</div>

<div class="col-md-6 mb-2">
<label>{{__('Longitude')}}</label>
<input type="text" name="longitude" class="form-control" id="longitude" value="{{$hive->longitude}}">
</div>



<div class="col-md-12 mt-2">
<button class="btn btn-1">{{__('Update')}}</button>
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

xhr.open('POST', '/edit-hive-now', true);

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
