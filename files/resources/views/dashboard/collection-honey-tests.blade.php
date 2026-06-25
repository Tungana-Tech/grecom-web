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
                      <h5 class="text-muted"> {{__('Honey Tests')}} </h5>  
                    </div>

                    @if(session('role')==0 || session('role')==4 )
                    <div class="col-md-4 text-end mb-4">
                    <a href="/new-honey-test/{{$collection_id}}" class="btn btn-1 btn-sm">{{__("Create New")}}</a>
                    </div>
                    @endif
                    
                </div>

				
			
        <div class="table-responsive">
          <table class="table table-striped">

          <thead>
            <tr>
              <th>{{__('Reference#')}}</th> <th>{{__('Stage')}}</th>  <th>{{__('Date Tested')}}</th>  <th>{{__('Quantity')}}</th>  <th>{{__('Moisture')}}</th>  <th>{{__('PH')}}</th> <th>{{__('HMF')}}</th>  <th>{{__('Status')}}</th>  <th>{{__('Dispatch Ref#')}}</th> <th class="text-end"> {{__('Action')}}  </th>
            </tr>
          </thead>

          <tbody>
            @foreach($tests as $t)
            <tr>
              <td> <a class="fw-bold color-3" href="/view-honey-test/{{$t->id}}"> {{$t->reference_number}}</a> </td> 

                  <td> <span class="badge bg-light text-dark">{{$t->test_stage}}</span> </td>

               <td> {{ \Carbon\Carbon::parse($t->date_tested)->format('d M Y') }}  </td>  <td> {{number_format($t->qty)}}Kgs </td>  <td> {{$t->moisture}} </td> 

               <td> {{$t->ph}} </td>

                <td> {{$t->hmf}} </td>

                <td> 

                @if($t->status=='Pass')
                <span class="badge bg-success"> {{$t->status}} </span>
                @endif


                 @if($t->status!='Pass')
                <span class="badge bg-danger"> {{$t->status}} </span>
                @endif

              </td>

              <td>
                @if(session('role')==0)
                 <a class="color-3 fw-bold" href="/view-transportation/{{$t->transportation_id}}">
                {{$t->transportation_reference_number}}
              </a>
              @else
              {{$t->transportation_reference_number}}
              @endif

              </td>

              <td class="text-end">
                <a href="/view-honey-test/{{$t->id}}" class="btn btn-sm btn-1">{{__("View")}}</a>

                @if(session('role')==0 || session('role')==4 )
                   <label class="dropdown">
  <button class="btn dropdown-toggl" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="bi bi-three-dots-vertical"></i>
  </button>
  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
    @if($t->status!='Pass')
    <li><a class="dropdown-item" href="/edit-honey-test/{{$t->id}}">{{__("Edit")}}</a></li>
    @endif
    <li><button class="dropdown-item text-danger" onclick="delete_test('{{$t->id}}')">{{__("Delete")}}</button></li>
  </ul>
</label>
@endif


              </td>

            </tr>
            @endforeach
          </tbody>
            
          </table>
          
        </div>


        @if(count($tests)==0)
        <div class="text-muted">
          {{__("No records found")}} 
        </div>
        <a href="/new-honey-test/{{$collection_id}}" class="btn btn-1 btn-sm mt-2">{{__("Create Test")}}</a>
        @endif

				
			</div>
			
		</div>







    <div class="card">
      <div class="card-body">



        <div class="row">
          <div class="col-md-8 mb-2">
            <h5 class="text-muted mb-4">{{__('Test Results Comparison Report')}}</h5>
          </div>


          <div class="col-md-4 text-end mb-4">
             <button class="btn btn-1 btn-sm" onclick="print_section()">
        <i class="bi bi-printer"></i> {{__("Print PDF")}}
    </button>
          </div>
          
        </div>

        

       


         @if(count($tests)>1)
        <div id="print-area">

               <img src="{{ asset('assets/images/logo.png') }}"  style="height:40px;" class="mb-3">
                <h6 class="text-muted mb-4">{{__('Test Results Comparison Report')}}</h6>
          
<div class="row">
    @forelse($changes as $field => $change)
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    
                    <h6 class="card-title text-uppercase fw-bold">
                        {{ __(str_replace('_',' ', $field)) }}
                    </h6>

                    <hr>

                    <div class="mb-2">
                        <span class="text-muted">{{__("Latest Test")}} : </span> <br />
                        <span class=" @if($change['old']!=$change['new']) text-danger @endif fw-semibold">
                            {{ $change['old'] }}
                        </span>
                    </div>

                    <div>
                        <span class="text-muted">{{__("Previous Test")}} : </span> <br />
                        <span class="text-success fw-semibold">
                            {{ $change['new'] }}
                        </span>
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                {{__("No differences detected")}}
            </div>
        </div>
    @endforelse
</div>



        </div>
        @else
        <p class="text-danger mt-4">
          {{__('Not enough test records to compare.')}}
        </p>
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
function delete_test(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete this test.This action cannot be undone',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_test_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_test_now(id){
const url = '/delete-honey-test';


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


<script>
function print_section() {
    const printContents = document.getElementById('print-area').innerHTML;
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    window.location.reload();
}
</script>







