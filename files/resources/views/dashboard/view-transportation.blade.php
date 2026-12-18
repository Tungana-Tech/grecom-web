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

    <div class="row">
      <div class="col-md-6 mb-4">
        <h5 class="text-muted">{{__("Logistics Waybill")}}</h5>
      </div>

      <div class="col-md-6 text-end mb-4">
        
    <button class="btn btn-1 btn-sm" onclick="printLogistics()">
        <i class="bi bi-printer"></i> {{__("Print PDF")}}
    </button>
      </div>
      
    </div>

  



<div id="print-area">
  

  <div class="card  mb-4">
    <div class="card-header bg-light">
         <img src="{{ asset('assets/images/logo.png') }}"  style="height:40px;" class="mb-1">
        <h5 class="mb-0">{{__("Honey Transportation Details")}}</h5>
        <small class="text-muted">
            {{__("Reference #:")}} <strong>{{ $transportation->reference_number }}</strong>
        </small>
    </div>

    <div class="card-body">

        <!-- Batch & Status -->
        <div class="row mb-3">
            <div class="col-md-4">
                <small class="text-muted">{{__("Batch ID")}}</small>
                <div class="fw-semibold">{{ $transportation->collection_batch_id }}</div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">{{__("Status")}}</small>
                <div>
                    <span class="badge bg-info">
                        {{ $transportation->status ?? 'Dispatched' }}
                    </span>
                </div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">{{__("Dispatch Date")}}</small>
                <div class="fw-semibold">
                    {{ \Carbon\Carbon::parse($transportation->dispatch_date)->format('d M Y') }}
                </div>
            </div>
        </div>

        <hr>

        <!-- Source & Destination -->
        <div class="row mb-3">
            <div class="col-md-6">
                <small class="text-muted">{{__("Source")}}</small>
                <div class="fw-semibold">
                    @if($transportation->source_type === 'Farm')
                        Apiary: {{ $transportation->farm_name }}
                    @else
                        Center: {{ $transportation->source_center_name }}
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <small class="text-muted">{{__("Destination")}}</small>
                <div class="fw-semibold">
                    {{ $transportation->destination_center_name }}
                </div>
            </div>
        </div>

        <hr>

        <!-- Transporter Info -->
        <div class="row mb-3">
            <div class="col-md-4">
                <small class="text-muted">{{__("Transporter")}}</small>
                <div class="fw-semibold">{{ $transportation->transporter_name }}</div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">{{__("Vehicle Registration")}}</small>
                <div class="fw-semibold">{{ $transportation->vehicle_registration_number ?? '-' }}</div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">{{__("Driver Phone")}}</small>
                <div class="fw-semibold">{{ $transportation->driver_phone ?? '-' }}</div>
            </div>
        </div>

        <hr>

        <!-- Quantity -->
        <div class="row mb-3">
            <div class="col-md-4">
                <small class="text-muted">{{__("Quantity Sent (kg)")}}</small>
                <div class="fw-semibold">{{ number_format($transportation->qty_sent, 2) }}</div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">{{__("Quantity Received (kg)")}}</small>
                <div class="fw-semibold">
                    {{ $transportation->qty_received 
                        ? number_format($transportation->qty_received, 2) 
                        : '-' }}
                </div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">{{__("Variance (kg)")}}</small>
                <div class="fw-semibold text-danger">
                    @if($transportation->qty_received)
                        {{ number_format($transportation->qty_sent - $transportation->qty_received, 2) }}
                    @else
                        -
                    @endif
                </div>
            </div>
        </div>

        <hr>

        <!-- Remarks -->
        <div class="row">
            <div class="col-md-12">
                <small class="text-muted">{{__("Remarks")}}</small>
                <div class="fw-semibold">
                    {{ $transportation->comment ?? __("No remarks provided") }}
                </div>
            </div>
        </div>


        <div class="mt-4">
            {!! QrCode::size(50)->generate($transportation->id) !!}
        </div>

    </div>
</div>


</div>





@if(!$transportation->qty_received)
<div class="card">
    <div class="card-header bg-light">
        <h6 class="mb-0">{{__("Confirm Delivery")}}</h6>
    </div>

    <div class="card-body">
        <form id="form1">
          @csrf
            <input type="hidden" name="transportation_id" value="{{ $transportation->id }}">

            <input type="hidden" name="collection_id" value="{{ $transportation->collection_id }}">

            <div class="row mb-3">

                <div class="col-md-4">
                    <label class="form-label">{{__("Quantity Received (kg)")}}</label>
                    <input type="number" step="0.1" name="qty_received" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">{{__("Date Received")}}</label>
                    <input type="date"  name="date_received" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">{{__("Delivery Comment")}}</label>
                    <input type="text" name="comment" class="form-control" placeholder="Condition on arrival">
                </div>
            </div>

            <div class="d-flex justify-content-left">
                <button type="submit" class="btn btn-1">
                    {{__("Confirm Delivery")}}
                </button>
            </div>

        </form>
    </div>
</div>
@endif





		
	</div>
	
</div>


</div>
</div>
</body>
@include('layouts/foot')
</html>


<script>
function printLogistics() {
    const printContents = document.getElementById('print-area').innerHTML;
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    window.location.reload();
}
</script>





<script>
document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

      showLoader()


  xhr.open('POST', '/confirm-delivery', true);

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
        window.location.href = "/view-transportation/"+response.transportation_id;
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





