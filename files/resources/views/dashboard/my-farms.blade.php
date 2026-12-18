<!DOCTYPE html>
<html>
@include('layouts/head')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

<!-- Leaflet MarkerCluster CSS & JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.Default.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/leaflet.markercluster.js"></script>

<style>
    #farmsMap {
        width: 100%;
        height: 600px; /* adjust as needed */
        border-radius: 5px;
    }
</style>


<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

	<div class="col-md-12">


		<div class="card mb-4">
			<div class="card-body">

				<div class="row align-items-center mb-4">

    <!-- Left: Title -->
    <div class="col-md-6 mb-2 mb-md-0">
        <h5 class="text-muted mb-4">
            {{ __('Apiaries') }}
        </h5>
    </div>



</div>


<div class="mb-4">
<h6 class="text-muted"> {{__('List View')}}</h6>
</div>
			
<div class="table-responsive">
    <table class="table table-borderless table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('Name') }}</th>
                <th>Size</th>
                <th>City</th>
                <th>{{ __('Address') }}</th>
                <th> {{__('Devices & Hives')}} </th>
                <th class="text-end"> {{__('Action')}} </th>
            </tr>
        </thead>
        <tbody>
            @foreach($farms as $f)
            <tr>
                <td> <a class="fw-bold color-3" href="/view-farm/{{$f->id}}">{{$f->id}}</a> </td>
                <td><strong>{{ $f->name }}</strong></td>
                <td>{{ number_format((float) str_replace(',', '.', $f->size ?? 0), 2) }} hectares</td>
                <td>{{ $f->city }}</td>
                <td>{{ $f->address }}</td>
                <!--
                <td>
                    <div id="map-{{ $f->id }}"></div>
                    <script>
                        var map{{ $f->id }} = L.map('map-{{ $f->id }}', {
                            center: [{{ $f->latitude }}, {{ $f->longitude }}],
                            zoom: 13,
                            scrollWheelZoom: false,
                            dragging: false
                        });
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 18
                        }).addTo(map{{ $f->id }});
                        L.marker([{{ $f->latitude }}, {{ $f->longitude }}]).addTo(map{{ $f->id }});
                    </script>
                </td>
                -->

                <td>
                    {{$f->hives}} {{__('hives')}} , {{$f->devices}} {{__('devices')}} 
                </td>

            <td class="text-end">
            
            <a href="/view-farm/{{$f->id}}" class="btn btn-sm btn-1">{{__('View')}}</a>


            </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>

				    <!-- Pagination Links -->
  <div class="d-flex justify-content-center">
    {{ $farms->links('pagination::bootstrap-5') }}
  </div>


				
			</div>
			
		</div>






        <div class="card">
            <div class="card-body">

                <!-- map -->
<div class="mb-4">
<h6 class="text-muted"> {{__('Map View')}}</h6>
</div>

<div id="farmsMap"></div>
                
            </div>
            
        </div>


		
	</div>
	
</div>


</div>
</div>
</body>
@include('layouts/foot')
</html>

<script>
document.addEventListener('DOMContentLoaded', function() {

    var map = L.map('farmsMap');

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18
    }).addTo(map);

    var markers = L.markerClusterGroup();
    var bounds = [];

    function isValidLatLng(lat, lng) {
        return (
            !isNaN(lat) &&
            !isNaN(lng) &&
            lat >= -90 && lat <= 90 &&
            lng >= -180 && lng <= 180
        );
    }

    @foreach($farms as $f)
        var lat = parseFloat('{{ $f->latitude }}');
        var lng = parseFloat('{{ $f->longitude }}');

        if (isValidLatLng(lat, lng)) {

            var marker = L.marker([lat, lng]).bindPopup(`
                <strong>{{ $f->name }}</strong><br>
                Size: {{ $f->size }} ha<br>
                City: {{ $f->city }}<br>
                Address: {{ $f->address }}
            `);

            markers.addLayer(marker);
            bounds.push([lat, lng]);

        } else {
            console.warn('Invalid coordinates skipped:', {
                farm: '{{ $f->name }}',
                lat: lat,
                lng: lng
            });
        }
    @endforeach

    map.addLayer(markers);

    if (bounds.length > 0) {
        map.fitBounds(bounds, { padding: [50, 50] });
    } else {
        // Africa-wide fallback view
        map.setView([5, 20], 3);
    }

});
</script>











