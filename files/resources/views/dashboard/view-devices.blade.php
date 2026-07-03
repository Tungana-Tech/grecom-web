<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">


<!-- ── Alert Banner (populated by JS after load) ─────────────────────────── -->
<div id="sensor_alert_banner" class="alert alert-danger d-flex align-items-start gap-3 mb-3 d-none" role="alert">
    <i class="bi bi-exclamation-triangle-fill fs-4 flex-shrink-0 mt-1"></i>
    <div>
        <strong>{{__("Sensor Alert")}}</strong> —
        <span id="alert_summary"></span>
        <ul id="alert_device_list" class="mb-0 mt-1" style="font-size:0.88rem;"></ul>
    </div>
</div>

<div id="sensor_loading_banner" class="alert alert-info-subtle d-flex align-items-center gap-2 mb-3 py-2" style="font-size:0.85rem;">
    <div class="spinner-border spinner-border-sm text-info" role="status"></div>
    {{__("Checking sensor transmission status...")}}
</div>


<div class="card mb-4">
<div class="card-body">

<div class="row align-items-center mb-4">

<div class="col-md-6 mb-2 mb-md-0">
<h5 class="text-muted mb-0">{{ __('Sensors') }}</h5>
</div>

<div class="col-md-6">
<div class="d-flex flex-wrap justify-content-md-end gap-2">

<form method="GET" class="input-group input-group-sm" style="max-width: 240px;">
<span class="input-group-text"><i class="bi bi-search"></i></span>
<input type="search" name="searchq" class="form-control"
    placeholder="{{__('Search by Sensor ID')}}" value="{{ request('searchq') }}">
<a href="/view-devices" class="btn btn-sm btn-danger">x</a>
</form>

<div class="dropdown">
<button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="bi bi-three-dots-vertical"></i>
</button>
<ul class="dropdown-menu dropdown-menu-end">
    <li>
        <a class="dropdown-item" href="/register-device">
            <i class="bi bi-plus-circle me-2"></i>{{__("Register Sensor")}}
        </a>
    </li>
</ul>
</div>

</div>
</div>

</div>

<div class="table-responsive">
<table class="table table-borderless table-striped align-middle">
<thead>
<tr>
    <th>{{__("Sensor #")}}</th>
    <th>{{__("Name")}}</th>
    <th>{{__("Status")}}</th>
    <th>{{__("Connection")}}</th>
    <th>{{__("Last Transmission")}}</th>
    <th>{{__("Created On")}}</th>
    <th class="text-end">{{__("Action")}}</th>
</tr>
</thead>
<tbody>
@foreach($devices as $d)
<tr data-device-id="{{ $d->device_id }}" data-connected="{{ $d->assignment_id ? '1' : '0' }}">

    <td>
        <a href="/edit-device/{{$d->id}}" class="color-3 fw-bold">{{$d->device_id}}</a>
    </td>

    <td><strong>{{$d->name}}</strong></td>

    <td>
        <span class="badge w-100 {{ $d->status === 'Active' ? 'bg-success' : 'bg-danger' }}">
            {{__($d->status)}}
        </span>
    </td>

    <td>
        @if($d->assignment_id)
            <span class="badge bg-success w-100">
                <i class="bi bi-check"></i> {{__("Connected to")}} {{$d->hive_name}}
            </span>
        @else
            <span class="badge bg-secondary w-100">
                <i class="bi bi-x"></i> {{__("Not connected")}}
            </span>
        @endif
    </td>

    <td class="last-transmission-cell" data-device="{{ $d->device_id }}">
        @if(!$d->assignment_id)
            <span class="text-muted small">—</span>
        @else
            <span class="text-muted small">
                <span class="spinner-border spinner-border-sm" role="status"></span>
            </span>
        @endif
    </td>

    <td>{{ \Carbon\Carbon::parse($d->created)->format('d M Y') }}</td>

    <td class="text-end">
        @if(!$d->assignment_id)
        <a href="/connect-device-to-hive/{{$d->device_id}}"
           @if($d->status=='Inactive') disabled @endif
           class="btn btn-sm btn-1">{{__("Connect")}}</a>
        @endif
        @if($d->assignment_id)
        <button class="btn btn-sm btn-2"
            onclick="disconnect_device('{{$d->hive_id}}', '{{$d->device_id}}')">{{__("Disconnect")}}</button>
        @endif

        <div class="dropdown d-inline-block ms-1">
        <button class="btn btn-sm btn-light" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-three-dots-vertical"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item" href="/edit-device/{{$d->id}}">{{__("Edit")}}</a>
            </li>
            <li>
                <button onclick="delete_device({{$d->id}})" class="dropdown-item text-danger">
                    {{__("Delete")}}
                </button>
            </li>
        </ul>
        </div>
    </td>

</tr>
@endforeach
</tbody>
</table>
</div>

<div class="d-flex justify-content-center mt-2">
    {{ $devices->links('pagination::bootstrap-5') }}
</div>

</div>
</div>


</div>
</div>
</body>
@include('layouts/foot')
</html>




