@include('./layouts/head')

@include('./layouts/header')








<section class="py-5 hero-div">

<div class="container">
	<div class="row justify-content-center">

		<div class="col-md-4" style="background-image: url('/assets/images/beekeeper-working-bee-farm (1).jpg'); background-size: cover; background-position: center; "></div>

		<div class="col-md-4 p-5 bg-white">

			<div class="car mb-4">
				<div class="card-bod">

					<div class="mb-4">

						<h5 class="mb-3"> {{__("Account Login")}}</h5>

						<div class="alert alert-success-subtle color-3 fw-bold">
							{{__("Use your email or phone and password to login")}}
						</div>

					</div>

					<form method="post" id="form1">
						@csrf

					<div class="mb-2">
						<label>{{__("Email or Phone")}}</label>
						<input type="text" name="email" required class="form-control" placeholder="email@example.com or +243...">
					</div>


					<div class="mb-2">
						<label>{{__("Password")}}</label>
						<input type="password" name="password" required class="form-control">
					</div>


					<div class="row">
						<div class="col-md-6 col-6">
							<input type="checkbox" name="remember_me"> {{__("Remember me")}} 
						</div>
						<div class="col-md-6 col-6 text-end">
							<a href="/forgot-password" class="btn p-0 text-danger"> {{__("Forgot password")}} </a>
						</div>
					</div>


					<div class="mt-3">
						<button class="btn btn-1 w-100">{{__("Login")}}</button>
					</div>


					<div class="mt-3">
					<a href="/register" class="btn p-0 "> {{__("Don't have an account?")}} <span class="color-3"> {{__("Register here")}}  </span> </a>
					</div>


					</form>
					
				</div>
				
			</div>


			
		</div>



		
	</div>
	
</div>

</section>




@include('./layouts/footer')
@include('./layouts/foot')

<script>
function redirect_by_role(role, photo) {
    if(photo){
        if(role==0){ window.location.href='/dashboard'; }
        else if(role==1){ window.location.href='/my-collections'; }
        else if(role==2){ window.location.href='/payments'; }
        else if(role==3){ window.location.href='/view-farmers'; }
        else if(role==4){ window.location.href='/view-honey-collections'; }
        else if(role==5){ window.location.href='/view-honey-collections'; }
        else if(role==6){ window.location.href='/view-honey-collections'; }
        else if(role==7){ window.location.href='/my-projects'; }
        else if(role==8){ window.location.href='/shop'; }
        else{ Swal.fire({ title: "Error", text: 'Access right not set for this account', icon: "error", confirmButtonText: 'Close' }); }
    } else {
        if(role==8){ window.location.href='/shop'; }
        else{ window.location.href='/profile'; }
    }
}

document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault();
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  xhr.open('POST', '/login-now', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {
      let response = JSON.parse(xhr.responseText);

      if(response.status=='success'){
        redirect_by_role(response.role, response.photo);

      } else if(response.status=='otp_required'){
        let channel_msg = response.channel_sent === 'sms'
            ? 'SMS sent to ' + response.contact_hint
            : 'Email sent to ' + response.contact_hint;

        Swal.fire({
          title: 'Enter OTP',
          html: '<p class="text-muted mb-3">' + channel_msg + '</p><input id="otp_input" type="text" class="form-control text-center" maxlength="6" placeholder="000000" autocomplete="one-time-code">',
          showCancelButton: true,
          confirmButtonText: 'Verify',
          cancelButtonText: 'Cancel',
          preConfirm: () => {
            const otp = document.getElementById('otp_input').value.trim();
            if(!otp){ Swal.showValidationMessage('Please enter the OTP'); return false; }
            return otp;
          }
        }).then((result) => {
          if(result.isConfirmed){
            Swal.fire({ title: 'Verifying...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

            var vxhr = new XMLHttpRequest();
            var vdata = new FormData();
            vdata.append('otp', result.value);
            vdata.append('user_id', response.user_id);
            vdata.append('_token', document.querySelector('input[name="_token"]').value);
            vxhr.open('POST', '/verify-login-otp', true);
            vxhr.onload = function(){
              if(vxhr.status >= 200 && vxhr.status < 300){
                let vres = JSON.parse(vxhr.responseText);
                if(vres.status=='success'){
                  Swal.close();
                  redirect_by_role(vres.role, vres.photo);
                } else {
                  Swal.fire({ title: 'Error', text: vres.message, icon: 'error', confirmButtonText: 'Try again' });
                }
              }
            };
            vxhr.send(vdata);
          }
        });

      } else {
        Swal.fire({ title: "Error", text: response.message, icon: "error", confirmButtonText: 'Try again' });
      }
    }
  };

  xhr.onerror = function () {};
  xhr.send(formData);
});
</script>



