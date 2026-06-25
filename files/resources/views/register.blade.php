@include('./layouts/head')

@include('./layouts/header')


<style>
    .form-step{
        display: none;
        animation: fadeIn 0.3s ease;
    }

    .form-step.active{
        display: block;
    }

    @keyframes fadeIn{
        from{
            opacity: 0;
            transform: translateX(20px);
        }
        to{
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>



<section class="py-5 hero-div">

<div class="container">
	<div class="row justify-content-center">

		<div class="col-md-6">

			
		<div class="card mb-4">
			<div class="card-body">

				<div class="mb-4">

						<h5 class="mb-3"> {{__("Registration")}}</h5>

						<div class="alert alert-success-subtle color-3 fw-bold">
							<b>Note : </b>  {{__("Fill in  all the details correctly")}}
						</div>

						<div class="py-1">
						<button id="btn1" onclick="show_farmer_form()" class="btn btn-1 btn-sm"> <i class="bi bi-person-circle"></i> {{__("Register as farmer")}}</button>
						<button id="btn2" onclick="show_partner_form()" class="btn btn-light btn-sm"> <i class="bi bi-person-raised-hand"></i> {{__("Register as partner")}}</button>
						</div>

					</div>




<form id="form1" enctype="multipart/form-data" class="d-block">

    <div>
        <h5 class="color-1">{{__("Farmer Registration")}}</h5>
        <label style="height: 3px; width: 50%; background-color: #01a657;"></label>
    </div>

    @csrf

    <!-- Progress -->
    <div class="progress mb-4" style="height: 8px;">
        <div class="progress-bar bg-success" id="progressBar" style="width: 33%;"></div>
    </div>

    <!-- STEP 1 -->
    <div class="form-step active">
        <h6 class="mb-3 fw-bold">Personal Information</h6>

        <div class="row">

            <div class="col-md-6 mb-2">
                <label>{{__('Name')}}</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-6 mb-2">
                <label>{{__('Gender')}}</label>
                <select class="form-select" name="gender" required>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="col-md-6 mb-2">
                <label>{{__('Date of Birth')}}</label>
                <input type="date" name="dob" class="form-control">
            </div>

            <div class="col-md-6 mb-2">
                <label>{{__('National ID/Passport')}}</label>
                <input type="text" name="national_id" class="form-control">
            </div>

            <div class="col-md-6 mb-2">
                <label>{{__('Phone')}}</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="col-md-6 mb-2">
                <label>{{__('Email')}}</label>
                <input type="email" name="email" class="form-control" required>
            </div>

        </div>

        <div class="mt-3 text-end">
            <button type="button" class="btn btn-1 next-step">
                Next
            </button>
        </div>
    </div>

    <!-- STEP 2 -->
    <div class="form-step">
        <h6 class="mb-3 fw-bold">Membership & Location</h6>

        <div class="row">

            <div class="col-md-6 mb-2">
                <label>{{__('Category')}}</label>
                <select class="form-select" name="category" required>
                    <option>Independent</option>
                    <option>Cluster Member</option>
                    <option>Cooperative Member</option>
                    <option>Cluster & Cooperative Member</option>
                </select>
            </div>

            <div class="col-md-6 mb-2">
                <label>{{__('Cluster')}}</label>
                <select class="form-select" name="cluster_id" required>
                    <option value="">--{{__("Choose cluster")}}--</option>
                    @foreach($clusters as $c)
                    <option value="{{$c->id}}">{{$c->name}}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-2">
                <label>{{__('Cooperative')}}</label>
                <select class="form-select" name="cooperative_id">
                    <option value="">--{{__("Choose cooperative")}}--</option>
                    @foreach($cooperatives as $c)
                    <option value="{{$c->id}}">{{$c->name}}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-2">
                <label>{{__('Province')}}</label>
                <select class="form-select" name="province_id" id="province_id" required onchange="get_cities()">
                    <option value="">--{{__("Choose province")}}--</option>
                    @foreach($provinces as $p)
                    <option value="{{$p->id}}">{{$p->name}}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-2">
                <label>{{__('City')}}</label>
                <select class="form-select" name="city" id="cities_div"></select>
            </div>

            <div class="col-md-6 mb-2">
                <label>{{__('Address')}}</label>
                <input type="text" name="address" class="form-control">
            </div>

        </div>

        <div class="mt-3 d-flex justify-content-between">
            <button type="button" class="btn btn-secondary prev-step">
                Previous
            </button>

            <button type="button" class="btn btn-1 next-step">
                Next
            </button>
        </div>
    </div>

    <!-- STEP 3 -->
    <div class="form-step">
        <h6 class="mb-3 fw-bold">Payment & Security</h6>

        <div class="row">

            <div class="col-md-12 mb-2">
                <label>{{__('Preferred Payment Method')}}</label>
                <select class="form-select" name="payment_method">
                    <option>MOBILE MONEY</option>
                    <option>CASH</option>
                    <option>BANK TRANSFER</option>
                    <option>OTHER</option>
                </select>
            </div>

            <div class="col-md-12 mb-2">
                <label>{{__('Payment Reference')}}</label>
                <textarea class="form-control" name="payment_reference" rows="4"></textarea>
            </div>

            <div class="col-md-6 mb-2">
                <label>{{__('Password')}}</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="col-md-6 mb-2">
                <label>{{__('Confirm Password')}}</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>

        </div>

        <div class="mt-3 d-flex justify-content-between">
            <button type="button" class="btn btn-secondary prev-step">
                Previous
            </button>

            <button type="submit" class="btn btn-1">
                {{__('Proceed')}}
            </button>
        </div>
    </div>

</form>



				<!-- partner form -->

						
				<form id="form2" class="d-none" enctype="multipart/form-data">
					<div>
						<h5 class="color-1">{{__("Partner Registration")}}</h5>
						<label style="height: 3px; width: 50%; background-color: #01a657;"></label>
					</div>

					@csrf
					<div class="row">

						<div class="col-md-6 mb-2">
							<label> {{__('Name')}} </label>
							<input type="text" name="name" class="form-control" required>
						</div>



						<div class="col-md-6 mb-2">
							<label>{{__('National ID/Passport')}}</label>
							<input type="text" name="national_id" class="form-control">
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__('Phone')}}</label>
							<input type="text" name="phone" class="form-control" required>
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Email')}}</label>
							<input type="email" name="email" class="form-control" required>
						</div>

						<div class="col-md-6 mb-2">
							<label>{{__('Organization Name')}}</label>
							<input type="text" name="organization_name" class="form-control" required>
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__("Country")}}</label>

							<select class="form-select" name="country" id="country" required>
    <option value="">{{__("Select country")}}</option>

    <option value="Afghanistan">Afghanistan</option>
    <option value="Albania">Albania</option>
    <option value="Algeria">Algeria</option>
    <option value="Andorra">Andorra</option>
    <option value="Angola">Angola</option>
    <option value="Argentina">Argentina</option>
    <option value="Armenia">Armenia</option>
    <option value="Australia">Australia</option>
    <option value="Austria">Austria</option>
    <option value="Azerbaijan">Azerbaijan</option>

    <option value="Bahrain">Bahrain</option>
    <option value="Bangladesh">Bangladesh</option>
    <option value="Belarus">Belarus</option>
    <option value="Belgium">Belgium</option>
    <option value="Benin">Benin</option>
    <option value="Bhutan">Bhutan</option>
    <option value="Bolivia">Bolivia</option>
    <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
    <option value="Botswana">Botswana</option>
    <option value="Brazil">Brazil</option>
    <option value="Bulgaria">Bulgaria</option>
    <option value="Burkina Faso">Burkina Faso</option>
    <option value="Burundi">Burundi</option>

    <option value="Cambodia">Cambodia</option>
    <option value="Cameroon">Cameroon</option>
    <option value="Canada">Canada</option>
    <option value="Cape Verde">Cape Verde</option>
    <option value="Central African Republic">Central African Republic</option>
    <option value="Chad">Chad</option>
    <option value="Chile">Chile</option>
    <option value="China">China</option>
    <option value="Colombia">Colombia</option>
    <option value="Comoros">Comoros</option>
    <option value="Congo">Congo</option>
    <option value="Democratic Republic of the Congo">Democratic Republic of the Congo</option>
    <option value="Costa Rica">Costa Rica</option>
    <option value="Croatia">Croatia</option>
    <option value="Cuba">Cuba</option>
    <option value="Cyprus">Cyprus</option>
    <option value="Czech Republic">Czech Republic</option>

    <option value="Denmark">Denmark</option>
    <option value="Djibouti">Djibouti</option>
    <option value="Dominican Republic">Dominican Republic</option>

    <option value="Ecuador">Ecuador</option>
    <option value="Egypt">Egypt</option>
    <option value="El Salvador">El Salvador</option>
    <option value="Estonia">Estonia</option>
    <option value="Ethiopia">Ethiopia</option>

    <option value="Finland">Finland</option>
    <option value="France">France</option>

    <option value="Gabon">Gabon</option>
    <option value="Gambia">Gambia</option>
    <option value="Georgia">Georgia</option>
    <option value="Germany">Germany</option>
    <option value="Ghana">Ghana</option>
    <option value="Greece">Greece</option>
    <option value="Guatemala">Guatemala</option>
    <option value="Guinea">Guinea</option>
    <option value="Guinea-Bissau">Guinea-Bissau</option>
    <option value="Guyana">Guyana</option>

    <option value="Haiti">Haiti</option>
    <option value="Honduras">Honduras</option>
    <option value="Hungary">Hungary</option>

    <option value="Iceland">Iceland</option>
    <option value="India">India</option>
    <option value="Indonesia">Indonesia</option>
    <option value="Iran">Iran</option>
    <option value="Iraq">Iraq</option>
    <option value="Ireland">Ireland</option>
    <option value="Israel">Israel</option>
    <option value="Italy">Italy</option>

    <option value="Jamaica">Jamaica</option>
    <option value="Japan">Japan</option>
    <option value="Jordan">Jordan</option>

    <option value="Kenya">Kenya</option>

    <option value="Kuwait">Kuwait</option>
    <option value="Kyrgyzstan">Kyrgyzstan</option>

    <option value="Laos">Laos</option>
    <option value="Latvia">Latvia</option>
    <option value="Lebanon">Lebanon</option>
    <option value="Lesotho">Lesotho</option>
    <option value="Liberia">Liberia</option>
    <option value="Libya">Libya</option>
    <option value="Lithuania">Lithuania</option>
    <option value="Luxembourg">Luxembourg</option>

    <option value="Madagascar">Madagascar</option>
    <option value="Malawi">Malawi</option>
    <option value="Malaysia">Malaysia</option>
    <option value="Maldives">Maldives</option>
    <option value="Mali">Mali</option>
    <option value="Malta">Malta</option>
    <option value="Mexico">Mexico</option>
    <option value="Moldova">Moldova</option>
    <option value="Mongolia">Mongolia</option>
    <option value="Morocco">Morocco</option>
    <option value="Mozambique">Mozambique</option>

    <option value="Namibia">Namibia</option>
    <option value="Nepal">Nepal</option>
    <option value="Netherlands">Netherlands</option>
    <option value="New Zealand">New Zealand</option>
    <option value="Nicaragua">Nicaragua</option>
    <option value="Niger">Niger</option>
    <option value="Nigeria">Nigeria</option>
    <option value="Norway">Norway</option>

    <option value="Oman">Oman</option>

    <option value="Pakistan">Pakistan</option>
    <option value="Panama">Panama</option>
    <option value="Paraguay">Paraguay</option>
    <option value="Peru">Peru</option>
    <option value="Philippines">Philippines</option>
    <option value="Poland">Poland</option>
    <option value="Portugal">Portugal</option>

    <option value="Qatar">Qatar</option>

    <option value="Romania">Romania</option>
    <option value="Russia">Russia</option>
    <option value="Rwanda">Rwanda</option>

    <option value="Saudi Arabia">Saudi Arabia</option>
    <option value="Senegal">Senegal</option>
    <option value="Serbia">Serbia</option>
    <option value="Singapore">Singapore</option>
    <option value="South Africa">South Africa</option>
    <option value="South Korea">South Korea</option>
    <option value="Spain">Spain</option>
    <option value="Sri Lanka">Sri Lanka</option>
    <option value="Sudan">Sudan</option>
    <option value="Sweden">Sweden</option>
    <option value="Switzerland">Switzerland</option>
    <option value="Syria">Syria</option>

    <option value="Tanzania">Tanzania</option>
    <option value="Thailand">Thailand</option>
    <option value="Togo">Togo</option>
    <option value="Tunisia">Tunisia</option>
    <option value="Turkey">Turkey</option>

    <option value="Uganda">Uganda</option>
    <option value="Ukraine">Ukraine</option>
    <option value="United Arab Emirates">United Arab Emirates</option>
    <option value="United Kingdom">United Kingdom</option>
    <option value="United States">United States</option>
    <option value="Uruguay">Uruguay</option>
    <option value="Uzbekistan">Uzbekistan</option>

    <option value="Venezuela">Venezuela</option>
    <option value="Vietnam">Vietnam</option>

    <option value="Yemen">Yemen</option>

    <option value="Zambia">Zambia</option>
    <option value="Zimbabwe">Zimbabwe</option>
