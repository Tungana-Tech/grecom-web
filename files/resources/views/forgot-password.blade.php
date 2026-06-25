@include('./layouts/head')

@include('./layouts/header')


<section class="py-5 hero-div">

<div class="container">
	<div class="row justify-content-center">

		<div class="col-md-4">

			<div class="card">
				<div class="card-body">

					<div class="mb-4 text-center">
						<h5 class="text-muted mb-3"> {{__("Forgot Password")}}</h5>
						<div class="alert alert-success-subtle fw-bold color-3">
							{{__("A password reset link will be sent to your email address.")}}
						</div>
					</div>

					<form method="post" id="form1">
						@csrf

					<div class="mb-2">
						<label>{{__("Email address")}}</label>
						<input type="email" id="email" name="email" required class="form-control" placeholder="Enter your email address">
					</div>


					<div class="mt-3">
						<button class="btn btn-1 w-100">{{__("Request Link")}}</button>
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

  xhr.open('POST', '/request-password-reset-link', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)
      if(response.status=='success'){


        Swal.fire({
  title: "Success",
  text: response.message,
  icon: "success",
  confirmButtonText : 'Ok'
});

 document.getElementById('email').value = ''
       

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



