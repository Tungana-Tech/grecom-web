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

				<h5 class="text-muted"> {{__('Edit User')}} </h5>

				<form id="form1" enctype="multipart/form-data">
					@csrf
					<div class="row">

						<div class="col-md-6 mb-2">
							<label> {{__('Name')}} </label>
							<input type="text" name="name" class="form-control" required value="{{$user->name}}">
							<input type="hidden" name="id" class="form-control" required value="{{$user->id}}">
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Gender')}}</label>
							<select class="form-select" name="gender" required>
								<option @if($user->gender=='Male') selected @endif >Male</option>
								<option @if($user->gender=='Female') selected @endif >Female</option>
								<option @if($user->gender=='Other') selected @endif >Other</option>
							</select>
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Date of Birth')}}</label>
							<input type="date" name="dob" class="form-control" value="{{$user->dob}}">
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('National ID/Passport')}}</label>
							<input type="text" name="national_id" class="form-control" value="{{$user->national_id}}">
						</div>

						<div class="col-md-12 mb-2">
							<label>{{__('Profile Photo')}}</label>
							<input  type="file" name="photo" class="form-control">
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__('Phone')}}</label>
							<input type="text" name="phone" class="form-control" required value="{{$user->phone}}">
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Email')}}</label>
							<input type="email" name="email" class="form-control" required value="{{$user->email}}">
						</div>

					

						<div class="col-md-12 mb-2">
							<label>{{__('Address')}}</label>
							<input type="text" name="address" class="form-control" value="{{$user->address}}">
						</div>


						<div class="col-md-12 mb-2">
							<label>{{__('Role')}}</label> <br />
							<input type="radio" name="role" value="0" @if($user->role==0) checked @endif onchange="toggleCenterField(this)"> Admin <br />
							<input type="radio" name="role" value="2" @if($user->role==2) checked @endif onchange="toggleCenterField(this)"> Account Officer <br />
							<input type="radio" name="role" value="3" @if($user->role==3) checked @endif onchange="toggleCenterField(this)"> Sensitization Agent <br />
							<input type="radio" name="role" value="4" @if($user->role==4) checked @endif onchange="toggleCenterField(this)"> Lab Technician <br />
							<input type="radio" name="role" value="5" @if($user->role==5) checked @endif onchange="toggleCenterField(this)"> Log Manager <br />
							<input type="radio" name="role" value="6" @if($user->role==6) checked @endif onchange="toggleCenterField(this)"> Cluster/Cooperative Rep <br />
						</div>

						<div class="col-md-12 mb-2" id="center_field" style="display:{{$user->role==6 ? 'block' : 'none'}};">
							<label>{{__('Collection Center')}}</label>
							<select class="form-select" name="center_id">
								<option value="">-- {{__('Select Center')}} --</option>
								@foreach($centers as $c)
								<option value="{{$c->id}}" @if(isset($user->center_id) && $user->center_id==$c->id) selected @endif>{{$c->name}}</option>
								@endforeach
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



<div class="col-md-4 mb-4">

	<div class="card">
		<div class="card-body">

			<h5 class="text-muted mb-4">{{__("Udate Password")}}</h5>

			<form id="form2">
			@csrf

			<div class="mb-2">
				<label>{{__("New Password")}}</label>
				<input type="password" name="password" class="form-control" placeholder="Enter new password">
				<input type="hidden" name="id" value="{{$user->id}}">
			</div>

			<div>
				<button class="btn btn-1">{{__("Update")}}</button>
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
function toggleCenterField(radio) {
    document.getElementById('center_field').style.display = radio.value == '6' ? 'block' : 'none';
}
</script>

<script>
document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/update-user', true);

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
document.getElementById('form2').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/update-user-password', true);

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






