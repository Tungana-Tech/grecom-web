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
	<h5 class="text-muted mb-4"> {{__('Payments')}} </h5>
	
	</div>

		  <div class="col-md-6 text-end mb-4">


        <div class="d-flex flex-wrap justify-content-md-end gap-2">

                <a href="/export-payments" class="btn btn-sm btn-1"> <i class="bi bi-file-earmark-excel"></i> {{__("Export")}}</a>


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
                <a href="/payments" class="btn btn-sm btn-danger">x</a>
            </form>

      
          

        </div>
		
	</div>
	
</div>


<div class="table-responsive">

<table class="table table-striped table-borderless ">
<thead>
<tr>
<th>#</th>
<th>{{__("Beekeeper")}}</th>
<th>{{__("Phone")}}</th>
<th>{{__("Collection Batch#")}}</th>
<th>{{__("Amount")}}</th>
<th>{{__("Payment Method")}}</th>
<th>{{__("Status")}}</th>
<th>{{__("Paid At")}}</th>
<th class="text-end">{{__("Action")}}</th>
</tr>
</thead>
<tbody>
@forelse($payments as $payment)
<tr>
<td> <a class="color-3 fw-bold" href="/record-payment/{{$payment->id}}"> {{ $payment->id }} </a> </td>

<td>
<strong>{{ $payment->farmer_name }}</strong>
</td>

<td>{{ $payment->farmer_phone }}</td>

<td> <a href="/collection-honey-tests/{{$payment->collection_id}}" class="color-3 fw-bold"> {{ $payment->batch_id }} </a> </td>


<td>
<strong> {{$global_currency}} {{ number_format($payment->amount, 2) }}</strong>
</td>

<td class="text-capitalize">
{{ $payment->payment_method ?? '-' }}
</td>

<td>
@if($payment->status === 'paid')
<span class="badge bg-success">{{__("Paid")}}</span>
@elseif($payment->status === 'pending')
<span class="badge bg-warning text-dark">{{__("Pending")}}</span>
@else
<span class="badge bg-danger">{{__("Failed")}}</span>
@endif
</td>

<td>
{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y') : '-' }}
</td>

<td class="text-end">

@if($payment->status!='paid')
<a href="/record-payment/{{$payment->id}}" class="btn btn-sm btn-1">{{__("Record Payment")}}</a>
@else
<a href="/record-payment/{{$payment->id}}" class="btn btn-sm btn-1">{{__("View Receipt")}}</a>
@endif

</td>

</tr>
@empty
<tr>
<td colspan="9" class="text-center text-muted py-4">
{{__("No payments found")}}
</td>
</tr>
@endforelse
</tbody>
</table>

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






