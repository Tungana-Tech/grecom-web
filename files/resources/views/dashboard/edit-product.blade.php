<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

	<div class="col-md-6">


		<div class="card mb-4">
			<div class="card-body">

				<h5 class="text-muted"> {{__('Edit Product')}} </h5>

				<form id="form1" enctype="multipart/form-data">
					@csrf
					<div class="row">

            <div class="col-md-6 mb-2">
              <label> {{__('Name')}} </label>
              <input type="text" name="name" class="form-control" required value="{{$product->name}}">
                <input type="hidden" name="id" required value="{{$product->id}}">
            </div>



						<div class="col-md-6 mb-2">
							<label> {{__('Image')}} </label>
							<input type="file" name="image" class="form-control">
						</div>


              <div class="col-md-12 mb-2">
              <label> {{__('Price')}} </label>
              <input type="number" min="1" name="price" class="form-control" required value="{{$product->price}}">
            </div>


            <div class="col-md-12 mb-2">
              <label> {{__('Description')}} </label>
              <textarea class="form-control" name="description" rows="4">{{$product->description}}</textarea>
            </div>

              <div class="col-md-6 mb-2">
              <label> {{__('Province')}} </label>
              <select class="form-select" name="province_id" onchange="get_cities()" id="province">
               <option value="">--Choose province--</option> 
               @foreach($provinces as $p)
               <option value="{{$p->id}}" @if($p->id==$product->province_id) selected @endif >{{$p->name}}</option>
               @endforeach
              </select>
            </div>

             <div class="col-md-6 mb-2">
              <label> {{__('City')}} </label>
              <select class="form-select" name="city_id" id="city">
               <option value="">--Choose city--</option> 
              </select>
            </div>

             <div class="col-md-12 mb-2">
              <label> {{__('Address')}} </label>
              <input type="text" value="{{$product->address}}"  name="address" class="form-control">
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

  xhr.open('POST', '/edit-product-now', true);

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
        window.location.href = "/view-products";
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

let city_id = @json($product->city_id)

function get_cities(){

let id = document.getElementById('province').value


const url = '/get-province-cities';


const data = {
province_id : id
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

let cities =  response.cities
let cities_div = document.getElementById('city')
let cities_div_2 = ''
let selected  = ''

cities.forEach((data)=>{
if(data.id==city_id){
  selected = 'selected'
}else{
  selected = ''
}
cities_div_2 +=`<option value="${data.id}" ${selected} >${data.name}</option>`
})


cities_div.innerHTML = cities_div_2


}else{


//error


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

get_cities()


</script>








