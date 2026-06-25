<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

	<div class="col-md-4">


		<div class="card mb-4">
			<div class="card-body">

				<h5 class="text-muted"> {{__('Connect')}} {{$device->name ?? null }} </h5>

				<form id="form1">
					@csrf
					<div class="row">

						<div class="col-md-12 mb-2 mt-2">
							<select class="form-select" name="hive_id" id="hive_id" required onchange="hive_details()">
								<option value="">--Choose Hive</option>
                @foreach($hives as $h)
                <option value="{{$h->id}}">{{$h->name}}</option>
                @endforeach
							</select>
              <input type="hidden" name="device_id" value="{{$device_id}}">

              <div id="hive_status"></div>

						</div>




						<div class="col-md-12 mt-2">
							<button class="btn btn-1">{{__('Connect')}}</button>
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

  xhr.open('POST', '/connect-device-to-hive-now', true);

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
        window.location.href = "/view-devices";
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
function hive_details() {
let hive_id = document.getElementById('hive_id').value;

if(!hive_id) {
return
}

const xhr = new XMLHttpRequest();
const url = `/get-hive-details-ajax/${hive_id}`;

xhr.open("GET", url, true);

xhr.onreadystatechange = function () {
if (xhr.readyState === 4) {
if (xhr.status === 200) {

const response = JSON.parse(xhr.responseText);

if(response.status=='success'){
let hive_details = response.hive_details

if(hive_details.device_id){
  //has device

document.getElementById('hive_status').innerHTML = `
    <div class="table-responsive mb-3 mt-3 alert bg-light border-danger">
    
    <table class="table table-borderless table-sm">
        <tr>
        <th> Name </th> <td> ${hive_details.name} </td>
        </tr>

        <tr>
        <th> Category </th> <td>  ${hive_details.category}  hectares </td>
        </tr>

        <tr>
        <th> Status </th> <td> <span class="badge bg-danger">Hive is already connected</span> </td>
        </tr>

    </table>

</div>`

document.getElementById('hive_id').value = ''

}else{
  //no device 
  document.getElementById('hive_status').innerHTML = `
    <div class="table-responsive mb-3 mt-3 alert bg-light border-success">
    
    <table class="table table-borderless table-sm">
        <tr>
        <th> Name </th> <td> ${hive_details.name} </td>
        </tr>

        <tr>
        <th> Category </th> <td>  ${hive_details.category}  hectares </td>
        </tr>

        <tr>
        <th> Status </th> <td> <span class="badge bg-success">Okay to connect</span> </td>
        </tr>

    </table>

</div>`
}

}else{
//error
}


}else{
console.error(response.message);   
}


} else {
console.error(xhr.status);
}
}

xhr.send();


}

</script>








