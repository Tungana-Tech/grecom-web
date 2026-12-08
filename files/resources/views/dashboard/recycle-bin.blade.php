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

		<div class="card mb-4 h-100">
			<div class="card-body">

				<div class="row align-items-center mb-4">
					<div class="col-md-6 mb-2 mb-md-0">
						<h5 class="text-muted mb-0">
							<i class="bi bi-recycle"></i> {{ __('Recycle Bin') }}
						</h5>
						<small class="text-muted">{{ __('Deleted Partners') }}</small>
					</div>
					<div class="col-md-6">
						<div class="d-flex flex-wrap justify-content-md-end gap-2">
							<a href="/view-partners" class="btn btn-sm btn-outline-secondary">
								<i class="bi bi-arrow-left"></i> {{__('Back to Partners')}}
							</a>
						</div>
					</div>
				</div>

				@if($deleted_partners->isEmpty())
				<div class="text-center py-5">
					<i class="bi bi-check-circle fs-1 text-success"></i>
					<p class="text-muted mt-2">{{ __('Recycle bin is empty') }}</p>
				</div>
				@else
				<div class="table-responsive">
					<table class="table table-striped">
						<thead>
							<tr>
								<th>{{__('Name')}}</th>
								<th>{{__('Email')}}</th>
								<th>{{__('Phone')}}</th>
								<th>{{__('Organization Name')}}</th>
								<th>{{__('TFP (Funder)')}}</th>
								<th>{{__('Deleted At')}}</th>
								<th class="text-end">{{__('Action')}}</th>
							</tr>
						</thead>
						<tbody>
							@foreach($deleted_partners as $p)
							<tr>
								<td>{{$p->name}}</td>
								<td>{{$p->email}}</td>
								<td>{{$p->phone}}</td>
								<td>{{$p->organization_name ?? '-'}}</td>
								<td>{{$p->tfp ?? '-'}}</td>
								<td>{{$p->deleted_at}}</td>
								<td class="text-end">
									<button onclick="restore_partner({{$p->id}})" class="btn btn-success btn-sm">
										<i class="bi bi-arrow-counterclockwise"></i> {{__('Restore')}}
									</button>
								</td>
							</tr>
							@endforeach
						</tbody>
					</table>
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


<script>
function restore_partner(id) {
Swal.fire({
  title: "{{__('Restore Partner?')}}",
  text: "{{__('This will restore the partner account.')}}",
  icon: "question",
  showCancelButton: true,
  confirmButtonText: "{{__('Yes, Restore')}}",
  cancelButtonText: "{{__('Cancel')}}"
}).then((result) => {
  if (result.isConfirmed) {
    showLoader();
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/restore-partner', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    if (token) xhr.setRequestHeader('X-CSRF-TOKEN', token);
    xhr.onload = function () {
      hideLoader();
      if (xhr.status === 200) {
        const response = JSON.parse(xhr.responseText);
        if (response.status === 'success') {
          Swal.fire({
            icon: 'success',
            title: '{{__("Restored")}}',
            text: response.message,
            timer: 1500,
            showConfirmButton: false,
            didClose: () => { window.location.reload(); }
          });
        } else {
          Swal.fire({ icon: 'error', title: 'Error', text: response.message });
        }
      }
    };
    xhr.onerror = function () { hideLoader(); };
    xhr.send(JSON.stringify({ id: id }));
  }
});
}
</script>


<script>
function showLoader(message = 'Please wait...') {
  Swal.fire({
    title: 'Processing',
    text: message,
    allowOutsideClick: false,
    allowEscapeKey: false,
    didOpen: () => { Swal.showLoading(); }
  });
}
function hideLoader() { Swal.close(); }
</script>
