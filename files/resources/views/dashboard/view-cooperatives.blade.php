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

				<h5 class="text-muted mb-4"> {{__('Cooperatives')}} </h5>


        <div class="table-responsive">

          <table class="table table-striped">

            <thead>
              <tr>
                <th> {{__('Name')}} </th> <th> {{__('Email')}} </th> <th> {{__('Phone Number')}} </th> <th> {{__('Province')}} </th> <th> {{__('City')}} </th> <th> {{__('Address')}} </th> <th class="text-end"> Action </th>
              </tr>
            </thead>

            <tbody>
              
              @foreach($cooperatives as $c)
              <tr>
                <td> {{$c->name}} </td>  <td> {{$c->email}} </td>  <td> {{$c->phone}} </td> <td> {{$c->province_name ?? '-'  }} </td> <td> {{$c->city ?? '-' }} </td>  <td> {{$c->address}} </td> 

                <td class="text-end">

                  <a href="/cooperative-farmers/{{$c->id}}" class="btn btn-1 btn-sm">{{__("Beekeepers")}}({{$c->farmers}})</a>

                 <label class="dropdown">
                <button
                    class="btn btn-sm btn-light dropdown-toggl"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="/edit-cooperative/{{$c->id}}">
                            {{__("Edit")}}
                        </a>
                         <button onclick="delete_cooperative({{$c->id}})" class="dropdown-item">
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
function delete_cooperative(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete.This action cannot be undone',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_cooperative_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_cooperative_now(id){
const url = '/delete-cooperative';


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
window.location.href = "/view-cooperatives";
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







