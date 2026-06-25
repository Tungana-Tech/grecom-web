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

				<h5 class="text-muted"> {{__('Register Transporter')}} </h5>

				<form id="form1">
					@csrf
					<div class="row">

						<div class="col-md-6 mb-2">
							<label> {{__('Name')}} </label>
							<input type="text" name="name" class="form-control" placeholder="Individual or company" required value="{{$transporter->name}}">
              <input type="hidden" name="id" value="{{$transporter->id}}" >
						</div>

							<div class="col-md-6 mb-2">
							<label>{{__('National ID/Company Registration No.')}}</label>
							<input type="text" name="national_id" class="form-control" required value="{{$transporter->national_id}}">
						</div>


              <div class="col-md-6 mb-2">
              <label>{{__('Phone Number')}}</label>
              <input type="text" name="phone" class="form-control" required value="{{$transporter->phone}}">
            </div>


              <div class="col-md-6 mb-2">
              <label>{{__('Email Address')}}</label>
              <input type="email" name="email" class="form-control" value="{{$transporter->email}}">
            </div>

              <div class="col-md-6 mb-2">
              <label>{{__('Vehicle Registration No.')}}</label>
              <input type="text" name="vehicle_registration_number" class="form-control" required value="{{$transporter->vehicle_registration_number}}">
            </div>


						<div class="col-md-6 mb-2">
							<label>{{__('Vehicle Type')}}</label>
							<select class="form-select" name="vehicle_type" required>
								<option @if($transporter->vehicle_type=='Pickup') selected @endif >Pickup</option>
								<option @if($transporter->vehicle_type=='Truck') selected @endif >Truck</option>
                <option @if($transporter->vehicle_type=='Motorbike') selected @endif >Motorbike</option>
							</select>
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

  xhr.open('POST', '/edit-transporter-now', true);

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
        window.location.href = "/view-transporters";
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






