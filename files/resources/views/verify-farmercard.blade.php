@include('./layouts/head')


<!-- new -->


<style>
.new-id-card {
    width: 100%;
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
    font-size: 10px;
}

.new-logo {
    width: 40px;
    height: 40px;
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
    width: 60px;
    height: 60px;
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



@include('./layouts/header')


<section class="py-5">

	<div class="container">

		<div class="row justify-content-center">


<div class="col-md-6 mb-4">

	<div class="card">
		<div class="card-body">
			

			<div class="row">
				<div class="col-md-12 mb-4">
				<h5 class="text-muted">{{__("Beekeeper API Card")}}</h5>	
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
            <h6 style="font-size:10px;">CARTE DE L’APICULTEUR</h6>

            <p style="font-size:10px;"><span>ID Card</span><br><strong>{{$farmer->farmer_number}}</strong></p>

            <p style="font-size:10px;"><span>Noms</span><br><strong>{{ $farmer->name }}</strong></p>

            <p style="font-size:10px;"><span>Région</span><br><strong>{{$farmer->province_name ?? '-'}}</strong></p>
        </div>

        <!-- QR -->
        <div class="new-qr">
         {!! QrCode::size(50)->generate(env('APP_URL').'/verify-farmercard/'.$farmer->farmer_number); !!}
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
		
	</div>



</section>




@include('./layouts/footer')
@include('./layouts/foot')

