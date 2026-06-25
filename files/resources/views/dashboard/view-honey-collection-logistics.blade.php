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

          <div class="col-md-8">
            <h5 class="text-muted">{{__("Honey Collection Logistics")}}</h5>
        <p class="text-muted"> {{__("Honey Collection Batch#")}} : <strong> {{$collection->batch_id}} </strong> </p>
          </div>


          <div class="col-md-4 text-end">
            @if(session('role')==0)
            <a href="/collection-honey-tests/{{$collection_id}}" class="btn btn-1 btn-sm">{{__("Honey Tests")}}</a>
            @endif

            @if(session('role')==0 || session('role')==5 )
            <a href="/honey-collection-logistics/{{$collection_id}}" class="btn btn-1 btn-sm">{{__("Create New")}}</a>
            @endif

          </div>


        </div>



        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              
              <tr>
                <th> {{__('Reference#')}} </th>  <th> {{__('Dispatch Date')}} </th>  <th> {{__('Source')}} </th>  <th> {{__('Destination')}} </th>  <th> {{__('Quantity sent')}} </th>  <th> {{__('Quantity Receved')}} </th>  <th> {{__('Status')}} </th> <th> {{__('Transporter')}}</th> <th class="text-end">{{__("Action")}}</th>
              </tr>

            </thead>

            <tbody>
              @foreach($logistics as $l)
              <tr>
                <td> 

               <a class="color-3" href="/view-transportation/{{$l->id}}"> {{$l->reference_number}} </td> 

                <td> {{ \Carbon\Carbon::parse($l->dispatch_date)->format('d M Y') }} </td>
                

                <td>

                @if($l->source_type=='Farm')
                {{$l->farm_name}}
                @endif

                @if($l->source_type=='Center')
                {{$l->source_center_name}}
                @endif
                 
                </td> 

                <td> {{$l->destination_center_name}} </td> <td> {{$l->qty_sent}}Kgs </td> <td> {{$l->qty_received}}Kgs </td>

                <td>
    @if($l->status === 'Received')
        <span class="badge bg-success">Received</span>
    @elseif($l->status === 'In Transit')
        <span class="badge bg-warning text-dark">In Transit</span>
    @elseif($l->status === 'Cancelled')
        <span class="badge bg-danger">Cancelled</span>
    @else
        <span class="badge bg-secondary">
            {{ $l->status ?? 'Pending' }}
        </span>
    @endif
</td>


                 <td> {{$l->transporter_name}} </td> <td class="text-end">

                  <a href="/view-transportation/{{$l->id}}" class="btn btn-1 btn-sm">{{__("View")}}</a>
                  
                     @if(session('role')==0 || session('role')==5 )
                    <label class="dropdown">
  <button class="btn dropdown-toggl" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="bi bi-three-dots-vertical"></i>
  </button>

  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">

    <li><a class="dropdown-item" href="/edit-honey-transportation/{{$l->id}}">{{__("Edit")}}</a></li>

    <li><button class="dropdown-item text-danger" onclick="delete_transportation('{{$l->id}}')">{{__("Delete")}}</button></li>

  </ul>
</label>
@endif



                </td>
              </tr>
              @endforeach
            </tbody>

          </table>
          
        </div>



        @if(count($logistics)==0)
        <div class="text-muted">
          {{__("No records found")}}
        </div>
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




<script>
function delete_transportation(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete this transportation.This action cannot be undone',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_transportation_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_transportation_now(id){
const url = '/delete-honey-transportation';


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
window.location.href = "/view-honey-collection-logistics/"+response.collection_id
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





