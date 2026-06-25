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

				<h5 class="text-muted mb-4"> {{__('Provinces')}} </h5>


        <div class="table-responsive">


        <table class="table table-striped">

          <thead>
            <tr>
              <th>{{__('Name')}}</th>  <th class="text-end"> {{__('Action')}} </th>
            </tr>
          </thead>

          <tbody>
            @foreach($provinces as $p)
            <tr>
              <td> {{$p->name}} </td>  

              <td class="text-end">

                  <a href="/province-cities/{{$p->id}}" class="btn btn-1 btn-sm"> {{__('Cities')}} </a>

                 <label class="dropdown">
                <button
                    class="btn btn-sm btn-light dropdown-toggl"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="/edit-province/{{$p->id}}">
                          {{__("Edit")}}
                        </a>
                         <button onclick="delete_province({{$p->id}})" class="dropdown-item">
                            {{__("Delete")}}
                        </button>
                    </li>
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
function delete_province(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete this province',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_province_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_province_now(id){
const url = '/delete-province';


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
window.location.href = "/view-provinces";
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


