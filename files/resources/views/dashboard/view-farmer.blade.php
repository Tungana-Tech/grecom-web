<!DOCTYPE html>
<html>
@include('layouts/head')

<!-- new -->


<style>
.new-id-card {
    width: 450px;
    border-radius: 0px;
    overflow: hidden;
    font-family: Arial, sans-serif;
}

/* HEADER */
.new-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 20px;
    background: linear-gradient(135deg, #cfe8dc, #8fd3a9);
}

.new-header-text {
    text-align: center;
    flex: 1;
}

.new-header-text h5 {
    margin: 0;
    font-weight: bold;
}

.new-header-text h6 {
    margin: 0;
    font-size: 14px;
}

.new-logo {
    width: 60px;
    height: 60px;
    background: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.new-logo img {
    width: 80%;
    height: 80%;
    object-fit: contain;
}

/* BODY */
.new-card-body {
    display: flex;
    align-items: center;
    padding: 20px;
    background: linear-gradient(135deg, #e6f4ea, #a8e6cf);
}

/* PROFILE */
.new-profile img {
    width: 80px;
    height: 80px;
    border-radius: 15px;
    object-fit: cover;
    border: 3px solid #fff;
}

/* INFO */
.new-info {
    flex: 1;
    padding: 0 20px;
}

.new-info h2 {
    margin-bottom: 15px;
}

.new-info p {
    margin: 10px 0;
}

.new-info span {
    font-size: 14px;
    color: #555;
}

/* QR */
.new-qr img {
    width: 120px;
    height: 120px;
}

/* FOOTER */
.new-card-footer {
    background: #b35a00;
    color: #fff;
    text-align: right;
    padding: 10px 20px;
    font-weight: bold;
}

/* OPTIONAL HONEYCOMB PATTERN */
.new-card-footer {
    background-image: 
        radial-gradient(circle at 10px 10px, rgba(255,255,255,0.1) 2px, transparent 2px),
        radial-gradient(circle at 30px 30px, rgba(255,255,255,0.1) 2px, transparent 2px),
        linear-gradient(#b35a00, #a14f00);
    background-size: 40px 40px;
}
</style>


<style>
    @media print {

  /* Hide everything except your target div */
  body * {
    visibility: hidden;
  }

  /* Your printable div */
  #printArea, #printArea * {
    visibility: visible;
  }

  #printArea {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
  }

  /* Optional: remove margins */
  @page {
    margin: 0;
  }
}



@media print {
  * {
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }
}


@media print {
  #printArea {
    overflow: visible !important;
  }
}


</style>



<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

	<div class="mb-4">
	<a href="/view-farmers" class="btn btn-sm btn-light"> <i class="bi bi-chevron-left"></i> {{__("Back")}} </a>
	</div>

<div class="row">


<div class="col-md-4 mb-4">

    <div class="card mb-4">

        <div class="card-body text-center py-4">


          @if($farmer->photo)
              <img src="/assets/profile-photos/{{$farmer->photo}}" alt="profile" style="height:200px; width: 200px; border-radius: 100%; border: solid 4px green;">
        @endif

        <div class="mt-2">
            <h5 class="fw-bold">{{$farmer->name}} </h5>
            <h6 class="fw-bold text-muted">{{$farmer->farmer_number}} </h6>

            @if($farmer->active==1)
            <label class="badge bg-success">Active</label>
            @else
             <label class="badge bg-danger">Inactive</label>
            @endif

        </div>


        <div class="mt-3">
            <a href="/farmer-payments/{{$farmer->id}}" class="btn btn-1">Payments</a>
             <a href="/farmer-farms/{{$farmer->id}}" class="btn btn-2">Apiaries</a>
        </div>

            
        </div>
        
    </div>


    <div class="card">

        <div class="card-body">

            <h1 class="color-1"> <i class="bi bi-currency-dollar"></i> </h1>

            <div class="table-responsive">

            <table class="table table-transparent">

            <tr> <th> {{__("Payment Method")}}</th> <td> {{$farmer->payment_method}} </td> </tr>

                    <tr> <th> {{__("Payment Reference")}}</th> <td> {{$farmer->payment_reference}} </td> </tr>
                
            </table>
                
            </div>
            
        </div>
        
    </div>
    
</div>

	<div class="col-md-4 mb-4 ">

	<div class="card">


		<div class="card-body">

		<div class="mb-4">
			<h5 class="text-muted">{{__("Beekeeper Details")}}</h5>
		</div>

			<div class="table-responsive">
				<table class="table table-borderless">
				
				<tr> <th>{{__("Name")}}</th> <td> {{$farmer->name}}  </td> </tr>
				<tr> <th> {{__("Gender")}} </th> <td> {{$farmer->gender}} </td> </tr>
				<tr> <th> {{__("Date of Birth")}}</th> <td> {{$farmer->dob}} </td> </tr>
				<tr> <th> {{__("Email")}} </th> <td> {{$farmer->email}} </td> </tr>
				<tr> <th> {{__("Phone")}} </th> <td> {{$farmer->phone}} </td> </tr>
				<tr> <th> {{__("City")}} </th> <td> {{$farmer->city ?? '-'}} </td> </tr>
                <tr> <th> {{__("Province")}} </th> <td> {{$farmer->province_name ?? '-'}} </td> </tr>
				<tr> <th> {{__("Address")}} </th> <td> {{$farmer->address}} </td> </tr>

				<tr> <th> {{__("Category")}}</th> <td> <span class="badge bg-warning">{{$farmer->category}}</span> </td> </tr>

				</table>
			</div>

			
			
		</div>
		
	</div>

		
	</div>