<script>
// ── Sensor alert check (async, parallel on server) ─────────────────────────
document.addEventListener('DOMContentLoaded', function () {

    // Collect connected device IDs from table rows
    const connectedIds = [];
    document.querySelectorAll('tr[data-connected="1"]').forEach(function (row) {
        const id = row.dataset.deviceId;
        if (id) connectedIds.push(id);
    });

    if (connectedIds.length === 0) {
        document.getElementById('sensor_loading_banner').classList.add('d-none');
        return;
    }

    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const xhr   = new XMLHttpRequest();
    xhr.open('POST', '/sensor-alerts', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.setRequestHeader('X-CSRF-TOKEN', token);

    xhr.onload = function () {
        document.getElementById('sensor_loading_banner').classList.add('d-none');
        if (xhr.status < 200 || xhr.status >= 300) return;

        let res;
        try { res = JSON.parse(xhr.responseText); } catch (e) { return; }
        if (res.status !== 'success') return;

        const alerts  = res.alerts;
        const inAlert = [];

        Object.entries(alerts).forEach(function ([device_id, info]) {
            const cell = document.querySelector(
                `.last-transmission-cell[data-device="${CSS.escape(device_id)}"]`
            );

            let badge, label;

            if (info.no_data) {
                badge = 'bg-secondary';
                label = '{{__("No data")}}';
            } else if (info.alert) {
                badge = 'bg-danger';
                const h = info.hours_ago;
                label  = h + 'h {{__("ago")}} ⚠️';
            } else if (info.warning) {
                badge = 'bg-warning text-dark';
                const h = info.hours_ago;
                label  = h + 'h {{__("ago")}}';
            } else {
                badge = 'bg-success';
                const m = info.mins_ago;
                label  = m < 60
                    ? m + ' {{__("min ago")}}'
                    : info.hours_ago + 'h {{__("ago")}}';
            }

            if (cell) {
                cell.textContent = '';
                const span = document.createElement('span');
                span.className = 'badge ' + badge;
                span.textContent = label;
                cell.appendChild(span);
            }

            // Collect names for the alert banner
            if (info.alert || info.no_data) {
                // Get sensor name from the row
                const row   = document.querySelector(`tr[data-device-id="${CSS.escape(device_id)}"]`);
                const name  = row ? (row.querySelector('td:nth-child(2)')?.textContent.trim() || device_id) : device_id;
                const hours = info.no_data ? null : info.hours_ago;
                inAlert.push({ device_id, name, hours });
            }
        });

        // Show alert banner
        if (inAlert.length > 0) {
            const banner  = document.getElementById('sensor_alert_banner');
            const summary = document.getElementById('alert_summary');
            const list    = document.getElementById('alert_device_list');

            summary.textContent = inAlert.length + ' {{__("sensor(s) have not transmitted data in over")}} {{SENSOR_ALERT_HOURS}} {{__("hours.")}}';
            list.textContent = '';

            inAlert.forEach(function (s) {
                const li = document.createElement('li');
                li.textContent = s.name + ' (' + s.device_id + ')' +
                    (s.hours !== null ? ' — ' + s.hours + 'h {{__("since last transmission")}}' : ' — {{__("no data received")}}');
                list.appendChild(li);
            });

            banner.classList.remove('d-none');
        }
    };

    xhr.onerror = function () {
        document.getElementById('sensor_loading_banner').classList.add('d-none');
    };

    xhr.send(JSON.stringify({ device_ids: connectedIds }));
});
</script>

<script>
// Replace the JS template literal {{SENSOR_ALERT_HOURS}} with actual value
// (the PHP constant is rendered into the script as a literal by the server)
</script>

<script>
function delete_device(id) {
    Swal.fire({
        title: '{{__("Are you sure?")}}',
        text: '{{__("Are you sure you want to delete this sensor? This action cannot be undone.")}}',
        showDenyButton: true,
        confirmButtonText: '{{__("Yes, delete")}}',
        denyButtonText: "{{__('Cancel')}}"
    }).then(function (result) {
        if (result.isConfirmed) { delete_device_now(id); }
    });
}
</script>

<script>
function delete_device_now(id) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/delete-device-now', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.setRequestHeader('X-CSRF-TOKEN', token);
    xhr.onload = function () {
        const res = JSON.parse(xhr.responseText);
        if (res.status === 'success') {
            Swal.fire({ icon: 'success', title: 'Success', text: res.message,
                showConfirmButton: false, timer: 2000, timerProgressBar: true,
                didClose: () => { window.location.href = '/view-devices'; }
            });
        } else {
            Swal.fire({ title: 'Error', text: res.message, icon: 'error', confirmButtonText: 'Try again' });
        }
    };
    xhr.send(JSON.stringify({ id: id }));
}
</script>

<script>
function disconnect_device(hive_id, device_id) {
    Swal.fire({
        title: '{{__("Disconnect Sensor?")}}',
        text: '{{__("Are you sure you want to disconnect this sensor from the hive?")}}',
        showDenyButton: true,
        confirmButtonText: '{{__("Disconnect")}}',
        denyButtonText: "{{__('Cancel')}}"
    }).then(function (result) {
        if (result.isConfirmed) { disconnect_device_now(hive_id, device_id); }
    });
}
</script>

<script>
function disconnect_device_now(hive_id, device_id) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/disconnect-device-now', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.setRequestHeader('X-CSRF-TOKEN', token);
    xhr.onload = function () {
        const res = JSON.parse(xhr.responseText);
        if (res.status === 'success') {
            Swal.fire({ icon: 'success', title: 'Success', text: res.message,
                showConfirmButton: false, timer: 3000, timerProgressBar: true,
                didClose: () => { window.location.href = '/view-devices'; }
            });
        } else {
            Swal.fire({ title: 'Error', text: res.message, icon: 'error', confirmButtonText: 'Try again' });
        }
    };
    xhr.send(JSON.stringify({ hive_id: hive_id, device_id: device_id }));
}
</script>
