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

				<div class="row align-items-center mb-4">

    <!-- Left: Title -->
    <div class="col-md-6 mb-2 mb-md-0">
        <h5 class="text-muted mb-0">
            {{ __('Beekeepers') }}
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
                    placeholder="Search by Beekeeper #"
                    value="{{ request('searchq') }}"
                >
                <a href="/view-farmers" class="btn btn-sm btn-danger">x</a>
            </form>

            <!-- Export -->
            <a href="{{ route('export-farmers', ['searchq' => request('searchq')]) }}"
               class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-file-earmark-excel"></i>
                {{__("Export")}}
            </a>

            <!-- Actions Dropdown -->
            <div class="dropdown">
                <button
                    class="btn btn-sm btn-light dropdown-toggl"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="/register-farmer">
                            <i class="bi bi-person-plus me-2"></i>
                            {{__("Register Beekeeper")}}
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </div>

</div>


				

				<div class="table-responsive">

					<table class="table table-striped">

						<thead>
							<tr>
								<th> {{__("Beekeeper#")}}</th> <th> {{__("Photo")}}</th>  <th> {{__("Name")}}</th>    <th> {{__('Email')}} </th> <th> {{__('Phone')}} </th> <th> {{__('Status')}} </th>  <th> {{__('City')}} </th> <th> {{__('Province')}} </th>  <th> {{__('Address')}} </th> <th> {{__('Category')}} </th> <th class="text-end"> {{__('Action')}} </th>
							</tr>
						</thead>

						<body>
							@foreach($farmers as $f)
							<tr>
								<td> <a href="/view-farmer/{{$f->id}}" class="color-3 fw-bold">{{$f->farmer_number}}</a> </td>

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
								<td> {{$f->city ?? '-' }} </td>
                                    <td> {{$f->province_name ?? '-'}} </td>
								<td> {{$f->address}} </td>
								<td> {{$f->category}} </td>
								<td class="text-end">
								<a href="/view-farmer/{{$f->id}}" class="btn btn-1 btn-sm">View</a>
								 <!-- Actions Dropdown -->
            <label class="dropdown">
                <button
                    class="btn btn-sm btn-light dropdown-toggl"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end">

                    @if(session('role')==0)
                    <li>

                        <a class="dropdown-item" href="/farmer-payments/{{$f->id}}">
                        Payments
                        </a>
                    </li>
                    @endif

                    <li>

                         <a class="dropdown-item" href="/farmer-farms/{{$f->id}}">
                        Farms
                        </a>
                    </li>

                    <li>
                         <a class="dropdown-item" href="/edit-farmer/{{$f->id}}">
                            Edit
                        </a>

                        </li>

                        <li>

                         <button onclick="delete_farmer({{$f->id}})" class="dropdown-item">
                            Delete
                        </button>
                    </li>
                </ul>
            </label>
								</td>
							</tr>
							@endforeach
						</body>
						
					</table>
					
				</div>

				    <!-- Pagination Links -->
  <div class="d-flex justify-content-center">
    {{ $farmers->links('pagination::bootstrap-5') }}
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
function delete_farmer(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete farmer.This action cannot be undone',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_farmer_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>









<script>
function delete_farmer_now(id){
const url = '/delete-farmer-now';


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
window.location.href = "/view-farmers";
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
window.location.href = "/view-farmers";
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












