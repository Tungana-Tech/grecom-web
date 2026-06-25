@include('./layouts/head')

@include('./layouts/header')


<section class="py-5" style="background-color:#F5FFF5;">

<div class="container">
	<div class="row justify-content-center">

		<div class="col-md-4">

			<div class="card">
				<div class="card-body">

					<div class="mb-4 text-center">
						<h5 class="text-muted mb-3"> {{__("Reset Password")}}</h5>
						<div class="alert alert-success-subtle fw-bold color-3">
							{{__("Use your new password to login")}}
						</div>
					</div>

					<form method="post" id="form1">
						@csrf

					<div class="mb-2">
						<label>{{__("New password")}}</label>
						<input type="password" id="password" name="password" required class="form-control" placeholder="Enter new password">
						<input type="hidden" id="user_hash" name="user_hash" value="{{$user_hash}}">
					</div>


					<div class="mt-3">
						<button class="btn btn-1 w-100">{{__("Reset Password")}}</button>
					</div>


					<div class="mt-3 text-center">
					<a href="/login" class="btn p-0 "> <span class="color-3"> {{__("Back to Login")}}  </span> </a>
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
document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());
    showLoader()

  xhr.open('POST', '/reset-password-now', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)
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
window.location.href = "/login";
}
});

 document.getElementById('password').value = ''
       

      }else{

        Swal.fire({
  title: "Error",
  text: response.message,
  icon: "error",
  confirmButtonText : 'Try again'
});

      }

     

    } else {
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



