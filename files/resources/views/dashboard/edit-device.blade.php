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

				<h5 class="text-muted"> {{__('Sensor Details')}} </h5>

				<form id="form1">
					@csrf
					<div class="row">

						<div class="col-md-6 mb-2">
							<label> {{__('Name')}} </label>
							<input type="text" name="name" class="form-control" value="{{$device->name}}">
              <input type="hidden" name="id" value="{{$device->id}}">
						</div>

							<div class="col-md-6 mb-2">
							<label>{{__('Sensor ID')}}</label>
							<input type="text" name="device_id" class="form-control" required value="{{$device->device_id}}">
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__('Status')}}</label>
							<select class="form-select" name="status" required>
								<option @if($device->status=='Active') selected @endif >Active</option>
								<option @if($device->status=='Inactive') selected @endif >Inactive</option>
							</select>
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Latitude')}}</label>
							<input type="text" name="latitude" class="form-control" id="latitude" value="{{$device->latitude ?? ''}}">
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Longitude')}}</label>
							<input type="text" name="longitude" class="form-control" id="longitude" value="{{$device->longitude ?? ''}}">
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

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/edit-device-now', true);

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

    } else {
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






