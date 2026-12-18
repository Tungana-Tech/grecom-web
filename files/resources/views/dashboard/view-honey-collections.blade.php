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
          <div class="col-md-8 mb-4">
           <h5 class="text-muted"> {{__('Honey Collection')}} </h5> 

            <div class="d-flex flex-wrap justify-content-md-end gap-2">

            <!-- Search -->
            <form method="GET" class="input-group input-group-sm">
                
                <input type="date" name="from_date" class="form-control">
                <input type="date" name="to_date" class="form-control">

                <input
                    type="search"
                    name="searchq"
                    class="form-control"
                    placeholder="Search by Batch#"
                    value="{{ request('searchq') }}"
                >
                <button class="btn btn-1 btn-sm">{{__("Search")}}</button>
                <a href="/view-honey-collections" class="btn btn-sm btn-danger">x</a>
            </form>

    
        </div>


          </div>

           @if(session('role')==0 || session('role')==6 )

          <div class="col-md-4 text-end mb-4">
            <a href="/new-honey-collection" class="btn btn-sm btn-1">{{__("Create New")}}</a>
          </div>

          @endif
          
        </div>

			<div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr> <th>{{__('Batch#')}}</th> <th>{{__('Collection Date')}}</th> <th>{{__('Apiary')}}</th> <th>{{__('Quantity')}}</th> <th>{{__('Comment')}}</th> <th> {{__('Status')}} </th> <th class="text-end">Action</th>  </tr>
        </thead>
        <tbody>
          @foreach($collections as $c)
          <tr>
            <td>  {{$c->batch_id}} </td> <td>{{ \Carbon\Carbon::parse($c->date_collected)->format('d M Y') }}
 </td> <td> {{$c->farm_name}} </td> <td> {{number_format($c->qty)}}{{__('Kgs')}} </td> 

 <td> {{ \Illuminate\Support\Str::limit($c->comment, 20) }}
 </td>
            <td>
            @if($c->farmer_approved==1)
            <span class="badge bg-success w-100">{{__("Beekeeper approved")}}</span>
            @endif

             @if($c->farmer_approved==0)
            <span class="badge bg-danger w-100">{{__("Not approved by farmer")}}</span>
            @endif

            </td>

            <td class="text-end">

                 @if(session('role')==0 || session('role')==5 )
               <label class="dropdown">
  <button class="btn btn-1 dropdown-toggle btn-sm" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
    {{__("Logistics")}}
  </button>
  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
  
    <li><a class="dropdown-item" href="/honey-collection-logistics/{{$c->id}}">{{__("Create New")}}</a></li>


    <li><a class="dropdown-item" href="/view-honey-collection-logistics/{{$c->id}}">{{__("View")}}</a></li>
  
  </ul>
</label>
@endif


      @if(session('role')==0 || session('role')==4 )
               <label class="dropdown">
  <button class="btn btn-2 dropdown-toggle btn-sm" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
  {{__("Tests")}}
  </button>
  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
  
    <li><a class="dropdown-item" href="/new-honey-test/{{$c->id}}">{{__("Create New")}}</a></li>


    <li><a class="dropdown-item" href="/collection-honey-tests/{{$c->id}}">{{__("View")}}</a></li>
  
  </ul>
</label>
@endif




             
  @if(session('role')==0 || session('role')==6 )
             <label class="dropdown">
  <button class="btn dropdown-toggl" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="bi bi-three-dots-vertical"></i>
  </button>
  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
    <li><a class="dropdown-item" href="/edit-honey-collection/{{$c->id}}">{{__("Edit")}}</a></li>
    <li><button class="dropdown-item text-danger" onclick="delete_collection('{{$c->id}}')">{{__("Delete")}}</button></li>
  </ul>
</label>
@endif

             </td>

          </tr>
          @endforeach
        </tbody>
      </table>
        
      </div>



    @if(count($collections)==0)
    <p class="text-muted">{{__("No collections found")}}</p>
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
function delete_collection(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete this collection.This action cannot be undone',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_collection_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_collection_now(id){
const url = '/delete-honey-collection';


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
window.location.href = "/view-honey-collections";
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



