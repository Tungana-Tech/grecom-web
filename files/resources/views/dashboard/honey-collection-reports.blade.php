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
<h5 class="text-muted"> {{__('Honey Collection Reports')}} </h5>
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

<div class="col-md-3 mb-4 col-6">
<div class="card shadow-sm">
<div class="card-body text-center">
<h6 class="color-3"> <i class="bi bi-collection"></i> </h6>
<small class="text-muted">{{__('Total Collections')}}</small>
<h4 class="fw-bold">{{number_format( $summary->total_collections )}}</h4>
</div>
</div>
</div>


<div class="col-md-3 mb-4 col-6">
<div class="card shadow-sm">
<div class="card-body text-center">
<h6 class="color-3"> <i class="bi bi-collection-fill"></i> </h6>
<small class="text-muted">{{__('Honey Collected(Kgs)')}}</small>
<h4 class="fw-bold text-success">{{number_format( $summary->total_qty )}}</h4>
</div>
</div>
</div>



<div class="col-md-3 mb-4 col-6">
<div class="card shadow-sm">
<div class="card-body text-center">
<h6 class="color-3"> <i class="bi bi-collection"></i> </h6>
<small class="text-muted">{{__('Average Collected(Kgs)')}}</small>
<h4 class="fw-bold">{{number_format( $summary->avg_qty )}}</h4>
</div>
</div>
</div>

<div class="col-md-3 mb-4 col-6">
<div class="card shadow-sm">
<div class="card-body text-center">
<h6 class="color-3"> <i class="bi bi-people-fill"></i> </h6>
<small class="text-muted">{{__('Unique Beekeepers')}}</small>
<h4 class="fw-bold">{{number_format( $unique_farmers )}}</h4>
</div>
</div>
</div>


</div>



<div class="row">



  <div class="col-md-4 mb-4">

    <div class="card">
      <div class="card-body">

        <div class="mb-4">
          <h6 class="text-muted">{{__('Collection By Beekeepers(Top 10)')}}</h6>
        </div>


        <div class="table-responsive">
          <table class="table table-striped">

            <thead>
              <tr>
                <th>{{__('Name')}}</th> <th>{{__('Total Quantity')}}</th> <th>{{__('Collections')}}</th>
              </tr>
            </thead>

            <tbody>
              @foreach($by_farmer as $f)
              <tr> <td> {{$f->name}} </td> <td> {{number_format($f->total_qty)}}Kgs </td> <td> {{$f->collections}} </td> </tr>
              @endforeach
            </tbody>
          
        </table>
          
        </div>
        
      </div>
      
    </div>
    
  </div>



    <div class="col-md-4 mb-4">

    <div class="card">
      <div class="card-body">

        <div class="mb-4">
          <h6 class="text-muted">{{__('Collection By Apiaries(Top 10)')}}</h6>
        </div>


        <div class="table-responsive">
          <table class="table table-striped">

            <thead>
              <tr>
                <th>{{__('Name')}}</th> <th>{{__('Total Quantity')}}</th> <th>{{__('Collections')}}</th>
              </tr>
            </thead>

            <tbody>
              @foreach($by_farms as $f)
              <tr> <td> {{$f->name}} </td> <td> {{number_format($f->total_qty)}}Kgs </td> <td> {{$f->collections}} </td> </tr>
              @endforeach
            </tbody>
          
        </table>
          
        </div>
        
      </div>
      
    </div>
    
  </div>






    <div class="col-md-4 mb-4">

    <div class="card">
      <div class="card-body">

        <div class="mb-4">
          <h6 class="text-muted">{{__('Collection By Clusters(Top 10)')}}</h6>
        </div>


        <div class="table-responsive">
          <table class="table  table-striped">

            <thead>
              <tr>
                <th>{{__('Name')}}</th> <th>{{__('Total Quantity')}}</th> <th>{{__('Collections')}}</th>
              </tr>
            </thead>

            <tbody>
              @foreach($by_clusters as $f)
              <tr> <td> {{$f->cluster_name}} </td> <td> {{number_format($f->total_qty)}}Kgs </td> <td> {{$f->collections}} </td> </tr>
              @endforeach
            </tbody>
          
        </table>
          
        </div>
        
      </div>
      
    </div>
    
  </div>





  
</div>






<div class="row">
  <div class="col-md-12">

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
    
  </div>
  
</div>



</div>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@include('layouts/foot')
</html>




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






