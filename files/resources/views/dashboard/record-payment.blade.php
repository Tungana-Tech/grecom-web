<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">




<div class="row justify-content-center">

<div class="col-md-4">

<div class="mb-4">
<a href="/payments" class="btn btn-sm btn-light"> <i class="bi bi-chevron-left"></i> {{__("Back")}} </a>
</div>



@if($payment->status === 'paid')
<div class="card mb-4">
    <div class="card-body">


    	<div id="print-area">



            <div>
                 <img src="{{ asset('assets/images/logo.png') }}" alt="Company Logo" style="height: 40px;">
            </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="text-success mb-0">
                {{ __('Payment Receipt') }}
            </h5>
            <span class="badge bg-success">
                {{__("PAID")}}
            </span>
        </div>

        <div class="alert alert-success">
            {{__("Payment of")}} <strong>{{ $global_currency }} {{ number_format($payment->amount, 2) }}</strong>
            {{__("was successfully recorded.")}}
        </div>

        <table class="table table-borderless">
            <tbody>
                <tr>
                    <th class="text-muted">{{__("Receipt No")}}</th>
                    <td>#{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</td>
                </tr>

                <tr>
                    <th class="text-muted">{{__("Payment Method")}}</th>
                    <td>{{ strtoupper($payment->payment_method) }}</td>
                </tr>

                <tr>
                    <th class="text-muted">{{__("Payment Reference")}}</th>
                    <td>{{ $payment->reference ?? '—' }}</td>
                </tr>

                <tr>
                    <th class="text-muted">{{__("Paid At")}}</th>
                    <td>
                        {{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y') }}
                    </td>
                </tr>

                <tr>
                    <th class="text-muted">{{__("Recorded On")}}</th>
                    <td>
                        {{ \Carbon\Carbon::parse($payment->created)->format('d M Y, h:i A') }}
                    </td>
                </tr>
            </tbody>
        </table>
    		



    	</div>






        <div class="d-flex gap-2 mt-3">
            <button
               class="btn btn-1" onclick="print_section()">
                {{__("Print Receipt")}}
            </button>

        
        </div>

    </div>
</div>
@endif









@if($payment->status!='paid')


<div class="card mb-4">
<div class="card-body">


<h5 class="text-muted mb-4"> {{__('Record Payment')}} </h5>

<div class="alert bg-light">
	{{__("Record payment payment for amount")}} <strong>{{$global_currency}} </strong>{{number_format($payment->amount)}} 
</div>

<form id="form1">
	@csrf
	
	<div class="mb-2">
		<label>{{__("Payment Method")}}</label>
		<select class="form-control" name="payment_method">
		<option>MOBILE MONEY</option>
		<option>CASH</option>
		<option>BANK TRANSFER</option>
		</select>
		<input type="hidden" name="id" value="{{$payment->id}}">
	</div>



	<div class="mb-2">
		<label>{{__("Payment Reference")}}</label>
		<textarea class="form-control" rows="6" name="reference"></textarea>
	</div>


	<div class="mb-2">
		<label>{{__("Paid At")}}</label>
		<input type="date" name="paid_at" class="form-control">
	</div>

	<div class="mt-2">
		<button class="btn btn-1">{{__("Submit")}}</button>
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
document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

 

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

   
     showLoader()

  xhr.open('POST', '/record-payment-now', true);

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
        window.location.href = "/payments"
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
function print_section() {
    const printContents = document.getElementById('print-area').innerHTML;
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    window.location.reload();
}
</script>










