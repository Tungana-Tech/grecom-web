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

    <div class="mb-4">
      <a href="/view-provinces" class="btn btn-light btn-sm"> <i class="bi bi-chevron-left"></i> Back </a>
    </div>


		<div class="card mb-4">
			<div class="card-body">

        <div class="row">
          <div class="col-md-8 mb-4">
          <h5 class="text-muted"> {{$province->name}} {{__('Cities')}} </h5>  
          </div>

          <div class="col-md-4 text-end mb-4">

            <button class="btn btn-1 btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal">{{__("Add New +")}}</button>
            
          </div>
          
        </div>


        @if(count($cities)>0)

        <div class="table-responsive">

          <table class="table table-striped">

            <thead>
              <tr>
                <th>{{__("Name")}}</th> <th class="text-end">{{__("Action")}}</th>
              </tr>
            </thead>

            <tbody>
              @foreach($cities as $c)
              <tr>
                <td class="fw-bold"> {{$c->name}} </td>
                <td class="text-end">
                <button class="btn btn-1 btn-sm" onclick="show_details('{{$c->id}}', '{{$c->name}}')">Edit</button>
                <button onclick="delete_city({{$c->id}})" class="btn btn-danger btn-sm">{{__("Delete")}}</button>
                </td>
              </tr>
              @endforeach
            </tbody>
            
          </table>
          
        </div>
        @else
        <p>{{__("No cities found")}}</p>
        @endif

				

				
			</div>
			
		</div>


		
	</div>
	
</div>


</div>
</div>
</body>
@include('layouts/foot')
</html>




<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">{{__("New City")}}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form id="form1">
          @csrf
          <div>
            <label>{{__('City Name')}}</label>
            <input type="text" name="name" class="form-control" required>
            <input type="hidden" name="province_id" value="{{$province_id}}">
          </div>

          <div class="mt-4">
            <button class="btn btn-1">{{__("Submit")}}</button>
          </div>
        </form>


      </div>



    </div>
  </div>
</div>



<div class="modal fade" id="myModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
    

      <div class="modal-body">
        
        <div class="text-end">
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

         <form id="form2">
          @csrf
          <div>
            <label>{{__('City Name')}}</label>
            <input type="text" name="name" id="name" class="form-control" required>
            <input type="hidden" name="id" id="id">
          </div>

          <div class="mt-4">
            <button class="btn btn-1">{{__("Update")}}</button>
          </div>
        </form>


      </div>

     

    </div>
  </div>
</div>





<script>
document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/save-city', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)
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

  xhr.open('POST', '/edit-city', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)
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
function delete_city(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete this city',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_city_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_city_now(id){
const url = '/delete-city';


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


<script>
  function show_details(id, name){
    document.getElementById('id').value = id
    document.getElementById('name').value  = name
    var myModal = new bootstrap.Modal(document.getElementById('myModal'));
    myModal.show();
  }
</script>










