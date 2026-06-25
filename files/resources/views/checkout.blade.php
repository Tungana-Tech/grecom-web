@include('./layouts/head')

@include('./layouts/header')

<div class="py-5 text-center" style="background-color:#000;">
	
	<h4 class="fw-bold color-2">{{__("CHECKOUT")}}</h4>

</div>


<section class="py-5">



	<div class="container">

    <div class="row justify-content-center">

        <!-- Checkout Form -->
        <div class="col-md-7">

            <div class="card mb-4">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">{{__("Billing Details")}}</h5>

                    <form id="form1">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{__("Full Name")}}</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label"> {{__("Phone Number")}} </label>
                                <input type="text" name="phone" class="form-control" placeholder="" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"> {{__("Email")}} </label>
                            <input type="email" name="email" required class="form-control">
                        </div>


                           <div class="row">

                             <div class="col-md-6 mb-2">
                            <label>{{__('Province')}}</label>
                            <select class="form-select" name="province_id" id="province_id" required onchange="get_cities()">
                                <option value="">--Choose province--</option>
                                @foreach($provinces as $p)
                                <option value="{{$p->id}}">{{$p->name}}</option>
                                @endforeach
                            </select>
                        </div>



                            <div class="col-md-6 mb-2">
                            <label>{{__('City')}}</label>
                            <select class="form-select" name="city" id="cities_div">
                            </select>
                        </div>
                               
                           </div>



                        <div class="mb-3">
                            <label class="form-label">{{__("Delivery Address")}}</label>
                            <textarea name="address" rows="3" class="form-control" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"> {{__("Payment Method")}} </label>
                            <select name="payment_method" class="form-select" required>
                              
                                <option value="cash">{{__("Cash on Delivery")}}</option>
                            </select>
                        </div>

                        <button class="btn btn-1 w-100 mt-2">
                            {{__("Place Order")}}
                        </button>
                    </form>

                </div>
            </div>

        </div>

        <!-- Order Summary -->
        <div class="col-md-5">

            <div class="card">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">{{__("Order Summary")}}</h5>

                    @php $total = 0; @endphp

                    @foreach(session('cart') as $item)
                        @php
                            $subTotal = $item['price'] * $item['qty'];
                            $total += $subTotal;
                        @endphp

                        <div class="d-flex justify-content-between mb-2">
                            <div>
                                <small class="fw-semibold">{{ $item['name'] }}</small><br>
                                <small class="text-muted">
                                    {{ $item['qty'] }} × {{ $global_currency }} {{ number_format($item['price']) }}
                                </small>
                            </div>

                            <small class="fw-bold">
                                {{ $global_currency }} {{ number_format($subTotal) }}
                            </small>
                        </div>
                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span>{{ $global_currency }} {{ number_format($total) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">{{__("Delivery")}}</span>
                        <span>{{__("Free")}}</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>{{__("Total")}}</span>
                        <span class="color-3">
                            {{ $global_currency }} {{ number_format($total) }}
                        </span>
                    </div>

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

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/checkout-now', true);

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
        window.location.href = "/shop";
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





