<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">


    <div class="card">
        <div class="card-body">

        


            <div class="row">

    <div class="col-md-6">
    <h5 class="text-muted mb-4"> {{__('Orders')}} </h5>
    
    </div>


          <div class="col-md-6 text-end mb-4">

        <div class="d-flex flex-wrap justify-content-md-end gap-2">

            <!-- Search -->
            <form method="GET" class="input-group input-group-sm">

                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">

                <select name="order_type" class="form-select form-select-sm">
                    <option value="">{{__("All Types")}}</option>
                    <option value="domestic" {{ request('order_type')==='domestic' ? 'selected' : '' }}>{{__("Domestic")}}</option>
                    <option value="international" {{ request('order_type')==='international' ? 'selected' : '' }}>{{__("International")}}</option>
                </select>

                <input
                    type="search"
                    name="searchq"
                    class="form-control"
                    placeholder="Search"
                    value="{{ request('searchq') }}"
                >
                <button class="btn btn-1 btn-sm">{{__("Search")}}</button>
                <a href="/orders" class="btn btn-sm btn-danger">x</a>
            </form>

    
        </div>
        
    </div>
    
</div>




            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{__("Order No")}}</th>
                            <th>{{__("Customer")}}</th>
                            <th>{{__("Phone")}}</th>
                            <th>{{__("Type")}}</th>
                            <th>{{__("Total")}}</th>
                            <th>{{__("Payment")}}</th>
                            <th>{{__("Status")}}</th>
                            <th>{{__("Date")}}</th>
                            <th class="text-end">{{__("Actions")}}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                   <a href="/view-order/{{$order->id}}" class="fw-bold color-3"> {{ $order->order_no }}</a>
                                </td>

                                <td>{{ $order->name }}</td>

                                <td>{{ $order->phone }}</td>

                                <td>
                                    @if($order->country_id)
                                        <span class="badge bg-primary">{{__("International")}}</span>
                                        <br><small class="text-muted">{{ $order->country_name }}</small>
                                    @else
                                        <span class="badge bg-success">{{__("Domestic")}}</span>
                                    @endif
                                </td>

                                <td>
                                    <strong>{{ $global_currency }}</strong>
                                    {{ number_format($order->total) }}
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ strtoupper($order->payment_method) }}
                                    </span>
                                </td>

                                <td>
                                    @php
                                        $statusColors = [
                                            'pending'   => 'warning',
                                            'paid'      => 'success',
                                            'processing'=> 'primary',
                                            'completed' => 'success',
                                            'cancelled' => 'danger'
                                        ];
                                    @endphp

                                    <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($order->created)->format('d M Y') }}
                                </td>

                                <td class="text-end">

                                    <a href="/view-order/{{$order->id}}"
                                       class="btn btn-1 btn-sm">
                                        {{__("View")}}
                                    </a>

                                   

                                    
                                        <button class="btn btn-danger btn-sm" onclick="delete_order({{$order->id}})">
                                            {{__("Delete")}}
                                        </button>
                                    

                                </td>
                            </tr>


                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    {{__("No orders found")}}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $orders->links() }}
            </div>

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







