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


<div class="mb-4">
  <h5 class="text-muted"> {{$farmer->name}} {{__('Apiaries')}} </h5>
</div>


      
<div class="table-responsive">
    <table class="table table-borderless table-striped">
        <thead>
            <tr>
                <th>{{ __('Name') }}</th>
                <th>Size</th>
                <th>City</th>
                <th>{{ __('Address') }}</th>
                
            </tr>
        </thead>
        <tbody>
            @foreach($farms as $f)
            <tr>
                <td>{{ $f->name }}</td>
                <td>{{ number_format((float) str_replace(',', '.', $f->size ?? 0), 2) }} hectares</td>
                <td>{{ $f->city }}</td>
                <td>{{ $f->address }}</td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>


@if(count($farms)==0)
<div class="text-muted">
  No farms found
</div>
@endif


</div>

</div>



</div>

</div>


</div>
</div>
</body>
@include('layouts/foot')
</html>







