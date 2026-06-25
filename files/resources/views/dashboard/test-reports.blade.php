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
<h5 class="text-muted"> {{__('Test Reports')}} </h5>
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
    <div class="col-md-2 mb-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>{{__("Total Tests")}}</h6>
                <h3>{{ $honey_summary->total_tests }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>{{__("Passed")}}</h6>
                <h3 class="text-success">{{ $honey_summary->passed_tests }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>{{__("Failed")}}</h6>
                <h3 class="text-danger">{{ $honey_summary->failed_tests }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>{{__("Stage 1 Qty")}}</h6>
                <h3>{{ number_format($honey_summary->stage1_qty) }} Kgs</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>{{__("Stage 2 Qty")}}</h6>
                <h3>{{ number_format($honey_summary->stage2_qty) }} Kgs</h3>
            </div>
        </div>
    </div>
</div>






<div class="row">

    <div class="col-md-4 mb-4">

        <div class="card">
    <div class="card-body">
        <h6 class="text-muted mb-3">{{__("Honey Tests Status")}}</h6>

        <div style="height: 260px;">
            <canvas id="honeyTestPie"></canvas>
        </div>
    </div>
</div>
        
    </div>


        <div class="col-md-8 mb-4">


    <div class="card">
    <div class="card-body">

        <div class="row">

            <div class="col-md-8 col-8">
             <h6 class="text-muted mb-3">
            {{__("Testing Trends")}} ({{ $year }})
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
            <canvas id="testingChart"></canvas>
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
const ctx3 = document.getElementById('honeyTestPie');

new Chart(ctx3, {
    type: 'pie',
    data: {
        labels: @json($test_labels),
        datasets: [{
            data: @json($test_values),
            backgroundColor: [
                '#198754', // PASS - green
                '#F54927'  // FAIL - red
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




<script>
const ctx = document.getElementById('testingChart').getContext('2d');
const global_currency = @json($global_currency);

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($testing_months),
        datasets: [{
            label: `Frequency`,
            data: @json($testing_frequency),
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
                        return   context.raw.toLocaleString();
                    }
                }
            }
        },
        scales: {
            y: {
                ticks: {
                    callback: function(value) {
                        return  value.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>



