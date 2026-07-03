<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row align-items-center mb-3">
    <div class="col-md-6">
        <h5 class="text-muted">{{__("Clients")}}</h5>
    </div>
    <div class="col-md-6 text-end">
        <a href="/add-client" class="btn btn-1 btn-sm">
            <i class="bi bi-person-plus-fill me-1"></i> {{__("Add Client")}}
        </a>
    </div>
</div>


<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-4 mb-2">
        <div class="card shadow-sm">
            <div class="card-body text-center py-2">
                <small class="text-muted">{{__("Total Clients")}}</small>
                <h4 class="fw-bold mb-0">{{ number_format($total) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="card shadow-sm border-success">
            <div class="card-body text-center py-2">
                <small class="text-muted">{{__("Active")}}</small>
                <h4 class="fw-bold mb-0 text-success">{{ number_format($active) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="card shadow-sm border-warning">
            <div class="card-body text-center py-2">
                <small class="text-muted">{{__("Inactive")}}</small>
                <h4 class="fw-bold mb-0 text-warning">{{ number_format($inactive) }}</h4>
            </div>
        </div>
    </div>
</div>


<!-- Search & Filter -->
<form method="GET" action="{{ url()->current() }}" class="card p-3 mb-4">
    <div class="row align-items-end">
        <div class="col-md-6 mb-2">
            <label class="form-label">{{__("Search")}}</label>
            <input type="text" name="search" class="form-control" placeholder="{{__('Name, phone or email')}}" value="{{ request('search') }}">
        </div>
        <div class="col-md-3 mb-2">
            <label class="form-label">{{__("Status")}}</label>
            <select name="status" class="form-select">
                <option value="">{{__("All")}}</option>
                <option value="1" {{ request('status')==='1' ? 'selected' : '' }}>{{__("Active")}}</option>
                <option value="0" {{ request('status')==='0' ? 'selected' : '' }}>{{__("Inactive")}}</option>
            </select>
        </div>
        <div class="col-md-3 mb-2 d-flex gap-2">
            <button type="submit" class="btn btn-1 w-50">{{__("Search")}}</button>
            <a href="{{ url()->current() }}" class="btn btn-light w-50">{{__("Reset")}}</a>
        </div>
    </div>
</form>


<!-- Table -->
<div class="card">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{__("Name")}}</th>
                        <th>{{__("Phone")}}</th>
                        <th>{{__("Email")}}</th>
                        <th>{{__("Gender")}}</th>
                        <th>{{__("Status")}}</th>
                        <th>{{__("Registered")}}</th>
                        <th>{{__("Actions")}}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $c)
                    <tr>
                        <td>{{ $loop->iteration + ($clients->currentPage() - 1) * $clients->perPage() }}</td>
                        <td><strong>{{ $c->name }}</strong></td>
                        <td>{{ $c->phone }}</td>
                        <td>{{ $c->email ?? '—' }}</td>
                        <td>{{ $c->gender ?? '—' }}</td>
                        <td>
                            <span class="badge bg-{{ $c->active ? 'success' : 'warning' }} toggle-status"
                                  style="cursor:pointer;"
                                  data-id="{{ $c->id }}"
                                  title="{{__('Click to toggle')}}">
                                {{ $c->active ? __('Active') : __('Inactive') }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($c->created)->format('d M Y') }}</td>
                        <td>
                            <button class="btn btn-danger btn-sm" onclick="delete_client({{ $c->id }}, '{{ addslashes($c->name) }}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">{{__("No clients found")}}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $clients->links() }}
        </div>

    </div>
</div>


</div>
</div>
</body>
@include('layouts/foot')
</html>




<script>
// Toggle active / inactive
document.querySelectorAll('.toggle-status').forEach(function(badge) {
    badge.addEventListener('click', function() {
        const id = this.dataset.id;
        const token = document.querySelector('meta[name="csrf-token"]')?.content;
        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/toggle-client-status', true);
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.setRequestHeader('X-CSRF-TOKEN', token);
        const el = this;
        xhr.onload = function() {
            const res = JSON.parse(xhr.responseText);
            if (res.status === 'success') {
                if (res.active == 1) {
                    el.textContent = 'Active';
                    el.classList.replace('bg-warning', 'bg-success');
                } else {
                    el.textContent = 'Inactive';
                    el.classList.replace('bg-success', 'bg-warning');
                }
            }
        };
        xhr.send(JSON.stringify({ id: id }));
    });
});
</script>



<script>
function delete_client(id, name) {
    Swal.fire({
        title: '{{__("Delete Client")}}',
        text: '{{__("Are you sure you want to delete")}} ' + name + '?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '{{__("Yes, delete")}}',
        cancelButtonText: '{{__("Cancel")}}'
    }).then(function(result) {
        if (result.isConfirmed) {
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '/delete-client', true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.setRequestHeader('X-CSRF-TOKEN', token);
            xhr.onload = function() {
                const res = JSON.parse(xhr.responseText);
                if (res.status === 'success') {
                    Swal.fire({ icon: 'success', title: '{{__("Deleted")}}', timer: 1200, showConfirmButton: false })
                        .then(function() { location.reload(); });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: res.message });
                }
            };
            xhr.send(JSON.stringify({ id: id }));
        }
    });
}
</script>
