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

    <!-- Right: Actions -->
    <div class="col-md-6">
        <div class="d-flex flex-wrap justify-content-md-end gap-2">

            <!-- Search -->
            <form method="GET" class="input-group input-group-sm" style="max-width: 240px;">
                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>
                <input
                    type="search"
                    name="searchq"
                    class="form-control"
                    placeholder="Search by Name"
                    value="{{ request('searchq') }}"
                >
                <a href="/view-farms" class="btn btn-sm btn-danger">x</a>
            </form>

            <!-- Export -->
            <a href="{{ route('export-farms', ['searchq' => request('searchq')]) }}"
               class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-file-earmark-excel"></i>
                {{__('Export')}}
            </a>

            <!-- Actions Dropdown -->
            <div class="dropdown">
                <button
                    class="btn btn-sm btn-light dropdown-toggle"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="/register-farm">
                            <i class="bi bi-geo-alt me-2"></i>
                            {{__("Register Apiary")}}
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </div>

</div>


<div class="mb-4">
<h6 class="text-muted"> {{__('List View')}}</h6>
</div>
			
<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('Name') }}</th>
                <th>{{__("Size")}}</th>
                <th>{{__("City")}}</th>
                <th>{{__("Province")}}</th>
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
                <td>{{ $f->city ?? '-' }}</td>
                  <td>{{ $f->province_name ?? '-' }}</td>
                <td>{{ $f->address }}</td>
            

                <td>
                    {{$f->hives}} {{__('hives')}} , {{$f->devices}} {{__('devices')}} 
                </td>

            <td class="text-end">
            
            <a href="/view-farm/{{$f->id}}" class="btn btn-sm btn-1">{{__('View')}}</a>

            <label class="dropdown">
                <button
                    class="btn btn-sm btn-light dropdown-toggle"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="/edit-farm/{{$f->id}}">
                            {{__("Edit")}}
                        </a>
                    </li>

                     <li>
                        <button class="dropdown-item text-danger" onclick="delete_farm({{$f->id}})" >
                            {{__("Delete")}}
                        </button>
                    </li>

                </ul>
            </label>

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
                Province: {{ $f->province_name }}<br>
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



<script>
function delete_farm(id){
    Swal.fire({
  title: "Are you sure?",
  text : 'Are you sure you want to delete farm.This action cannot be undone',
  showDenyButton: true,
  showCancelButton: false,
  confirmButtonText: "Yes delete",
  denyButtonText: `Don't delete`
}).then((result) => {
  if (result.isConfirmed) {

    delete_farm_now(id)

  } else if (result.isDenied) {
    //do nothing
  }
});
}
</script>






<script>
function delete_farm_now(id){
const url = '/delete-farm-now';


const data = {
id: id
};

return new Promise((resolve, reject) => {
const xhr = new XMLHttpRequest();
xhr.open('POST', url, true);
xhr.setRequestHeader('Content-Type', 'application/json');
xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

// CSRF token (Laravel)
const token = document.querySelector('meta[name="csrf-token"]')?.content;
if (token) {
xhr.setRequestHeader('X-CSRF-TOKEN', token);
}

xhr.onload = function () {
if (xhr.status >= 200 && xhr.status < 300) {
try {
let response  = JSON.parse(xhr.responseText)

if(response.status=='success'){

Swal.fire({
position: "center",
icon: "success",
title: "Success",
text: response.message,
showConfirmButton: false,
timer: 3000,
timerProgressBar: true,
didClose: () => {
window.location.href = "/view-farms";
}
});


}else{
Swal.fire({
title: "Error",
text: response.message,
icon: "error",
confirmButtonText : 'Try again'
});


}

} catch {
reject('Invalid JSON response');
}
} else {
reject(xhr.responseText || xhr.statusText);
}
};

xhr.onerror = function () {
reject('Network error');
};

xhr.send(JSON.stringify(data));
});
}
</script>







