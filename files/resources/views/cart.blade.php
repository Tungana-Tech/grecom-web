@include('./layouts/head')

@include('./layouts/header')

<div class="py-5 text-center" style="background-color:#000;">
	
	<h4 class="fw-bold color-2">{{__("CART")}}</h4>

</div>


<section class="py-5">

<div class="container my-4">

    <div class="row justify-content-center">
        <div class="col-md-9">

            <div class="card">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">{{__("Shopping Cart")}}</h5>

                    @if(session('cart') && count(session('cart')) > 0)

                        @php $total = 0; @endphp

                        @foreach(session('cart') as $item)
                            @php
                                $subTotal = $item['price'] * $item['qty'];
                                $total += $subTotal;
                            @endphp

                            <div class="row align-items-center border-bottom py-3">

                                <!-- Image -->
                                <div class="col-md-2 mb-2">
                                    <img 
                                        src="/assets/product-images/{{ $item['image'] }}" 
                                        class="img-fluid rounded"
                                    >
                                </div>

                                <!-- Product -->
                                <div class="col-md-3">
                                    <h6 class="mb-1">{{ $item['name'] }}</h6>
                                    <small class="text-muted">
                                        {{ $global_currency }} {{ number_format($item['price']) }}
                                    </small>
                                </div>

                                <!-- Quantity -->
                                <div class="col-md-3">
                                    <form id="form1" class="d-flex align-items-center">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">

                                        <input 
                                            type="number" 
                                            name="qty" 
                                            value="{{ $item['qty'] }}" 
                                            min="1"
                                            class="form-control form-control-sm w-50 me-2"
                                        >

                                        <button class="btn btn-1 btn-sm">
                                            {{__("Update")}}
                                        </button>
                                    </form>
                                </div>

                                <!-- Subtotal -->
                                <div class="col-md-2 fw-bold">
                                    {{ $global_currency }} {{ number_format($subTotal) }}
                                </div>

                                <!-- Remove -->
                                <div class="col-md-2 text-end">
                                    <form  id="form2">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                                        <button class="btn btn-outline-danger btn-sm">
                                            {{__("Remove")}}
                                        </button>
                                    </form>
                                </div>

                            </div>
                        @endforeach

                        <!-- Totals -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <h6 class="fw-bold mb-0">Total</h6>
                            <h5 class="fw-bold color-3 mb-0">
                                {{ $global_currency }} {{ number_format($total) }}
                            </h5>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="/shop" class="btn btn-2">
                                {{__("Continue Shopping")}}
                            </a>

                            <a href="/checkout" class="btn btn-1">
                                {{__("Proceed to Checkout")}}
                            </a>
                        </div>

                    @else
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-cart-x fs-2"></i>
                            <p class="mt-2">Your cart is empty</p>

                            <a href="/shop" class="btn btn-1 mt-2">
                                {{__("Start Shopping")}}
                            </a>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>

</div>




</section>




@include('./layouts/footer')
@include('./layouts/foot')



<script>
document.getElementById('form2').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/remove-product-from-cart', true);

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
        window.location.href = "/cart";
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
document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/update-cart', true);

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
        window.location.href = "/cart";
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



