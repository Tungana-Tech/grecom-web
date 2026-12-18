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
<h5 class="text-muted"> {{__('Payment Reports')}} </h5>
</div>


<div class="col-md-8">
  <small>{{__("Filter")}}</small>

<form method="GET" action="{{ url()->current() }}" class="card p-3 mb-4">
    <div class="row align-items-end">

        <div class="col-md-4 mb-3">
            <label class="form-label">{{ __("From Date") }}</label>
            <input 
                type="date" 
                name="from_date" 
                class="form-control"
                value="{{ request('from_date') }}"
            >
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">{{ __("To Date") }}</label>
            <input 
                type="date" 
                name="to_date" 
                class="form-control"
                value="{{ request('to_date') }}"
            >
        </div>

        <div class="col-md-4 mb-3 d-flex gap-2">
            <button type="submit" class="btn btn-1 w-50">
               {{ __("Search") }}
            </button>

            <a href="{{ url()->current() }}" class="btn btn-light w-50">
               {{ __("Reset") }}
            </a>
        </div>

    </div>
</form>



</div>


</div>






<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Total Paid")}}</h6>
                <h4 class="text-success">
                    {{ $global_currency }} {{ number_format($payment_summary->total_paid) }}
                </h4>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Total Pending")}}</h6>
                <h4 class="text-warning">
                    {{ $global_currency }} {{ number_format($payment_summary->total_pending) }}
                </h4>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Paid Payments")}}</h6>
                <h4>{{ $payment_summary->paid_count }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Pending Payments")}}</h6>
                <h4>{{ $payment_summary->pending_count }}</h4>
            </div>
        </div>
    </div>
</div>




<div class="row">

	<div class="col-md-4">

		<div class="card mb-4">
			<div class="card-body">

				<div class="mb-4">
					<h6 class="text-muted"> {{__("Top 10 Earning Beekeepers")}} </h6>
				</div>

				<div class="table-responsive">

					<table class="table table-striped table-borderless table-hover ">
    <thead>
        <tr>
            <th>#</th>
            <th>{{__("Beekeeper")}}</th>
            <th>{{__("Total Earned")}}</th>
            <th>{{__("Payments")}}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($top_farmers as $index => $f)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td><strong> {{ $f->farmer_name }} </strong> </td>
            <td class="text-success">
                <strong>{{ $global_currency }}</strong> {{ number_format($f->total_earned) }}
            </td>
            <td>{{ $f->payments_count }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

					
				</div>
				
			</div>
			
		</div>
		
	</div>





	<div class="col-md-4">

		<div class="card mb-4">
			<div class="card-body">

				<div class="mb-4">
					<h6 class="text-muted"> {{__("Payment Methods Report")}} </h6>
				</div>

				<div class="row mb-4">
@foreach($payment_methods as $p)
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{ $p->payment_method }}</h6>
                <h5 class="text-success">
                    {{ $global_currency }} {{ number_format($p->total_amount) }}
                </h5>
                <small>{{ $p->payments_count }} payments</small>
            </div>
        </div>
    </div>
@endforeach
</div>

				
			</div>
			
		</div>
		
	</div>



	<div class="col-md-4">


	<div class="card mb-4">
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
        labels: @json($payment_months),
        datasets: [{
            label: `Payments(${global_currency})`,
            data: @json($payment_amounts),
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

