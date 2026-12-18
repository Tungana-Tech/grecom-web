@php
if(session('role') !== 0) {
echo "<script>
window.location.href='/logout'
</script>";
exit;
}
@endphp

<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')





<div class="main">


	<div class="mb-4">
		<h6 class="text-muted"> {{__('Dashboard - Nyuki Tech Digital Platform')}} </h6>
	</div>

	<div class="row">

    <div class="col-md-2 mb-4 col-6">
        <div class="card shadow-sm bg-soft-success text-success">
            <div class="card-body text-center">
            	<h6 class="color-3"> <i class="bi bi-people-fill"></i> </h6>
                <small class="text-muted">{{__("Beekeepers")}}</small>
                <h4 class="fw-bold">{{number_format($totals['total_farmers'])}}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-4 col-6">
        <div class="card shadow-sm bg-soft-danger text-danger">
            <div class="card-body text-center">
            	<h6> <i class="bi bi-geo-alt-fill"></i> </h6>
                <small class="text-muted">{{__("Apiaries")}}</small>
                <h4 class="fw-bold">{{number_format($totals['total_farms'])}}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-4">
        <div class="card shadow-sm text-info bg-soft-info">
            <div class="card-body text-center">
            	<h6> <i class="bi bi-layers-fill"></i> </h6>
                <small class="text-muted">{{__("Hives")}}</small>
                <h4 class="fw-bold">{{number_format($totals['total_hives'])}}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-4">
        <div class="card shadow-sm bg-soft-primary text-primary">
            <div class="card-body text-center">
            	<h6> <i class="bi bi-collection-fill"></i> </h6>
                <small class="text-muted">{{__("Honey Collected (kg)")}}</small>
                <h4 class="fw-bold">{{number_format($totals['total_honey'])}}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-4 col-6">
        <div class="card shadow-sm bg-soft-dark text-dark">
            <div class="card-body text-center">
            	<h6> <i class="bi bi-card-checklist"></i> </h6>
                <small class="text-muted">{{__("Passed Tests")}}</small>
                <h4 class="fw-bold">{{number_format($totals['approved_tests'])}}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-4 col-6">
        <div class="card shadow-sm bg-soft-warning text-warning">
            <div class="card-body text-center">
            	<h6> <i class="bi bi-credit-card"></i> </h6>
                <small class="text-muted">{{__("Pending Payments")}}</small>
                <h4 class="fw-bold">{{number_format($totals['pending_payments'])}}</h4>
            </div>
        </div>
    </div>

</div>

<div class="row mb-2">

    <div class="col-md-4 mb-4 col-6">
        <div class="card shadow-sm bg-soft-info text-info">
            <div class="card-body text-center">
                <h6><i class="bi bi-briefcase-fill"></i></h6>
                <small class="text-muted">{{__("Partners")}}</small>
                <h4 class="fw-bold">{{number_format($totals['total_partners'])}}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4 col-6">
        <div class="card shadow-sm bg-soft-success text-success">
            <div class="card-body text-center">
                <h6><i class="bi bi-house-fill"></i></h6>
                <small class="text-muted">{{__("Honey Sold (Domestic)")}}</small>
                <h4 class="fw-bold">{{number_format($totals['honey_sold_domestic'])}} <small class="fs-6">{{__("units")}}</small></h4>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4 col-6">
        <div class="card shadow-sm bg-soft-primary text-primary">
            <div class="card-body text-center">
                <h6><i class="bi bi-airplane-fill"></i></h6>
                <small class="text-muted">{{__("Honey Exported")}}</small>
                <h4 class="fw-bold">{{number_format($totals['honey_exported'])}} <small class="fs-6">{{__("units")}}</small></h4>
            </div>
        </div>
    </div>

</div>

<div class="row">
	<div class="col-md-6">

		<div class="mb-4">
	<h6 class="text-muted">{{__("Payment Reports")}}</h6>
</div>

	<div class="row">

		<div class="col-md-6 mb-4">
        <div class="card shadow-sm bg-soft-success text-success">
            <div class="card-body text-center">
                <small class="text-muted">{{__("Total Payments (This Month)")}}</small>
                <h4 class="fw-bold">{{$global_currency}} {{number_format($totals['total_payments_this_month'])}} </h4>
            </div>
        </div>
    </div>


    <div class="col-md-6 mb-4">
        <div class="card shadow-sm bg-soft-danger text-danger ">
            <div class="card-body text-center">
                <small class="text-muted">{{__("Pending Payouts")}}</small>
                <h4 class="fw-bold">{{$global_currency}} {{number_format($totals['pending_payouts'])}}</h4>
            </div>
        </div>
    </div>
		
	</div>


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




		<div class="card mb-4">
			<div class="card-body">

        <div class="row">

          <div class="col-md-8 mb-4">
            <h6 class="text-muted">{{__("Logistics(This Week)")}}</h6>
        
          </div>


        </div>



        <div class="table-responsive">
          <table class="table table-borderless table-striped table-sm">
            <thead>
              
              <tr>
                <th> {{__('Reference#')}} </th>  <th> {{__('Dispatch Date')}} </th>  <th> {{__('Source')}} </th>  <th> {{__('Destination')}} </th>  <th> {{__('Status')}} </th> <th> {{__('Transporter')}}</th> 
              </tr>

            </thead>

            <tbody>
              @foreach($this_week_logistics as $l)
              <tr>
                <td> 

               <a class="color-3 fw-bold" href="/view-transportation/{{$l->id}}"> {{$l->reference_number}} </td> 

                <td> {{ \Carbon\Carbon::parse($l->dispatch_date)->format('d M Y') }} </td>
                

                <td>

                @if($l->source_type=='Farm')
                {{$l->farm_name}}
                @endif

                @if($l->source_type=='Center')
                {{$l->source_center_name}}
                @endif
                 
                </td> 

                <td> {{$l->destination_center_name}} </td> 

                <td>
    @if($l->status === 'Received')
        <span class="badge bg-success">Received</span>
    @elseif($l->status === 'In Transit')
        <span class="badge bg-warning text-dark">In Transit</span>
    @elseif($l->status === 'Cancelled')
        <span class="badge bg-danger">Cancelled</span>
    @else
        <span class="badge bg-secondary">
            {{ $l->status ?? 'Pending' }}
        </span>
    @endif
