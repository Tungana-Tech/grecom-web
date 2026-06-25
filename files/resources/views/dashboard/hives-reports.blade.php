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
<h5 class="text-muted"> {{__('Hives Reports')}} </h5>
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
                <h6>{{__("Total Hives")}}</h6>
                <h3>{{ number_format($hive_summary->total_hives) ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Active Hives")}}</h6>
                <h3 class="text-success">{{ number_format($hive_summary->active_hives) ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Inactive Hives")}}</h6>
                <h3 class="text-danger">{{ number_format($hive_summary->inactive_hives) ?? 0 }}</h3>
            </div>
        </div>
    </div>

     <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Assigned Hives")}}</h6>
                <h3>{{ number_format($assigned_hives) ?? 0 }}</h3>
            </div>
        </div>
    </div>


     <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Connected Hives")}}</h6>
                <h3 class="text-success">{{ number_format($connected_hives) ?? 0 }}</h3>
            </div>
        </div>
    </div>

     <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>{{__("Disconnected Hives")}}</h6>
                <h3 class="text-danger">{{ number_format($disconnected_hives) ?? 0 }}</h3>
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

