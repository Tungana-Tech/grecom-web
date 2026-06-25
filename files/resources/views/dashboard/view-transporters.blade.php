<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

	<div class="col-md-12">


		<div class="card mb-4">
			<div class="card-body">

        <div class="row">

  <div class="col-md-6">
  <h5 class="text-muted mb-4"> {{__('Transporters')}} </h5>
  
  </div>


      <div class="col-md-6 text-end mb-4">

        <div class="d-flex flex-wrap justify-content-md-end gap-2">

            <!-- Search -->
            <form method="GET" class="input-group input-group-sm">
                
                <input type="date" name="from_date" class="form-control">
                <input type="date" name="to_date" class="form-control">

                <input
                    type="search"
                    name="searchq"
                    class="form-control"
                    placeholder="Search by Name"
                    value="{{ request('searchq') }}"
                >
                <button class="btn btn-1 btn-sm">{{__("Search")}}</button>
                <a href="/view-transporters" class="btn btn-sm btn-danger">x</a>
            </form>

    
        </div>
    
  </div>
  
</div>

        <div class="table-responsive">
          <table class="table table-striped">

            <thead>
              <tr>
                <th> {{__('Transporter#')}}</th> <th> {{__('Name')}}</th> <th> {{__('National ID/Company Reg No.')}} </th>  <th> {{__('Email Address')}} </th> <th> {{__('Phone Number')}} </th> <th> {{__('Vehicle Reg No.')}} </th>  <th> {{__('Vehicle Type')}} </th> <th class="text-end"> {{__('Action')}} </th> 
              </tr>
            </thead>

            <tbody>
              @foreach($transporters as $t)
              <tr>
              <td> <a class="fw-bold color-3" href="/transporter-logistics/{{$t->id}}"> {{$t->transporter_number}} </a> </td> <td> {{$t->name}} </td> <td> {{$t->national_id}} </td> <td> {{$t->email}} </td> <td> {{$t->phone}} </td> <td> {{$t->vehicle_registration_number}} </td> <td> {{$t->vehicle_type}} </td>
              <td class="text-end"> <a href="/transporter-logistics/{{$t->id}}" class="btn btn-1 btn-sm">{{__("Logistics")}}</a>

                  <label class="dropdown">
  <button class="btn dropdown-toggl" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="bi bi-three-dots-vertical"></i>
  </button>
  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
    <li><a class="dropdown-item" href="/edit-transporter/{{$t->id}}">{{__("Edit")}}</a></li>
    <li><button class="dropdown-item text-danger" onclick="delete_transporter('{{$t->id}}')">{{__("Delete")}}</button></li>
  </ul>
</label>

                </td>
              </tr>
              @endforeach
            </tbody>
            
          </table>
          
        </div>


				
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
function delete_transporter(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete this transporter.This action cannot be undone',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_transporter_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_transporter_now(id){
const url = '/delete-transporter-now';


const data = {
id: id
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

Swal.fire({
position: "center",
icon: "success",
title: "Success",
text: response.message,
showConfirmButton: false,
timer: 3000,
timerProgressBar: true,
didClose: () => {
window.location.href = "/view-transporters";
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






