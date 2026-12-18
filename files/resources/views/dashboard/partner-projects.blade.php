<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">


<div class="mb-4">
    <h5 class="text-muted"> {{ $partner->organization_name }} {{ __("Projects") }} </h5>
</div>


@if(count($projects)>0)

<div class="row g-4">
@foreach($projects as $p)

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <h5 class="fw-bold"> {{ $p->farm_name }}  {{__("Project")}}</h5>
                        <p class="text-muted small mb-2">
                        {{ $p->farm_address }}
                        </p>

                        <div class="mb-2">
                            <span class="badge bg-dark"> {{ __("Beekeeping") }} </span>
                             @if($p->active==1)
                            <span class="badge bg-success">{{__("Active")}}</span>
                            @endif

                             @if($p->active==0)
                            <span class="badge bg-danger">{{__("Inactive")}}</span>
                            @endif
                        </div>

                        <hr>

                        <p class="mb-1"><strong>Beekeeper:</strong> {{ $p->farmer_name }}</p>
                        <p class="mb-1"><strong>Apiary Size:</strong> {{ $p->farm_size }} {{__("Acres")}}</p>
                        <p class="mb-1"><strong>{{__("Created On")}}:</strong> {{ \Carbon\Carbon::parse($p->date_assigned)->format('d M Y') }} </p>

                        <div class="mt-3">
                            <a href="/view-farm/{{$p->farm_id}}" class="btn @if($p->active==1) btn-outline-success @endif @if($p->active!=1) btn-outline-danger @endif btn-sm w-100">
                                View Details
                            </a>
                        </div>

                    </div>
                </div>
            </div>
@endforeach
</div>

@else
<p>
    {{ __('No projects found') }}
</p>
@endif



</div>
</div>
</body>
@include('layouts/foot')
</html>
