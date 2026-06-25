<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

<div class="col-md-12">


<div class="card mb-4">
<div class="card-body">



<div class="row">

  <div class="col-md-6">
  <h5 class="text-muted mb-4"> {{__('Products')}} </h5>
  
  </div>


      <div class="col-md-6 text-end mb-4">

        <div class="d-flex flex-wrap justify-content-md-end gap-2">

            <!-- Search -->
            <form method="GET" class="input-group input-group-sm">
                
                <input type="date" name="from_date" class="form-control">
                <input type="date" name="to_date" class="form-control">

                <input
                    type="search"
                    name="searchq"
                    class="form-control"
                    placeholder="Search by Name"
                    value="{{ request('searchq') }}"
                >
                <button class="btn btn-1 btn-sm">{{__("Search")}}</button>
                <a href="/view-products" class="btn btn-sm btn-danger">x</a>
            </form>

    
        </div>
    
  </div>
  
</div>




<div class="table-responsive">

<table class="table table-borderless table-striped">

<thead>
<tr>
<th> {{__("Image")}}</th> <th> {{__("Name")}}</th> <th> {{__("Price")}}</th> <th> {{__("Description")}}</th> <th> {{__('Source')}} </th>   <th class="text-end"> {{__('Action')}}  </th>
</tr>
</thead>

<body>

@foreach($products as $p)
<tr>
  <td> <img src="/assets/product-images/{{$p->image}}" style="height: 30px; width: 30px; border-radius: 8px;"> </td>

  <td>
    {{$p->name}}
  </td>

   <td>
    <strong>{{$global_currency}}</strong> {{number_format($p->price)}}
  </td>

 <td>
    {{ \Illuminate\Support\Str::limit($p->description, 50) }}
</td>


<td>
{{$p->province_name}} <br /> <small class="text-muted">{{$p->city_name}}</small>, <small class="text-muted">{{$p->address}}</small>
</td>



  <td class="text-end">
    <a href="/edit-product/{{$p->id}}" class="btn btn-1 btn-sm">{{__("Edit")}}</a>
    <button class="btn btn-sm btn-danger" onclick="delete_product({{$p->id}})">{{__("Delete")}}</button>
  </td>

</tr>
@endforeach

</body>

</table>

</div>

<!-- Pagination Links -->
<div class="d-flex justify-content-center">
{{ $products->links('pagination::bootstrap-5') }}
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



<script>
function delete_product(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete this product?',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_product_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>




<script>
function delete_product_now(id){
const url = '/delete-product-now';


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
timer: 3000,
timerProgressBar: true,
didClose: () => {
window.location.href = "/view-products";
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








