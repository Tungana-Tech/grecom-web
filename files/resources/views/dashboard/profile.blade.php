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

						<div class="row">

					<div class="col-md-6 mb-2">
						@if(session('photo'))
				<div>
					<label style="background-image: url('assets/profile-photos/{{session('photo')}}'); height: 100px; width: 100px; background-size: cover; background-position: center; border-radius: 100%; border: solid 2px #f0f0f0; "></label>
				</div>
				@else
				<label class="alert alert-warning mt-4">
					{{__("You have not uploaded your profile photo.Upload your profile photo to make your account outstanding")}}
				</label>
				@endif

				<div>
					<h5 class="text-muted"> {{ session('name') }} </h5>
				</div>

					</div>


					<div class="col-md-6 text-end mb-2">
						<small class="badge bg-warning text-dark">
    Last login : 
    {{ \Carbon\Carbon::parse(session('last_login_date'))->format('d M Y') }}
</small>

					</div>
					
				</div>

				
			</div>
			
		</div>


		<div class="card mb-4">
			<div class="card-body">


				<form id="form1">
					@csrf
					<div class="row">

						
						<div class="col-md-12 mb-2">
							<label>{{__('Profile Photo')}}</label>
							<input type="file" name="photo" class="form-control">
						</div>

						<div class="col-md-6 mb-2">
							<label> {{__('Name')}} </label>
							<input type="text" name="name" class="form-control" value="{{session('name')}}">
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Phone')}}</label>
							<input type="text" name="phone" class="form-control" value="{{session('phone')}}">
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('National ID')}}</label>
							<input type="text" name="national_id" class="form-control" value="{{session('national_id')}}">
						</div>


						@if(session('role')==1)
						<div class="col-md-6 mb-2">
							<label>{{__('Province')}}</label>
							<select class="form-select" name="province_id" id="province_id" required onchange="get_cities()">
								<option value="">--Choose province--</option>
								@foreach($provinces as $p)
								<option @if($p->id==session('province_id')) selected @endif value="{{$p->id}}">{{$p->name}}</option>
								@endforeach
							</select>
						</div>
						@endif


						@if(session('role')==1)
						<div class="col-md-6 mb-2">
							<label>{{__('City')}}</label>
							<select class="form-select" name="city" id="cities_div">
							</select>
						</div>
						@endif


						@if(session('role')==7)
						<div class="col-md-6 mb-2">
							<label>{{__('Organization Name')}}</label>
							<input type="text" name="organization_name" class="form-control" value="{{session('organization_name')}}" required>
						</div>
						@endif


						@if(session('role')==7)
						<div class="col-md-6 mb-2">
							<label>{{__('Country')}}</label>

							<select class="form-select" name="country">
    <option value="">Select Country</option>

    @foreach($countries['countries'] as $country)
        <option value="{{ $country['name'] }}" @if($country['name']==session('country')) selected @endif  >
            {{ $country['name'] }}
        </option>
    @endforeach
</select>


						</div>
						@endif



						<div class="col-md-6 mb-2">
							<label>{{__('Address')}}</label>

							<input type="text" name="address" class="form-control" value="{{session('address')}}">
						</div>

						@if(session('role')==1)
						<div class="col-md-12 mb-2">
							<label>{{__('Preferred Payment Method')}}</label>
							<select class="form-select" name="payment_method">
								<option @if(session('payment_method')=='MOBILE MONEY') selected @endif>MOBILE MONEY</option>
								<option @if(session('payment_method')=='CASH') selected @endif >CASH</option>
								<option @if(session('payment_method')=='BANK TRANSFER') selected @endif >BANK TRANSFER</option>
							</select>
						</div>

						<div class="col-md-12 mb-2">
							<label>{{__('Payment Reference')}}</label>
							<textarea class="form-control" name="payment_reference" rows="4">{{session('payment_reference')}}</textarea>
						</div>
						@endif



						<div class="col-md-12 mt-2">

							<button class="btn btn-1">{{__('Update')}}</button>
						</div>
						
					</div>
				</form>
				
			</div>
			
		</div>



		<div class="card">
			<div class="card-body">

				<h5 class="text-muted"> {{__('Password')}} </h5>

				<form id="form2">
					@csrf
					<div class="row">

						<div class="col-md-12 mb-2">
							<label>{{__('Password')}}</label>
							<input required type="password" name="password" class="form-control">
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

  xhr.open('POST', '/update-profile', true);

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
    timer: 1000,
    timerProgressBar: true,
    didClose: () => {
        window.location.href = "";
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
document.getElementById('form2').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/update-password', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)
      if(response.status=='success'){

         Swal.fire({
  title: "Success",
  text: response.message,
  icon: "success",
  confirmButtonText : 'Close'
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
let city_id = @json( session('city_id') );

	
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

let selected = '';

cities.forEach((data) => {
		if(city_id==data.id){
			selected = 'selected'
		}else{
			selected  = ''
		}
            cities_div += `<option ${selected} value="${data.id}">${data.name}</option>`;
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

get_cities()

</script>




