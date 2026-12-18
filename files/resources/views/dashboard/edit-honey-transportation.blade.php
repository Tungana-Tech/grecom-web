<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

	<div class="col-md-8">


		<div class="card mb-4">
			<div class="card-body">

        <div class="row">
          <div class="col-md-12">
        <p class="text-muted"> {{__("Honey Collection Batch#")}} : <strong> {{$collection->batch_id}} </strong> </p>
          </div>

          
        </div>



        <form id="form1">
          @csrf

          <div class="row">


            <div class="col-md-6 mb-2">
              <label>{{__("Choose Date")}}</label>
             <input type="date" name="dispatch_date" class="form-control" required value="{{$transportation->dispatch_date}}">
             <input type="hidden" name="id" value="{{$transportation->id}}">
            </div>

            <div class="col-md-6 mb-2">
              <label>{{__("Source Type")}}</label>
             <select class="form-select" name="source_type" id="source_type" onchange="choose_source()"> 
              <option @if($transportation->source_type=='Farm') selected @endif value="Farm">Apiary</option>
              <option @if($transportation->source_type=='Center') selected @endif>Center</option>
             </select>
            </div>



            <div class="col-md-6 mb-2">

            <label>{{__("Source")}}</label>

              <div style="display:none;" id="centers_div">
             <select class="form-select" name="source_center_id">
              <option value="">--{{__("Choose center")}}--</option>
              @foreach($centers as $c)
              <option @if($transportation->source_center_id==$c->id) selected @endif value="{{$c->id}}">{{$c->name}}</option>
              @endforeach
             </select>
                
              </div>


              <div id="farm_div" style="display:block;">
                <label class="badge fw-bold text-dark bg-light p-3 w-100 text-start"> {{__("Current source is the farm")}}</label>
              </div>

               <input type="hidden" name="source_farm_id" value="{{$collection->farm_id}}">

            </div>




            <div class="col-md-6 mb-2">

            <label>{{__("Destination")}}</label>

              <div>
             <select class="form-select" name="destination_center_id">
              <option value="">--{{__("Choose center")}}--</option>
              @foreach($centers as $c)
              <option @if($transportation->destination_center_id==$c->id) selected @endif value="{{$c->id}}">{{$c->name}}</option>
              @endforeach
             </select> 
              </div>

            </div>




            <div class="col-md-6 mb-2">

            <label>{{__("Transporter")}}</label>

              <div>
             <select class="form-select" name="transporter_id">
              <option value="">--{{__("Choose transporter")}}--</option>
              @foreach($transporters as $t)
              <option @if($transportation->transporter_id==$t->id) selected @endif value="{{$t->id}}">{{$t->name}}</option>
              @endforeach
             </select>
                
              </div>
              <input type="hidden" name="collection_id" value="{{$collection->id}}">
              <input type="hidden" name="collection_batch_id" value="{{$collection->batch_id}}">

            </div>



             <div class="col-md-6 mb-2">
              <label>{{__("Quantity(Kgs)")}}</label>
              <input value="{{$transportation->qty_sent}}" min="1" required type="number" name="qty_sent"  class="form-control">
            </div>

             <div class="col-md-6 mb-2">
              <label>{{__("Status")}}</label>
              <select class="form-select" name="status" required>
                <option @if($transportation->status=='Dispatched') selected @endif >Dispatched</option>
                <option @if($transportation->status=='In transit') selected @endif>In transit</option>
                <option @if($transportation->status=='Received') selected @endif>Received</option>
              </select>
            </div>




            <div class="col-md-12 mt-2">
              <button class="btn btn-1"> {{__('Submit')}} </button>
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

    if(data.source_center_id==data.destination_center_id){

        Swal.fire({
  title: "Error",
  text: 'Source and destination cannot be the same',
  icon: "error",
  confirmButtonText : 'Try again'
});
      return
    }

      showLoader()


  xhr.open('POST', '/edit-honey-transportation-now', true);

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
        window.location.href = "/view-honey-collection-logistics/"+response.collection_id;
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
  function choose_source(){
    let source_type = document.getElementById('source_type').value
    if(source_type=='Center'){
    document.getElementById('centers_div').style.display = 'block'
    document.getElementById('farm_div').style.display = 'none'
    }else{
 document.getElementById('centers_div').style.display = 'none'
    document.getElementById('farm_div').style.display = 'block'
    }
  }

choose_source()

</script>