</select>
							
						</div>


						<div class="col-md-12 mb-2">
							<label>{{__('Address')}}</label>
							<input type="text" name="address" class="form-control">
						</div>



						<div class="col-md-6 mb-2">
							<label>{{__('Password')}}</label>
							<input type="password" name="password" class="form-control" required>
						</div>


						<div class="col-md-6 mb-2">
							<label>{{__('Confirm Password')}}</label>
							<input type="password" name="confirm_password" class="form-control" required>
						</div>



						<div class="col-md-12 mt-2">
							<button class="btn btn-1">{{__('Proceed')}}</button>
						</div>
						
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

    if(data.password!=data.confirm_password){
    	 	Swal.fire({
  title: "Error",
  text: 'Password does not match',
  icon: "error",
  confirmButtonText : 'Try again'
});	
    	return
    }

    showLoader()

  xhr.open('POST', '/save-registration-info', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)

      if(response.status=='success'){

      	//verify email
      	otp_form()


      }else{
      	 	Swal.fire({
  title: "Error",
  text: response.message,
  icon: "error",
  confirmButtonText : 'Close'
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
document.getElementById('form2').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

    if(data.password!=data.confirm_password){
    	 	Swal.fire({
  title: "Error",
  text: 'Password does not match',
  icon: "error",
  confirmButtonText : 'Try again'
});	
    	return
    }

    showLoader()

  xhr.open('POST', '/save-partner-info', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)

      if(response.status=='success'){

      	//verify email
      	partner_otp_form()


      }else{
      	 	Swal.fire({
  title: "Error",
  text: response.message,
  icon: "error",
  confirmButtonText : 'Close'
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





<script>
function otp_form(){

    Swal.fire({
        title: @json($message_title1),
        text: @json($text1),
        input: "text",
        inputPlaceholder: "",
        inputAttributes: {
            autocapitalize: "off",
            maxlength: 4
        },
        showCancelButton: true,
        confirmButtonText: "Confirm",
        showLoaderOnConfirm: true,
        preConfirm: (otp) => {

            if (!otp) {
                Swal.showValidationMessage("OTP is required");
                return false;
            }

            // Return fetch promise
            return fetch("/verify-otp", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ otp: otp })
            })
            .then(response => response.json())
            .then(data => {

                if (data.status !== 'success') {
                    throw new Error(data.message);
                }

                return data;

            })
            .catch(error => {
                Swal.showValidationMessage(error.message);
            });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {

        if (result.isConfirmed) {

            Swal.fire({
                icon: "success",
                title: @json($message_title2),
                text: @json($text2)
            }).then(() => {
                window.location.href = "/login";
            });

        }
    });

}

</script>



<script>
	function show_farmer_form(){
		document.getElementById('btn1').classList.replace('btn-light', 'btn-1');
		document.getElementById('btn2').classList.replace('btn-1', 'btn-light');


		document.getElementById('form1').classList.replace('d-none', 'd-block');
		document.getElementById('form2').classList.replace('d-block', 'd-none');


	}

	function show_partner_form(){
	document.getElementById('btn1').classList.replace('btn-1', 'btn-light');
		document.getElementById('btn2').classList.replace('btn-light', 'btn-1');

		document.getElementById('form1').classList.replace('d-block', 'd-none');
		document.getElementById('form2').classList.replace('d-none', 'd-block');

	}
</script>




<script>
function partner_otp_form(){

    Swal.fire({
        title: @json($message_title1),
        text: @json($text1),
        input: "text",
        inputPlaceholder: "",
        inputAttributes: {
            autocapitalize: "off",
            maxlength: 4
        },
        showCancelButton: true,
        confirmButtonText: "Confirm",
        showLoaderOnConfirm: true,
        preConfirm: (otp) => {

            if (!otp) {
                Swal.showValidationMessage("OTP is required");
                return false;
            }

            // Return fetch promise
            return fetch("/verify-partner-otp", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ otp: otp })
            })
            .then(response => response.json())
            .then(data => {

                if (data.status !== 'success') {
                    throw new Error(data.message);
                }

                return data;

            })
            .catch(error => {
                Swal.showValidationMessage(error.message);
            });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {

        if (result.isConfirmed) {

            Swal.fire({
                icon: "success",
                title: @json($message_title2),
                text: @json($text2)
            }).then(() => {
                window.location.href = "/login";
            });

        }
    });

}

</script>





<script>
function get_cities(){

let province_id = document.getElementById('province_id').value

const url = '/get-province-cities';


const data = {
province_id : province_id
};

return new Promise((resolve, reject) => {
const xhr = new XMLHttpRequest();
xhr.open('POST', url, true);
xhr.setRequestHeader('Content-Type', 'application/json');
xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

// CSRF token (Laravel)
const token = document.querySelector('meta[name="csrf-token"]')?.content;
if (token) {
xhr.setRequestHeader('X-CSRF-TOKEN', token);
}

xhr.onload = function () {
if (xhr.status >= 200 && xhr.status < 300) {
try {
let response  = JSON.parse(xhr.responseText)

if(response.status=='success'){

let cities_div = '';
let cities = response.cities;

cities.forEach((data) => {
            cities_div += `<option value="${data.id}">${data.name}</option>`;
        });


document.getElementById('cities_div').innerHTML = cities_div;

}else{
Swal.fire({
title: "Error",
text: response.message,
icon: "error",
confirmButtonText : 'Try again'
});


}

} catch {
reject('Invalid JSON response');
}
} else {
reject(xhr.responseText || xhr.statusText);
}
};

xhr.onerror = function () {
reject('Network error');
};

xhr.send(JSON.stringify(data));
});
}
</script>






<script>
    const steps = document.querySelectorAll(".form-step");
    const nextBtns = document.querySelectorAll(".next-step");
    const prevBtns = document.querySelectorAll(".prev-step");
    const progressBar = document.getElementById("progressBar");

    let currentStep = 0;

    function updateSteps() {

        steps.forEach((step, index) => {
            step.classList.remove("active");

            if(index === currentStep){
                step.classList.add("active");
            }
        });

        let progress = ((currentStep + 1) / steps.length) * 100;
        progressBar.style.width = progress + "%";
    }

    // VALIDATE CURRENT STEP
    function validateStep(step){

        let inputs = step.querySelectorAll("input, select, textarea");
        let valid = true;

        inputs.forEach(input => {

            // remove old error styles
            input.classList.remove("is-invalid");

            // check only required fields
            if(input.hasAttribute("required")){

                if(input.value.trim() === ""){

                    input.classList.add("is-invalid");
                    valid = false;

                }

            }

        });

        return valid;
    }

    // NEXT BUTTON
    nextBtns.forEach(btn => {

        btn.addEventListener("click", () => {

            let currentStepElement = steps[currentStep];

            // validate current step
            if(!validateStep(currentStepElement)){


                Swal.fire({
title: "Error",
text: "Please fill all required fields.",
icon: "error",
confirmButtonText : 'Try again'
});

                return;
            }

            if(currentStep < steps.length - 1){

                currentStep++;
                updateSteps();

            }

        });

    });

    // PREVIOUS BUTTON
    prevBtns.forEach(btn => {

        btn.addEventListener("click", () => {

            if(currentStep > 0){

                currentStep--;
                updateSteps();

            }

        });

    });

    updateSteps();
</script>









