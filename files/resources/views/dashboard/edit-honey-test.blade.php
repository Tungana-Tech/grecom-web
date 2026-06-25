<!DOCTYPE html>
<html>
@include('layouts/head')

<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

	<div class="col-md-7">


		<div class="card mb-4">
			<div class="card-body">

				<h5 class="text-muted"> {{__('Edit Test Results')}} </h5>
      

				<form id="form1">
					@csrf
					<div class="row">

            <div class="col-md-12 mb-2">
              <label> {{__('Choose Date')}} </label>
              <input type="date" name="date_tested" class="form-control" required value="{{$test->date_tested}}">
              <input type="hidden" name="id" required value="{{$test->id}}">
            </div>

            <div class="col-md-12 mb-2">
              <label> {{__('Choose Dispatch')}} </label>

              @if(count($transportations)>0)
              <div class="table-responsive">

              <table class="table table-borderless table-striped">
                <thead>
                  <tr><th></th> <th> {{__('Ref#')}} </th><th> {{__('Source')}} </th> <th> {{__('Destination')}} </th> <th> {{__('Dispatch Date')}} </th> </tr>
                </thead>

                <tbody>
                  @foreach($transportations as $t)
                  <tr>

                    <td> <input @if($t->id==$test->transportation_id) checked @endif type="radio" name="transportation_id" value="{{$t->id}}"></td>

                    <td> {{$t->reference_number}} </td>  


                    <td>

                @if($t->source_type=='Farm')
                {{$t->farm_name}}
                @endif

                @if($t->source_type=='Center')
                {{$t->source_center_name}}
                @endif

                 
                </td>

                    <td> {{$t->destination_center_name}} </td>   


              <td> {{ \Carbon\Carbon::parse($t->dispatch_date)->format('d M Y') }} </td>

                  </tr>
                  @endforeach
                </tbody>

              </table>
                
              </div>
              @else
              <div class="alert bg-light">
                <p>No dispatch found for this collection</p>
                
              </div>
              @endif

            </div>

            <div class="col-md-6 mb-2">
              <label> {{__('Quantity(Kgs)')}} </label>
              <input type="number" min="0" name="qty" class="form-control" value="{{$test->qty}}">
            </div>



						<div class="col-md-6 mb-2">
							<label> {{__('Moisture(%)')}} </label>
							<input type="text" name="moisture" class="form-control" value="{{$test->moisture}}">
						</div>

							<div class="col-md-6 mb-2">
							<label>{{__('PH')}}</label>
							<input type="text" name="ph" class="form-control" value="{{$test->ph}}">
						</div>

            <div class="col-md-6 mb-2">
              <label>{{__('HMF')}}</label>
              <input type="text" name="hmf" class="form-control" value="{{$test->hmf}}">
            </div>

            <div class="col-md-12 mb-2">
              <label>{{__('Enzymatic Activity')}}</label>
              <textarea class="form-control" name="enzymatic_activity" rows="6">{{$test->enzymatic_activity}}</textarea>
            </div>

            <div class="col-md-12 mb-2">
              <label>{{__('Sugar Profile')}}</label>
              <textarea class="form-control" name="sugar_profile" rows="6">{{$test->sugar_profile}}</textarea>
            </div>

            <div class="col-md-6 mb-2">
              <label>{{__('Microbiological Tests')}}</label>
              <textarea class="form-control" name="microbiological_tests" rows="6">{{$test->microbiological_tests}}</textarea>
            </div>

            <div class="col-md-6 mb-2">
              <label>{{__('Residue Analysis')}}</label>
              <textarea class="form-control" name="residue_analysis" rows="6">{{$test->residue_analysis}}</textarea>
            </div>


						<div class="col-md-12 mb-2">
							<label>{{__('Status')}}</label>
							<select class="form-select" name="status" required>
								<option @if($test->status=='Pass') selected @endif >Pass</option>
								<option  @if($test->status=='Fail') selected @endif>Fail</option>
							</select>
						</div>


						<div class="col-md-12 mt-2">
							<button class="btn btn-1">{{__('Submit')}}</button>
						</div>
						
					</div>
				</form>
				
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
document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

 

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

    if(!data.transportation_id){

        Swal.fire({
  title: "Error",
  text: 'Choose a dispatch',
  icon: "error",
  confirmButtonText : 'Try again'
});

        return
    }

     showLoader()

  xhr.open('POST', '/edit-honey-test-now', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)
      if(response.status=='success'){
      	hideLoader()

       
       Swal.fire({
    position: "center",
    icon: "success",
    title: "Success",
    text: response.message,
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
    didClose: () => {
        window.location.href = "/collection-honey-tests/"+@json($collection_id);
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