<div class="col-md-4">

    <div class="card mb-4">
        <div class="card-body">

            <h5 class="text-muted mb-4">Cluster</h5>


            @if($cluster)
            <div class="table-responsive">
                <table class="table table-borderless">
                
                <tr> <th>{{__("Name")}}</th> <td> {{$cluster->name}}  </td> </tr>
                <tr> <th> {{__("Description")}} </th> <td>

                <div class="alert bg-light">
                     {{$cluster->description}}
                </div>
                 </td> </tr>
               

                </table>
            </div>
            @endif

            @if(!$cluster)
            <div class="alert bg-light text-center">
                 <h4> <i class="bi bi-info-circle"></i> </h4>
                <h5>Note</h5>
                <p>
                Beekeeper does not belong to any cluster
            </p>

            <button data-bs-toggle="modal" data-bs-target="#cluster_modal" class="btn btn-1 btn-sm">Assign Cluster</button>

            </div>
            @endif
            
        </div>
        
    </div>


     <div class="card mb-4">
        <div class="card-body">

            <h5 class="text-muted mb-4">Cooperative</h5>

            @if($cooperative)
            <div class="table-responsive">
                <table class="table table-borderless">
                
                <tr> <th>{{__("Name")}}</th> <td> {{$cooperative->name}}  </td> </tr>

                <tr> <th> {{__("Email")}} </th> <td>
                     {{$cooperative->email}}
                 </td> </tr>

                  <tr> <th>{{__("Phone Number")}}</th> <td> {{$cooperative->phone}}  </td> </tr>


                   <tr> <th>{{__("Address")}}</th> <td> {{$cooperative->address}}  </td> </tr>


               

                </table>
            </div>
            @endif

            @if(!$cooperative)
            <div class="alert bg-light  text-center">
                <h4> <i class="bi bi-info-circle"></i> </h4>
                <h5>Note</h5>
                <p>
                Beekeeper does not belong to any cooperative
            </p>

            <button data-bs-toggle="modal" data-bs-target="#coop_modal" class="btn btn-1 btn-sm">Assign Cooperative</button>

            </div>
            @endif
            
        </div>
        
    </div>



    
</div>


    <div class="col-md-6 mb-4 mt-4">


    <div class="row">

        <div class="col-md-6 col-6 mb-4">
        <h5 class="text-muted fw-bold">  {{ __("API CARD") }} </h5>
        <button class="btn btn-2" onclick="window.print()"> <i class="bi bi-arrow-down"></i> {{__("Download")}}</button>
    <button class="btn btn-1" onclick="window.print()"> <i class="bi bi-printer"></i> {{__("Print Card")}}</button>
        </div>

        
        
    </div>


    

<div id="printArea">
<div class="new-id-card">
    
    <!-- Header -->
    <div class="new-card-header">
        <div class="new-logo left"> <img  src="{{ asset('assets/images/logo.png') }}"> </div>
        <div class="new-header-text">
            <h6>REPUBLIQUE DEMOCRATIQUE DU CONGO</h6>
            <h6>MINISTÈRE DE L’AGRICULTURE</h6>
        </div>
        <div class="new-logo right"> <img  src="{{ asset('assets/images/gov.jpeg') }}">  </div>
    </div>

    <!-- Body -->
    <div class="new-card-body">
        
        <!-- Profile -->
        <div class="new-profile">

             @if($farmer->photo)
              <img src="/assets/profile-photos/{{$farmer->photo}}" alt="profile">
        @endif

        </div>

        <!-- Info -->
        <div class="new-info">
            <h6>CARTE DE L’APICULTEUR</h6>

            <p><span>ID Card</span><br><strong>{{$farmer->farmer_number}}</strong></p>

            <p><span>Noms</span><br><strong>{{ $farmer->name }}</strong></p>

            <p><span>Région</span><br><strong>{{$farmer->province_name ?? '-'}}</strong></p>
        </div>

        <!-- QR -->
        <div class="new-qr">
         {!! QrCode::size(70)->generate(env('APP_URL').'/verify-farmercard/'.$farmer->farmer_number); !!}
        </div>

    </div>

    <!-- Footer -->
    <div class="new-card-footer">
        <h3>API CARD</h3>
    </div>

</div>

</div>



        
    </div>



	
</div>


</div>
</div>
</body>
@include('layouts/foot')
</html>



<!-- Modal -->
<div class="modal fade" id="cluster_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-body">

        <h5 class="text-muted mb-4">Assign Cluster </h5>

        <form id="form1">
            @csrf

        <div>
            <select class="form-select" name="cluster_id" required>
                <option value="">--Choose cluster--</option>
                @foreach($clusters as $c)
                <option value="{{$c->id}}">{{$c->name}}</option>
                @endforeach
            </select>
            <input type="hidden" name="id" value="{{$farmer->id}}">
        </div>
            
             <div class="mt-4">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-1">Save changes</button>
      </div>

        </form>
  


      </div>


    </div>
  </div>
</div>




<!-- Modal -->
<div class="modal fade" id="coop_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-body">

        <h5 class="text-muted mb-4">Assign Cooperative </h5>

        <form id="form2">
            @csrf

        <div>
            <select class="form-select" name="cooperative_id" required>
                <option value="">--Choose cooperative--</option>
                @foreach($cooperatives as $c)
                <option value="{{$c->id}}">{{$c->name}}</option>
                @endforeach
            </select>
            <input type="hidden" name="user_id" value="{{$farmer->id}}">
        </div>
            
             <div class="mt-4">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-1">Save changes</button>
      </div>

        </form>
  


      </div>


    </div>
  </div>
</div>







<script>
document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/assign-cluster', true);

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
document.getElementById('form2').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/assign-cooperative', true);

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












