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


		<div class="card mb-4 h-100">
			<div class="card-body">

				<div class="row align-items-center mb-4">

    <!-- Left: Title -->
    <div class="col-md-6 mb-2 mb-md-0">
        <h5 class="text-muted mb-0">
            {{ __('Partners') }}
        </h5>
    </div>

    <!-- Right: Actions -->
    <div class="col-md-6">
        <div class="d-flex flex-wrap justify-content-md-end gap-2">

            <!-- Search -->
            <form method="GET" class="input-group input-group-sm" style="max-width: 240px;">
                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>
                <input
                    type="search"
                    name="searchq"
                    class="form-control"
                    placeholder="Search by Name"
                    value="{{ request('searchq') }}"
                >
                <a href="/view-partners" class="btn btn-sm btn-danger">x</a>
            </form>

            <a href="/recycle-bin" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-recycle"></i> {{__('Recycle Bin')}}
            </a>

        </div>
    </div>

</div>


				

				<div class="table-responsiv">

					<table class="table table-striped">

						<thead>
							<tr>
								 <th> {{__("Photo")}}</th>  <th> {{__("Name")}}</th>    <th> {{__('Email')}} </th> <th> {{__('Phone')}} </th>  <th> {{__('Status')}} </th>  <th> {{ __("Organization Name") }} </th> <th> {{__('TFP (Funder)')}} </th> <th> {{__('Country')}} </th> <th> {{__('Address')}} </th>  <th class="text-end"> {{__('Action')}} </th>
							</tr>
						</thead>

						<body>
							@foreach($partners as $f)
							<tr>

                                <td>
                                 @if($f->photo && file_exists('assets/profile-photos/'.$f->photo))
    <img src="/assets/profile-photos/{{$f->photo}}" 
         style="height:30px; width:30px; border-radius:100%; border: solid 2px orange;" 
         class="shadow">
@else
    <img src="/assets/images/no-image.png" 
         style="height:30px; width:30px; border-radius:100%; border: solid 2px orange;" 
         class="shadow">
@endif
                                </td>

								<td> {{$f->name}} </td>
								<td> {{$f->email}} </td>
								<td> {{$f->phone}} </td>
                                <td>
                                    @if($f->active==1)
                                      <input type="checkbox" checked onclick="change_status({{$f->id}}, {{$f->active}})"> 
                                     <label class="badge bg-success">Active</label>
                                   
                                    @endif

                                    @if($f->active==0)
                                    <input type="checkbox" onclick="change_status({{$f->id}}, {{$f->active}})"> <label class="badge bg-danger">Inactive</label>
                                    @endif


                                </td>
								<td class="fw-bold"> {{$f->organization_name ?? '-' }} </td>
								<td> {{$f->tfp ?? '-'}} </td>
                                    <td> {{$f->country ?? '-'}} </td>
								<td> {{$f->address}} </td>

								<td class="text-end">

								<a href="/partner-projects/{{$f->id}}" class="btn btn-1 btn-sm">{{__("Apiaries")}}</a>
                                <button onclick="delete_partner({{$f->id}})" class="btn btn-danger btn-sm">{{__("Delete")}}</button>
								 
								</td>
							</tr>
							@endforeach
						</body>
						
					</table>
					
				</div>

				    <!-- Pagination Links -->
  <div class="d-flex justify-content-center">
    {{ $partners->links('pagination::bootstrap-5') }}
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
function delete_partner(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete partner.This action cannot be undone',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_partner_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>









<script>
function delete_partner_now(id){
const url = '/delete-partner-now';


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
timer: 1000,
timerProgressBar: true,
didClose: () => {
window.location.href = "/view-partners";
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






<script>
function change_status(id, active){
const url = '/change-account-status';


const data = {
id: id,
active : active
};


showLoader()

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
timer: 1000,
timerProgressBar: true,
didClose: () => {
window.location.href = "/view-partners";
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


