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

				<h5 class="text-muted"> {{__('Register Beekeeper')}} </h5>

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
							<input type="file" name="photo" class="form-control">
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__('Category')}}</label>
							<select class="form-select" name="category" required>
								<option>Independent</option>
								<option>Cluster Member</option>
								<option>Cooperative Member</option>
								<option>Cluster & Cooperative Member</option>
							</select>
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__('Cluster')}}</label>
							<select class="form-select" name="cluster_id" required>
								<option value="">--Choose cluster--</option>
								@foreach($clusters as $c)
								<option value="{{$c->id}}">{{$c->name}}</option>
								@endforeach
							</select>
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__('Cooperative')}}</label>
							<select class="form-select" name="cooperative_id">
								<option value="">--Choose cooperative--</option>
								@foreach($cooperatives as $c)
								<option value="{{$c->id}}">{{$c->name}}</option>
								@endforeach
							</select>
						</div>




						<div class="col-md-6 mb-2">
							<label>{{__('Phone')}}</label>
							<input type="text" name="phone" class="form-control" required>
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Email')}} <small class="text-muted">({{__('optional')}})</small></label>
							<input type="email" name="email" class="form-control">
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__('Province')}}</label>
							<select class="form-select" name="province_id" id="province_id" required onchange="get_cities()">
								<option value="">--{{__("Choose province")}}--</option>
								@foreach($provinces as $p)
								<option value="{{$p->id}}">{{$p->name}}</option>
								@endforeach
							</select>
						</div>



							<div class="col-md-6 mb-2">
							<label>{{__('City')}}</label>
							<select class="form-select" name="city" id="cities_div">
							</select>
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Address')}}</label>
							<input type="text" name="address" class="form-control">
						</div>


						<div class="col-md-12 mb-2">
							<label>{{__('Preferred Payment Method')}}</label>
							<select class="form-select" name="payment_method">
								<option>MOBILE MONEY</option>
								<option>CASH</option>
								<option>BANK TRANSFER</option>
								<option>OTHER</option>
							</select>
						</div>

						<div class="col-md-12 mb-2">
							<label>{{__('Payment Reference')}}</label>
							<textarea class="form-control" name="payment_reference" rows="4"></textarea>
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

  xhr.open('POST', '/save-farmer', true);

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
        window.location.href = "/view-farmers";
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
function get_cities(){

let province_id = document.getElementById('province_id').value

const url = '/get-province-cities';


const data = {
province_id : province_id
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

let cities_div = '';
let cities = response.cities;

cities.forEach((data) => {
            cities_div += `<option value="${data.id}">${data.name}</option>`;
        });


document.getElementById('cities_div').innerHTML = cities_div;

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






