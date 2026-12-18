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
        
       <div class="card">
        <div class="card-body">

            <h5 class="mb-4 text-muted">
                {{__('Apiary Assignments')}}
            </h5>

             <div class="table-responsive">

            <table class="table table-striped">

                <thead>
                    <tr>
                    <th>{{__('Apiary')}}</th> <th>{{__('Assigned Beekeeper')}}</th> <th>{{__('Date Assigned')}}</th> <th>{{__('Status')}}</th> <th class="text-end">{{__('Action')}}</th> 
                    </tr>
                </thead>

                <tbody>
                    @foreach($assignments as $a)
                    <tr>
                        <td> {{$a->farm_name}} </td> <td> {{$a->farmer_name}} </td> <td> {{ \Carbon\Carbon::parse($a->date_assigned)->format('d M Y') }}</td>

                        <td>
                            @if($a->active==1)
                            <span class="badge bg-success">{{__("Active")}}</span>
                            @endif

                             @if($a->active==0)
                            <span class="badge bg-danger">{{__("Inactive")}}</span>
                            @endif


                        </td>

                        <td class="text-end">
                        <a href="/edit-farm-assignment/{{$a->id}}" class="btn btn-1 btn-sm">{{__("Edit")}}</a>
                        <button onclick="delete_assignment({{$a->id}})" class="btn btn-sm btn-danger">{{__("Delete")}}</button>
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
function delete_assignment(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete this assignment.This action cannot be undone',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_assignment_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_assignment_now(id){
const url = '/delete-farm-assignment';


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








