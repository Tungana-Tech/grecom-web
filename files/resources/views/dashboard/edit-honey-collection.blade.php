<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

	<div class="col-md-6">


		<div class="card mb-4">
			<div class="card-body">

				<h5 class="text-muted"> Batch#: {{$collection->batch_id}} </h5>

				<form id="form1">
					@csrf
					<div class="row">

            <div class="col-md-6 mb-2">
              <label>{{__('Pick Date')}}</label>
              <input type="date" name="date_collected" class="form-control" required value="{{$collection->date_collected}}">
              <input type="hidden" name="id" value="{{$collection->id}}">
            </div>

						<div class="col-md-6 mb-2">
							<label> {{__('Apiary')}} </label>
						<select class="form-select" name="farm_id" required>
              <option value="">--Choose apiary--</option>
              @foreach($farms as $f)
                <option @if($collection->farm_id==$f->id) selected @endif value="{{$f->id}}">{{$f->name}}</option>
                @endforeach
              </select>
						</div>

							<div class="col-md-12 mb-2">
							<label>{{__('Quantity Collected(Kgs)')}}</label>
							<input placeholder="Enter collected quantity" type="number" min="1" name="qty" class="form-control" required value="{{$collection->qty}}">
						</div>



            <div class="col-md-12 mb-2">
              <label>{{__('Extraction Method')}}</label>
              <select class="form-select" name="extraction_method" required>
                <option value="">--Choose method--</option>
                <option @if($collection->extraction_method=='Centrifugal Extraction') selected @endif >Centrifugal Extraction</option>
                <option @if($collection->extraction_method=='Pressing') selected @endif>Pressing</option>
                <option @if($collection->extraction_method=='Crushing and Straining') selected @endif>Crushing and Straining</option>
                <option @if($collection->extraction_method=='Flow Hive Method') selected @endif>Flow Hive Method</option>
                <option @if($collection->extraction_method=='Heating') selected @endif>Heating</option>
              </select>
            </div>


            <div class="col-md-12 mb-2">
              <label>{{__('Equipments Used')}}</label>
              <textarea class="form-control" name="equipments_used" rows="6" placeholder="Specify here...">{{$collection->equipments_used}}</textarea>
            </div>




						<div class="col-md-12 mb-2">
							<label>{{__('Comment')}}</label>
              <textarea class="form-control" name="comment" rows="6" placeholder="Enter comment here">{{$collection->comment}}</textarea>
						</div>


            <div class="col-md-12 mb-2 mt-2">
              <input @if($collection->farmer_approved==1) checked @endif type="checkbox" name="farmer_approved" value="1">
              <label>{{__('Beekeeper Approved')}}</label>
              
            </div>


						<div class="col-md-12 mt-2">
							<button class="btn btn-1">{{__('Update')}}</button>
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

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/edit-honey-collection-now', true);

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
        window.location.href = "/view-honey-collections";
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






