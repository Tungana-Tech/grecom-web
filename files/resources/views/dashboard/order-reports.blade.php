<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row">
<div class="col-md-4 mb-4">
<h5 class="text-muted"> {{__('Order Reports')}} </h5>
</div>


<div class="col-md-8">
  <small>{{__("Filter")}}</small>

<form method="GET" action="{{ url()->current() }}" class="card p-3 mb-4">
    <div class="row align-items-end">

        <div class="col-md-3 mb-3">
            <label class="form-label">{{ __("From Date") }}</label>
            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
        </div>

        <div class="col-md-3 mb-3">
            <label class="form-label">{{ __("To Date") }}</label>
            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
        </div>

        <div class="col-md-3 mb-3">
            <label class="form-label">{{ __("Order Type") }}</label>
            <select name="order_type" class="form-select">
                <option value="">{{ __("All Types") }}</option>
                <option value="domestic" {{ request('order_type')==='domestic' ? 'selected' : '' }}>{{ __("Domestic") }}</option>
                <option value="international" {{ request('order_type')==='international' ? 'selected' : '' }}>{{ __("International") }}</option>
            </select>
        </div>

        <div class="col-md-3 mb-3 d-flex gap-2">
            <button type="submit" class="btn btn-1 w-50">{{ __("Search") }}</button>
            <a href="{{ url()->current() }}" class="btn btn-light w-50">{{ __("Reset") }}</a>
        </div>

    </div>
</form>



</div>


</div>




<div class="row mb-4">
    <div class="col-md-2 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Total Orders")}}</h6>
                <h3>{{ $order_summary->total_orders ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-3">
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <h6>{{__("Domestic")}}</h6>
                <h3 class="text-success">{{ $order_summary->domestic_orders ?? 0 }}</h3>
                <small class="text-muted">{{ $global_currency }} {{ number_format($order_summary->domestic_value ?? 0) }}</small>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-3">
        <div class="card shadow-sm border-primary">
            <div class="card-body">
                <h6>{{__("International")}}</h6>
                <h3 class="text-primary">{{ $order_summary->international_orders ?? 0 }}</h3>
                <small class="text-muted">{{ $global_currency }} {{ number_format($order_summary->international_value ?? 0) }}</small>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Completed")}}</h6>
                <h3 class="text-success">{{ $order_summary->completed_orders ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Pending")}}</h6>
                <h3 class="text-warning">{{ $order_summary->pending_orders ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Total Value")}}</h6>
                <h4>{{ $global_currency }} {{ number_format($order_summary->total_value ?? 0) }}</h4>
            </div>
        </div>
    </div>
</div>








<div class="row">

    <div class="col-md-12 mb-4">

        <div class="card">
            <div class="card-body">

                <div class="mb-4">
                    <h6 class="text-muted">{{__("Orders")}}</h6>
                </div>


                <div class="table-responsive">

                    <table class="table table-striped">
    <thead>
        <tr>
            <th>{{__("Order #")}}</th>
            <th>{{__("Name")}}</th>
            <th>{{__("Email")}}</th>
            <th>{{__("Phone")}}</th>
            <th>{{__("Type")}}</th>
            <th>{{__("Amount")}}</th>
            <th>{{__("Status")}}</th>
            <th>{{__("Date")}}</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $o)
        <tr>
            <td> <a href="/view-order/{{$o->id}}" class="fw-bold color-3"> {{ $o->order_no }} </a> </td>
            <td> <strong> {{ $o->name }} </strong> </td>
            <td>{{ $o->email }}</td>
            <td>{{ $o->phone }}</td>
            <td>
                @if($o->country_id)
                    <span class="badge bg-primary">{{__("International")}}</span>
                    <br><small class="text-muted">{{ $o->country_name }}</small>
                @else
                    <span class="badge bg-success">{{__("Domestic")}}</span>
                @endif
            </td>
            <td> <strong> {{ $global_currency }}</strong> {{ number_format($o->total) }}</td>
            <td>
                <span class="badge bg-{{ $o->status=='completed'?'success':'warning' }}">
                    {{ $o->status }}
                </span>
            </td>
            <td>{{ \Carbon\Carbon::parse($o->created)->format('d M Y') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center text-muted">{{__("No orders found")}}</td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination -->
            <div class="mt-3">
                {{ $orders->links() }}
            </div>

                    
                </div>
                
            </div>
            
        </div>
        
    </div>










    <div class="col-md-12 mb-4">

        <div class="card">
            <div class="card-body">

                <div class="mb-4">
                    <h6 class="text-muted">{{__("Product Sales Summary")}}</h6>
                </div>


                <div class="table-responsive">

            <table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>{{__("Product")}}</th>
            <th>{{__("Total Quantity")}}</th>
            <th>{{__("Total Value")}}</th>
        </tr>
    </thead>
    <tbody>
        @forelse($product_sales as $index => $ps)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td> <strong> {{ $ps->product_name }} </strong> </td>
            <td>{{ $ps->total_qty }}</td>
            <td><strong> {{ $global_currency }} </strong> {{ number_format($ps->total_value, 2) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center text-muted">{{__("No product sales found")}}</td>
        </tr>
        @endforelse
    </tbody>
</table>


<!-- Pagination -->
            <div class="mt-3">
                {{ $product_sales->links() }}
            </div>

                    
                </div>
                
            </div>
            
        </div>
        
    </div>







<div class="col-md-12 mb-4">

        <div class="card">
    <div class="card-body">

        <div class="row">

            <div class="col-md-8 col-8">
             <h6 class="text-muted mb-3">
            {{__("Payment Trends")}} ({{ $year }})
        </h6>   
            </div>

            <div class="col-md-4 col-4 text-end">
                 <form method="GET" class="d-flex justify-content-end mb-3 input-group input-group-sm">
    <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
        @for($y = now()->year; $y >= now()->year - 10; $y--)
            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                {{ $y }}
            </option>
        @endfor
    </select>
</form>
                
            </div>
            
        </div>

       


         <div style="height: 300px;">
            <canvas id="paymentsChart"></canvas>
        </div>


    </div>
</div>
        
    </div>






    
</div>







</div>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@include('layouts/foot')
</html>




<script>
const ctx = document.getElementById('paymentsChart').getContext('2d');
const global_currency = @json($global_currency);

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($order_months),
        datasets: [{
            label: `Total Sale(${global_currency})`,
            data: @json($order_amounts),
            backgroundColor: '#01a657',
            borderColor: '#01a657',
            tension: 0.4,
            fill: true,
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return  `${global_currency} ` + context.raw.toLocaleString();
                    }
                }
            }
        },
        scales: {
            y: {
                ticks: {
                    callback: function(value) {
                        return `${global_currency} ` + value.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>

