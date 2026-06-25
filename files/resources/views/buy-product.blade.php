@include('./layouts/head')

@include('./layouts/header')

<div class="py-5 text-center" style="background-color:#000;">
	
	<h4 class="fw-bold color-2">{{__("BUY PRODUCT")}}</h4>

</div>


<section class="py-5">

<div class="container">

      <div class="mb-3">
            <a href="/shop" class="btn btn-sm btn-light"> <i class="bi bi-chevron-left"></i> {{__("Back")}} </a>
        </div>

	<div class="row">

    <!-- Product Image -->
    <div class="col-md-5 p-4">

        <img 
            src="/assets/product-images/{{$product->image}}" 
            class="w-100 rounded shadow-sm"
            alt="{{$product->name}}"
        >
    </div>

    <!-- Product Details -->
    <div class="col-md-5 p-4">

        <h5 class="text-muted mb-1">{{$product->name}}</h5>

        <h6 class="color-3 fw-bold mb-2">
            {{$global_currency}} {{ number_format($product->price) }}
        </h6>

        <p class="text-muted small">
            {{$product->description}}
        </p>

         {{-- Source --}}
                <p class="text-muted small flex-grow-1">
                    {{ $product->province_name}} , {{$product->city_name}}
                </p>

        <!-- Buy Section -->
        <form id="form1" class="mt-3">
            @csrf
            <input type="hidden" name="product_id" value="{{$product->id}}">
            <input type="hidden" name="product_image" value="{{$product->image}}">
            <input type="hidden" name="product_description" value="{{$product->description}}">
            <div class="d-flex align-items-center gap-2 mb-2">
                <button class="btn btn-1" type="button" onclick="decrement_qty()">-</button>
                <input 
                    type="number" 
                    name="qty" 
                    value="1" 
                    min="1"
                    id="qty" 
                    class="form-control form-control-sm w-25"
                >
                <button class="btn btn-1" type="button" onclick="increment_qty()">+</button>

                <button type="submit" class="btn btn-1">
                    <i class="bi bi-cart-plus"></i> {{__("Add to Cart")}}
                </button>
            </div>
        </form>

    </div>

</div>

	
</div>


</section>




@include('./layouts/footer')
@include('./layouts/foot')

<script>
    function decrement_qty(){
        if(document.getElementById('qty').value>1){
            document.getElementById('qty').value--
        }
    }
     function increment_qty(){
        document.getElementById('qty').value++
    }
</script>



<script>
document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/add-product-to-cart', true);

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
    timer: 1000,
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

