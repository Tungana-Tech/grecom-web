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


		<div class="card mb-4">
			<div class="card-body">

				<h5 class="text-muted"> {{__('Payment Settings')}} </h5>

				<form id="form1">
					@csrf
					<div class="row">

            <div class="col-md-12 mb-2">
              <label> {{__('Currency')}} </label>
              <select class="form-select" name="currency">
                <option @if($payment_settings->currency=='CDF') selected @endif >CDF</option>
              </select>
            </div>

						<div class="col-md-12 mb-2">
							<label> {{__('Beekeeper Price Per Kg')}} </label>
							<input type="number" min="0" name="farmer_price_per_kg" class="form-control" required value="{{$payment_settings->farmer_price_per_kg}}">
						</div>

		
            <div class="col-md-12 mb-2 mt-3">
              <hr>
              <h6 class="text-muted">{{__('Notification Settings')}}</h6>
            </div>

            <div class="col-md-12 mb-2">
              <label>{{__('Notification Channel')}}</label>
              <select class="form-select" name="notification_channel">
                <option value="both" @if(($payment_settings->notification_channel ?? 'both') == 'both') selected @endif>
                  {{__('SMS & Email')}}
                </option>
                <option value="sms" @if(($payment_settings->notification_channel ?? '') == 'sms') selected @endif>
                  {{__('SMS Only')}}
                </option>
                <option value="email" @if(($payment_settings->notification_channel ?? '') == 'email') selected @endif>
                  {{__('Email Only')}}
                </option>
              </select>
              <small class="text-muted">
                @if(($payment_settings->notification_channel ?? 'both') == 'sms')
                  {{__('Beekeepers receive notifications by SMS only.')}}
                @elseif(($payment_settings->notification_channel ?? 'both') == 'email')
                  {{__('Beekeepers receive notifications by email only.')}}
                @else
                  {{__('Beekeepers receive notifications by both SMS and email.')}}
                @endif
              </small>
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

  xhr.open('POST', '/update-payment-settings', true);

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






