<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">



    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card mb-4">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold">{{__("Order Details")}}</h5>
                        <span class="text-muted">#{{ $order->order_no }}</span>
                    </div>

                    <!-- Customer Info -->
                    <div class="mb-3">
                        <p>
                            <strong>{{__("Customer")}}:</strong> {{ $order->name }} <br>
                            <strong>{{__("Phone")}}:</strong> {{ $order->phone }} <br>
                            <strong>{{__("Email")}}:</strong> {{ $order->email ?? 'N/A' }} <br>
                            @if($order->country_id)
                                <span class="badge bg-primary mb-1">{{__("International Order")}}</span><br>
                                <strong>{{__("Country")}}:</strong> {{ $order->country_name ?? '-' }} <br>
                                <strong>{{__("City")}}:</strong> {{ $order->intl_city ?? '-' }} <br>
                            @else
                                <span class="badge bg-success mb-1">{{__("Domestic Order")}}</span><br>
                                <strong>{{__("Province")}}:</strong> {{ $order->province_name ?? '-' }} <br>
                                <strong>{{__("City / Territory")}}:</strong> {{ $order->city_name ?? '-' }} <br>
                            @endif
                            <strong>{{__("Delivery Address")}}:</strong> {{ $order->address }}
                        </p>
                    </div>

                    <!-- Payment & Status -->
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <strong>{{__("Payment Method")}}:</strong> {{ strtoupper($order->payment_method) }}
                        </div>
                        <div>
                            <strong>{{__("Status")}}:</strong>
                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'paid' => 'success',
                                    'processing' => 'primary',
                                    'completed' => 'success',
                                    'cancelled' => 'danger'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{__("Product")}}</th>
                                    <th>{{__("Price")}}</th>
                                    <th>{{__("Qty")}}</th>
                                    <th>{{__("Subtotal")}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach($items as $item)
                                    @php $subTotal = $item->price * $item->qty; $total += $subTotal; @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-bold">{{ $item->product_name }}</td>
                                        <td>{{ $global_currency }} {{ number_format($item->price) }}</td>
                                        <td>{{ $item->qty }}</td>
                                        <td>{{ $global_currency }} {{ number_format($subTotal) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end fw-bold fs-5">
                        <span>{{__("Total")}}: {{ $global_currency }} {{ number_format($total) }}</span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="/orders" class="btn btn-1 btn-sm">
                        {{__("Back to Orders")}}
                        </a>

                        <div>
                            <!-- Update Status -->
                            <button class="btn btn-2 me-2 btn-sm" data-bs-toggle="modal" data-bs-target="#statusModal">
                             {{__("Status")}}
                            </button>

                        
                            
                                <button class="btn btn-danger btn-sm" onclick="delete_order({{$order->id}})">
                                    {{__("Delete")}}
                                </button>
                           
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>


<!-- Status Update Modal -->
<div class="modal fade" id="statusModal">
    <div class="modal-dialog modal-sm">
        <form  id="form1">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">{{__("Update Status")}}</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <select name="status" class="form-select">
                        <option value="pending" {{ $order->status=='pending' ? 'selected' : '' }}>{{__("Pending")}}</option>
                        <option value="processing" {{ $order->status=='processing' ? 'selected' : '' }}>{{__("Processing")}}</option>
                        <option value="paid" {{ $order->status=='paid' ? 'selected' : '' }}>Paid</option>
                        <option value="completed" {{ $order->status=='completed' ? 'selected' : '' }}>{{__("Completed")}}</option>
                        <option value="cancelled" {{ $order->status=='cancelled' ? 'selected' : '' }}>{{__("Cancelled")}}</option>
                    </select>
                    <input type="hidden" name="id" value="{{$order->id}}">
                </div>

                <div class="modal-footer">
                    <button class="btn btn-1 w-100">{{__("Update")}}</button>
                </div>
            </div>
        </form>
    </div>
</div>




</div>
</div>
</body>
@include('layouts/foot')
</html>




<script>
function delete_order(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete this order?',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_order_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_order_now(id){
const url = '/delete-order';


const data = {
id: id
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

Swal.fire({
position: "center",
icon: "success",
title: "Success",
text: response.message,
showConfirmButton: false,
timer: 1000,
timerProgressBar: true,
didClose: () => {
window.location.href = "/orders";
}
});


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
document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/update-order-status', true);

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
        window.location.href = "/orders";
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





