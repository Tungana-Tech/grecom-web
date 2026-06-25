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

				<h5 class="text-muted"> {{__("Details")}} </h5>

				<form id="form1">
					@csrf
					<div class="row">

						<div class="col-md-6 mb-2">
							<label> {{__('Name')}} </label>
							<input type="text" name="name" class="form-control" required value="{{$farmer->name}}">
							<input type="hidden" name="id" value="{{$farmer->id}}">
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Gender')}}</label>
							<select class="form-select" name="gender" required>
								<option @if($farmer->gender=='Male') selected @endif >Male</option>
								<option @if($farmer->gender=='Female') selected @endif >Female</option>
								<option @if($farmer->gender=='Other') selected @endif >Other</option>
							</select>
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Date of Birth')}}</label>
							<input type="date" name="dob" class="form-control" value="{{$farmer->dob}}">
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('National ID/Passport')}}</label>
							<input type="text" name="national_id" class="form-control" value="{{$farmer->national_id}}">
						</div>

						<div class="col-md-12 mb-2">
							<label>{{__('Profile Photo')}}</label>
							<input type="file" name="photo" class="form-control">
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__('Category')}}</label>
							<select class="form-select" name="category" required>
								<option  @if($farmer->category=='Independent') selected @endif>Independent</option>
								<option @if($farmer->category=='Cluster Member') selected @endif>Cluster Member</option>
								<option  @if($farmer->category=='Cooperative Member') selected @endif>Cooperative Member</option>
								<option @if($farmer->category=='Cluster & Cooperative Member') selected @endif>Cluster & Cooperative Member</option>
							</select>
						</div>


							<div class="col-md-6 mb-2">
							<label>{{__('Cluster')}}</label>
							<select class="form-select" name="cluster_id" required>
								<option value="">--Choose cluster--</option>
								@foreach($clusters as $c)
								<option value="{{$c->id}}" @if($farmer->cluster_id==$c->id) selected @endif >{{$c->name}}</option>
								@endforeach
							</select>
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__('Cooperative')}}</label>
							<select class="form-select" name="cooperative_id">
								<option value="">--Choose cooperative--</option>
								@foreach($cooperatives as $c)
								<option value="{{$c->id}}"  @if($farmer->cooperative_id==$c->id) selected @endif >{{$c->name}}</option>
								@endforeach
							</select>
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__('Phone')}}</label>
							<input type="text" name="phone" class="form-control" required value="{{$farmer->phone}}">
						</div>

						


						<div class="col-md-6 mb-2">
							<label>{{__('Province')}}</label>
							<select class="form-select" name="province_id" id="province_id" required onchange="get_cities()">
								<option value="">--Choose province--</option>
								@foreach($provinces as $p)
								<option value="{{$p->id}}"  @if($farmer->province_id==$p->id) selected @endif >{{$p->name}}</option>
								@endforeach
							</select>
						</div>


							<div class="col-md-6 mb-2">
							<label>{{__('City')}}</label>
							<select class="form-select" name="city" id="cities_div">
							</select>
						</div>

						<div class="col-md-12 mb-2">
							<label>{{__('Address')}}</label>
							<input type="text" name="address" class="form-control" value="{{$farmer->address}}">
						</div>

						<div class="col-md-12 mb-2">
							<label>{{__('Preferred Payment Method')}}</label>
							<select class="form-select" name="payment_method">
								<option @if($farmer->payment_method=='MOBILE MONEY') selected @endif  >MOBILE MONEY</option>
								<option @if($farmer->payment_method=='CASH') selected @endif >CASH</option>
								<option @if($farmer->payment_method=='BANK TRANSFER') selected @endif >BANK TRANSFER</option>
							</select>
						</div>

						<div class="col-md-12 mb-2">
							<label>{{__('Payment Reference')}}</label>
							<textarea class="form-control" name="payment_reference" rows="4">{{$farmer->payment_reference}}</textarea>
						</div>

						<div class="col-md-12 mt-2">
							<button class="btn btn-1">{{__('Update')}}</button>
						</div>
						
					</div>
				</form>
				
			</div>
			
		</div>





<div class="card mb-4">
			<div class="card-body">

				<h5 class="text-muted">{{__("Password & Security")}}</h5>

				<form id="form2">
					@csrf
					<div class="row">

						<div class="col-md-12 mb-2">
							<label> {{__('Password')}} </label>
							<input type="password" name="password" class="form-control" required value="">
							<input type="hidden" name="id" value="{{$farmer->id}}">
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

  xhr.open('POST', '/edit-farmer-now', true);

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
document.getElementById('form2').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/update-farmer-password', true);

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
let city = @json($farmer->city);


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
	let selected = ''
	if(city==data.id){
		selected = 'selected'
	}else{
		selected = ''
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







