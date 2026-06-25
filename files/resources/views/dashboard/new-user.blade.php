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

				<h5 class="text-muted"> {{__('New User')}} </h5>

				<form id="form1" enctype="multipart/form-data">
					@csrf
					<div class="row">

						<div class="col-md-6 mb-2">
							<label> {{__('Name')}} </label>
							<input type="text" name="name" class="form-control" required>
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Gender')}}</label>
							<select class="form-select" name="gender" required>
								<option>Male</option>
								<option>Female</option>
								<option>Other</option>
							</select>
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Date of Birth')}}</label>
							<input type="date" name="dob" class="form-control">
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('National ID/Passport')}}</label>
							<input type="text" name="national_id" class="form-control">
						</div>

						<div class="col-md-12 mb-2">
							<label>{{__('Profile Photo')}}</label>
							<input  type="file" name="photo" class="form-control">
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__('Phone')}}</label>
							<input type="text" name="phone" class="form-control" required>
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Email')}}</label>
							<input type="email" name="email" class="form-control" required>
						</div>

			

						<div class="col-md-12 mb-2">
							<label>{{__('Address')}}</label>
							<input type="text" name="address" class="form-control">
						</div>


						<div class="col-md-12 mb-2">
							<label>{{__('Role')}}</label> <br />
							<input type="radio" name="role" value="0" checked> Admin <br />
							<input type="radio" name="role" value="2"> Account Officer <br />
							<input type="radio" name="role" value="3"> Sensitization Agent <br />
							<input type="radio" name="role" value="4"> Lab Technician <br />
							<input type="radio" name="role" value="5"> Log Manager <br />
							<input type="radio" name="role" value="6"> Cluster/Cooperative Rep <br />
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

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/save-user', true);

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
        window.location.href = "/view-users";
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






