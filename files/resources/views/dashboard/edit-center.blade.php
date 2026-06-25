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

				<h5 class="text-muted"> {{__('Edit Center')}} </h5>

				<form id="form1">
					@csrf
					<div class="row">

						<div class="col-md-6 mb-2">
							<label> {{__('Name')}} </label>
							<input type="text" name="name" class="form-control" required value="{{$center->name}}">
              <input type="hidden" name="id" value="{{$center->id}}">
						</div>


              <div class="col-md-6 mb-2">
              <label>{{__('Province')}}</label>
              <select class="form-select" name="province_id" id="province_id" required onchange="get_cities()">
                <option value="">--Choose province--</option>
                @foreach($provinces as $p)
                <option @if($center->province_id==$p->id) selected @endif value="{{$p->id}}">{{$p->name}}</option>
                @endforeach
              </select>
            </div>



						<div class="col-md-6 mb-2">
              <label>{{__('City')}}</label>
              <select class="form-select" name="city" id="cities_div">
              </select>
            </div>

            <div class="col-md-6 mb-2">
              <label>{{__('Address/Region')}}</label>
              <input type="text" name="address" class="form-control" value="{{$center->address}}">
            </div>


						<div class="col-md-6 mb-2">
							<label>{{__('Type of Center')}}</label>
							<select class="form-select" name="center_type" required>
								<option @if($center->center_type=='Collection center') selected @endif >Collection center</option>
								<option @if($center->center_type=='Aggregation center') selected @endif>Aggregation center</option>
                <option @if($center->center_type=='Testing center') selected @endif>Testing center</option>
                <option @if($center->center_type=='Processing center') selected @endif>Processing center</option>
                <option @if($center->center_type=='Warehouse') selected @endif>Warehouse</option>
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

  xhr.open('POST', '/edit-center-now', true);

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
        window.location.href = "/view-centers";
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

let city = @json($center->city);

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
  let selected  = ''
  if(data.id==city){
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









