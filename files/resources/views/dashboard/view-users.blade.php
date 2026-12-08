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
            {{ __('Users') }}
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
                    placeholder="Search"
                    value="{{ request('searchq') }}"
                >
                <a href="/view-users" class="btn btn-sm btn-danger">x</a>
            </form>

        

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
                        <a class="dropdown-item" href="/new-user">
                            <i class="bi bi-person-plus me-2"></i>
                            Register User
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </div>

</div>


				

				<div class="table-responsive">

					<table class="table table-borderless table-striped">

						<thead>
							<tr>
								 <th> {{__("Photo")}}</th>  <th> {{__("Name")}}</th> <th> {{__("Role")}}</th>     <th> {{__('Email')}} </th> <th> {{__('Phone')}} </th> <th> {{__("Status")}} </th>  <th> {{__('Address')}} </th> <th class="text-end"> {{__('Action')}} </th>
							</tr>
						</thead>

						<body>
							@foreach($users as $u)
							<tr>
							

                                <td>
                                 @if($u->photo && file_exists('assets/profile-photos/'.$u->photo))
    <img src="/assets/profile-photos/{{$u->photo}}" 
         style="height:30px; width:30px; border-radius:100%; border: solid 2px orange;" 
         class="shadow">
@else
    <img src="/assets/images/no-image.png" 
         style="height:30px; width:30px; border-radius:100%; border: solid 2px orange;" 
         class="shadow">
@endif
                                </td>

								<td> {{$u->name}} </td>

                                <td>
                                    @if($u->role==0)
                                    <label class="badge btn-light text-dark">Admin</label>
                                    @elseif($u->role==1)
                                    <label class="badge btn-light text-dark">Beekeeper</label>
                                    @elseif($u->role==2)
                                    <label class="badge btn-light text-dark">Finance Officer</label>
                                    @elseif($u->role==3)
                                    <label class="badge btn-light text-dark">Sensitization Agent</label>
                                    @elseif($u->role==4)
                                    <label class="badge btn-light text-dark">Lab Technician</label>
                                    @elseif($u->role==5)
                                    <label class="badge btn-light text-dark">Log Manager</label>
                                    @elseif($u->role==6)
                                    <label class="badge btn-light text-dark">Cluster/Cooperative Rep</label>
                                    @elseif($u->role==7)
                                    <label class="badge btn-light text-dark">Partner</label>
                                    @elseif($u->role==8)
                                    <label class="badge btn-light text-dark">Client</label>
                                    @endif
                                </td>

								<td> {{$u->email}} </td>
								<td> {{$u->phone}} </td>

                                <td>
                                     @if($u->active==1)
                                      <input type="checkbox" checked onclick="change_status({{$u->id}}, {{$u->active}})"> 
                                     <label class="badge bg-success">Active</label>
                                   
                                    @endif

                                    @if($u->active==0)
                                    <input type="checkbox" onclick="change_status({{$u->id}}, {{$u->active}})"> <label class="badge bg-danger">Inactive</label>
                                    @endif
                                </td>

								<td> {{$u->address}} </td>
								<td class="text-end">

							
								 <!-- Actions Dropdown -->
            <label class="dropdown">
                <button
                    class="btn btn-sm btn-light dropdown-toggl"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>

                    
                         <a class="dropdown-item" href="/edit-user/{{$u->id}}">
                            {{__("Edit")}}
                        </a>

                         <button onclick="delete_user({{$u->id}})" class="dropdown-item">
                            {{__("Delete")}}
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
    {{ $users->links('pagination::bootstrap-5') }}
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
function delete_user(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete user?',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_user_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_user_now(id){
const url = '/delete-user';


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
window.location.href = "/view-users";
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










