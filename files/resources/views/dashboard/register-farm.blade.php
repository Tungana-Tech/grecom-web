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

				<h5 class="text-muted"> {{__('Register Apiary')}} </h5>

				<form id="form1">
					@csrf
					<div class="row">

						<div class="col-md-6 mb-2">
							<label> {{__('Name')}} </label>
							<input type="text" name="name" class="form-control" required>
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__("Size(hectares)")}}</label>
							<input type="number" min="1" name="size" class="form-control">
						</div>

						<div class="col-md-12 mb-2 mt-2">
							<label class="fw-semibold">{{__('Hive Counts by Type')}}</label>
						</div>

						<div class="col-md-4 mb-2">
							<label>{{__('Langstroth')}}</label>
							<input type="number" min="0" name="hive_langstroth" class="form-control hive-count" value="0" oninput="update_total()">
						</div>

						<div class="col-md-4 mb-2">
							<label>{{__('Kenya Top Bar')}}</label>
							<input type="number" min="0" name="hive_ktb" class="form-control hive-count" value="0" oninput="update_total()">
						</div>

						<div class="col-md-4 mb-2">
							<label>{{__('Log Hive')}}</label>
							<input type="number" min="0" name="hive_log" class="form-control hive-count" value="0" oninput="update_total()">
						</div>

						<div class="col-md-6 mb-2">
							<label class="fw-semibold">{{__('Total Hives')}} <small class="text-muted">({{__('auto-calculated')}})</small></label>
							<input type="number" name="total_hives" id="total_hives" class="form-control bg-light" value="0" readonly>
						</div>


					

                        <div class="col-md-6 mb-2">
                            <label>{{__('Province')}}</label>
                            <select class="form-select" name="province_id" required id="province_id" required onchange="get_cities()">
                                <option value="">--Choose province--</option>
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




						<div class="col-md-12 mb-2">
							<label>{{__('Address')}}</label>
							<input type="text" name="address" class="form-control" placeholder="Ward,village.etc">
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Latitude')}}</label>
							<input type="text" name="latitude" class="form-control" id="latitude">
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Longitude')}}</label>
							<input type="text" name="longitude" class="form-control" id="longitude">
						</div>

                        <div class="col-md-12 mb-2 mt-2">
                            <label>{{__('Do you want to assign this apiary to a beekeeper?')}}</label> <br />

                            <input type="radio" name="assign_farmer" id="assign_farmer_yes" value="yes" checked onchange="switch_farmer()"> {{__("Yes")}} <br />

                            <input type="radio" name="assign_farmer" id="assign_farmer_no" value="no" onchange="switch_farmer()"> {{__("No")}}
 
                        </div>
						
					</div>


                    <div class="card mt-3 mb-2" style="display:block;" id="farmers_div">
                        <div class="card-body">
                            <h5 class="text-muted"> {{__('Assign Beekeeper')}}</h5>
                            <div class="mb-2">
                                <label>{{__('Choose Beekeeper')}} </label>
                                <select class="form-select" name="farmer_id">
                                    @foreach($farmers as $f)
                                    <option value="{{$f->id}}">{{$f->farmer_number}} - {{$f->name}}</option>
                                    @endforeach
                                </select>
                            </div>


                        <div class="mb-2">
                        <label> {{ __("Partner") }} </label>
                        <select class="form-select" name="partner_id">
                            <option value=""> {{ __("Choose partner") }} </option>
                            @foreach($partners as $p)
                            <option value="{{$p->id}}"> {{ $p->organization_name }} </option>
                            @endforeach
                        </select>
                            
                        </div>



                            <div class="mt-3">
                                <p>{{__("Cannot find beekeeper?")}} <a href="/register-farmer" class="btn btn-outline-secondary btn-sm">{{__("Register Here")}}</a> </p>
                            </div>
                        </div>
                        
                    </div>




                    <div class="mt-2">
                            <button class="btn btn-1">{{__('Submit')}}</button>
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

  xhr.open('POST', '/save-farm', true);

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
        window.location.href = "/view-farms";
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
document.addEventListener('DOMContentLoaded', function() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                // Auto-fill the form fields
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
            },
            function(error) {
                    Swal.fire({
  title: "Error",
  text: "Unable to get your location. Please enable location services.",
  icon: "error",
  confirmButtonText : 'Try again'
});
            }
        );
    } else {
            Swal.fire({
  title: "Error",
  text: "Geolocation is not supported by your browser.",
  icon: "error",
  confirmButtonText : 'Try again'
});
    }
});
</script>



<script>
function update_total() {
    const counts = document.querySelectorAll('.hive-count');
    let total = 0;
    counts.forEach(input => { total += parseInt(input.value) || 0; });
    document.getElementById('total_hives').value = total;
}
</script>


<script>
function switch_farmer() {
    const value = document.querySelector(
        'input[name="assign_farmer"]:checked'
    ).value;


    if (value === 'yes') {
        // show farmer section
        document.getElementById('farmers_div').style.display = 'block'
    } else {
        // hide farmer section
        document.getElementById('farmers_div').style.display = 'none'
    }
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