</td>


                 <td> {{$l->transporter_name}} </td>
              </tr>
              @endforeach
            </tbody>

          </table>
          
        </div>



			</div>
			
		</div>






<!-- new row -->

<div class="row">

    <div class="col-md-6 mb-4">

        <div class="card">

            <div class="card-body">

                <h6 class="text-muted"> {{__("Distribution Of Beekeepers By Province")}} </h6>

                <div class="table-responsive">

                <table class="table table-striped">
                    <thead>
                        <tr> <th>{{__("Province")}}</th> <th class="text-end">{{__("Beekeepers")}}</th> </tr>
                    </thead>

                    <tbody>
                        @foreach($farmers_by_province as $f)
                        <tr> <td> {{$f->name}} </td> <td class="text-end fw-bold"> {{$f->farmers}} </td> </tr>
                        @endforeach
                    </tbody>
                </table>

                </div>
                
            </div>
            
        </div>
        
    </div>



        <div class="col-md-6 mb-4">

        <div class="card">

            <div class="card-body">

                <h6 class="text-muted"> Distribution Of Users By Roles </h6>

                <div class="table-responsive">

                <table class="table table-striped">
                    <thead>
                        <tr> <th>{{__("Role")}}</th> <th class="text-end">{{__("Users")}}</th> </tr>
                    </thead>

                    <tbody>
                        @foreach($users_by_roles as $f)
                        <tr> <td> {{$f->role}} </td> <td class="text-end fw-bold"> {{$f->users}} </td> </tr>
                        @endforeach
                    </tbody>
                </table>

                </div>
                
            </div>
            
        </div>
        
    </div>



    
</div>





		
	</div>





<div class="col-md-6">

<div class="mb-4">
	<h6 class="text-muted">{{__("Honey Collection Reports")}}</h6>
</div>

<div class="card mb-4">

<div class="card-body">
	
<div class="row">

	<div class="col-md-8 col-8">
    		 <h6 class="text-muted mb-3">
            {{__("Honey Collection Trends")}} ({{ $collection_year }})
        </h6>	
    		</div>

    		<div class="col-md-4 col-4 text-end">
    			 <form method="GET" class="d-flex justify-content-end mb-3 input-group input-group-sm">
    <select name="collection_year" class="form-select form-select-sm" onchange="this.form.submit()">
        @for($y = now()->year; $y >= now()->year - 10; $y--)
            <option value="{{ $y }}" {{ $collection_year == $y ? 'selected' : '' }}>
                {{ $y }}
            </option>
        @endfor
    </select>
</form>
    			
    		</div>
	
</div>


<div style="height: 300px;">
            <canvas id="collectionChart"></canvas>
        </div>


</div>
	
</div>



<div class="card mb-4">
	<div class="card-body">

		<div class="mb-4">
			<h6 class="text-muted">{{__("Recent Collections")}}</h6>
		</div>



			<div class="table-responsive">
      <table class="table table-borderless table-striped table-sm">
        <thead>
          <tr> <th>{{__('Batch#')}}</th> <th>{{__('Collection Date')}}</th> <th>{{__('Apiary')}}</th> <th>{{__('Quantity')}}</th> </tr>
        </thead>
        <tbody>
          @foreach($recent_collections as $c)
          <tr>
            <td> <a class="fw-bold color-3" href="/collection-honey-tests/{{$c->id}}">{{$c->batch_id}}</a> </td> <td>{{ \Carbon\Carbon::parse($c->date_collected)->format('d M Y') }}
 </td> <td> {{$c->farm_name}} </td> <td> {{number_format($c->qty)}}{{__('Kgs')}} </td> 


          </tr>
          @endforeach
        </tbody>
      </table>
        
      </div>


		
	</div>
	
</div>



<div class="card">
    <div class="card-body">
        <h6 class="text-muted mb-3">{{__("Honey Tests Status")}}</h6>

        <div style="height: 260px;">
            <canvas id="honeyTestPie"></canvas>
        </div>
    </div>
</div>







</div>



	

</div>






</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>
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




<script>
const ctx2 = document.getElementById('collectionChart').getContext('2d');

new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: @json($collection_months),
        datasets: [{
            label: `Honey Collection(KGS)`,
            data: @json($collection_amounts),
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
                        return  `` + context.raw.toLocaleString();
                    }
                }
            }
        },
        scales: {
            y: {
                ticks: {
                    callback: function(value) {
                        return `` + value.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>



<script>
const ctx3 = document.getElementById('honeyTestPie');

new Chart(ctx3, {
    type: 'pie',
    data: {
        labels: @json($test_labels),
        datasets: [{
            data: @json($test_values),
            backgroundColor: [
                '#198754', // PASS - green
                '#FF5252'  // FAIL - red
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: false,
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        return `${ctx.label}: ${ctx.raw}`;
                    }
                }
            }
        }
    }
});
</script>








