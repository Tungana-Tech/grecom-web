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

<h5 class="text-muted mb-4"> {{__('Payments for ')}} {{$farmer->name}} </h5>


<div class="row">

		<div class="col-md-3 mb-4">
        <div class="card shadow-sm bg-light">
            <div class="card-body text-center">
                <small class="text-muted">Total Payments</small>
                <h4 class="fw-bold text-success">{{$global_currency}} {{number_format($total_payments)}} </h4>
            </div>
        </div>
    </div>


    <div class="col-md-3 mb-4">
        <div class="card shadow-sm bg-light ">
            <div class="card-body text-center">
                <small class="text-muted">Pending Payouts</small>
                <h4 class="fw-bold text-danger">{{$global_currency}} {{number_format($pending_payouts)}}</h4>
            </div>
        </div>
    </div>
		
	</div>


<div class="table-responsive">

<table class="table table-striped table-borderless ">
<thead>
<tr>
<th>#</th>
<th>Collection Batch#</th>
<th>Amount</th>
<th>Payment Method</th>
<th>Status</th>
<th>Paid At</th>
<th class="text-end">Action</th>
</tr>
</thead>
<tbody>
@forelse($payments as $payment)
<tr>
<td> <a class="color-3 fw-bold" href="/record-payment/{{$payment->id}}"> {{ $payment->id }} </a> </td>


<td> <a href="/collection-honey-tests/{{$payment->collection_id}}" class="color-3 fw-bold"> {{ $payment->batch_id }} </a> </td>


<td>
<strong> {{$global_currency}} {{ number_format($payment->amount, 2) }}</strong>
</td>

<td class="text-capitalize">
{{ $payment->payment_method ?? '-' }}
</td>

<td>
@if($payment->status === 'paid')
<span class="badge bg-success">Paid</span>
@elseif($payment->status === 'pending')
<span class="badge bg-warning text-dark">Pending</span>
@else
<span class="badge bg-danger">Failed</span>
@endif
</td>

<td>
{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y') : '-' }}
</td>

<td class="text-end">

@if($payment->status!='paid')
<a href="/record-payment/{{$payment->id}}" class="btn btn-sm btn-1">Record Payment</a>
@else
<a href="/record-payment/{{$payment->id}}" class="btn btn-sm btn-1">View  Receipt</a>
@endif

</td>

</tr>
@empty
<tr>
<td colspan="9" class="text-center text-muted py-4">
No payments found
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






