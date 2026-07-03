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
document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/login-now', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)
      if(response.status=='success'){


      	//check photo
      	if(response.photo){

      		  if(response.role==0){
      		window.location.href='/dashboard'
      	}else if(response.role==1){
      	 window.location.href='/my-collections'
      	}else if(response.role==2){
      		window.location.href='/payments'
      	}else if(response.role==3){
      		window.location.href='/view-farmers'
      	}else if(response.role==4){
      		window.location.href='/view-honey-collections'
      	}else if(response.role==5){
      		window.location.href='/view-honey-collections'
      	}else if(response.role==6){
      		window.location.href='/view-honey-collections'
      	}else if(response.role==7){
      		window.location.href='/my-projects'
      	}else if(response.role==8){
      		window.location.href='/shop'
      	}else{
      	Swal.fire({
  title: "Error",
  text: 'Access right not set for this account',
  icon: "error",
  confirmButtonText : 'Close'
});
      	}

      	}else{

      	// Clients go to shop even without a profile photo
      	if(response.role==8){
      		window.location.href='/shop';
      	}else{
      		window.location.href='/profile';
      	}

      	}

      	//check photo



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



